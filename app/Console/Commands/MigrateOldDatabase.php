<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateOldDatabase extends Command
{
    protected $signature = 'db:migrate-old {--truncate : Truncate destination tables before migrating} {--force : Re-migrate even if destination table has data}';

    protected $description = 'Migrate data from legacy MySQL (pace_mcqs) to PostgreSQL (pgsql)';

    public function handle(): int
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $this->info("Starting migration from MySQL (pace_mcqs) to PostgreSQL (pgsql)...");

        $source = DB::connection('pace_mcqs');
        $target = DB::connection('pgsql');

        try {
            $source->getPdo();
            $this->info("✓ Source connection (pace_mcqs) verified.");
        } catch (\Exception $e) {
            $this->error("Failed to connect to source database: " . $e->getMessage());
            return 1;
        }

        try {
            $target->getPdo();
            $this->info("✓ Target connection (pgsql) verified.");
        } catch (\Exception $e) {
            $this->error("Failed to connect to target database: " . $e->getMessage());
            return 1;
        }

        $tables = [
            'roles',
            'user_statuses',
            'users',
            'subjects',
            'topics',
            'departments',
            'testing_services',
            'papers',
            'paper_mcqs',
            'paper_syllabus',
            'mcqs',
            'mcq_options',
            'mcq_testing_service',
            'mcq_suggestions',
            'job_postings',
            'pages',
            'tags',
            'taggables',
            'seo_meta',
        ];

        $boolColumns = [
            'subjects'     => ['is_active'],
            'mcq_options'  => ['is_correct'],
            'mcqs'         => ['is_active'],
            'job_postings' => ['is_active'],
            'papers'       => ['is_active'],
        ];

        if ($this->option('truncate')) {
            $this->warn("Truncating target tables with CASCADE...");
            $tablesSql = implode(', ', array_map(fn($t) => "\"{$t}\"", $tables));
            $target->statement("TRUNCATE TABLE {$tablesSql} RESTART IDENTITY CASCADE;");
            $this->info("✓ Target tables truncated successfully.");
        }

        $this->info("Disabling PostgreSQL replication triggers during bulk insert...");
        $target->statement("SET session_replication_role = 'replica';");

        $startTime = microtime(true);

        try {
            foreach ($tables as $index => $table) {
                $step = $index + 1;
                $this->line("\n<comment>[{$step}/" . count($tables) . "] Migrating table: {$table}</comment>");

                $totalRows = $source->table($table)->count();
                $targetCount = $target->table($table)->count();

                if (!$this->option('force') && $targetCount >= $totalRows && $totalRows > 0) {
                    $this->info("  Already migrated ({$targetCount}/{$totalRows} rows). Skipping.");
                    continue;
                }

                $targetCols = array_flip($target->getSchemaBuilder()->getColumnListing($table));
                $bools = $boolColumns[$table] ?? [];

                if ($table === 'taggables') {
                    $this->info("  Found {$totalRows} rows in source. Processing taggables...");

                    $query = $source->table('taggables')
                        ->select('tag_id', 'taggable_type', 'taggable_id')
                        ->orderBy('id');

                    $chunkSize = 2000;
                    $inserted = 0;

                    $query->chunk($chunkSize, function ($rows) use ($target, $table, &$inserted) {
                        $batch = [];
                        foreach ($rows as $row) {
                            $batch[] = [
                                'tag_id'        => (int) $row->tag_id,
                                'taggable_type' => (string) $row->taggable_type,
                                'taggable_id'   => (int) $row->taggable_id,
                            ];
                        }
                        if (!empty($batch)) {
                            $target->table($table)->insertOrIgnore($batch);
                            $inserted += count($batch);
                            $this->output->write("\r  Inserted {$inserted} rows...");
                        }
                    });

                    $this->line("\r  ✓ Completed {$table}: {$inserted} rows processed.       ");
                    continue;
                }

                $this->info("  Found {$totalRows} rows in source.");

                if ($totalRows === 0) {
                    $this->line("  Skipping empty table.");
                    continue;
                }

                $chunkSize = in_array($table, ['mcq_options', 'mcq_testing_service', 'seo_meta', 'mcqs']) ? 1000 : 500;
                $inserted = 0;

                $source->table($table)->orderBy('id')->chunk($chunkSize, function ($rows) use (
                    $target,
                    $table,
                    $targetCols,
                    $bools,
                    &$inserted,
                    $totalRows
                ) {
                    $batch = [];
                    foreach ($rows as $row) {
                        $data = (array) $row;

                        // Filter out columns that don't exist in target table
                        $data = array_intersect_key($data, $targetCols);

                        // Convert boolean columns to native boolean for PostgreSQL
                        foreach ($bools as $boolCol) {
                            if (array_key_exists($boolCol, $data)) {
                                $data[$boolCol] = (bool) $data[$boolCol];
                            }
                        }

                        // Specific schema differences & enum cleaning
                        if ($table === 'departments') {
                            if (empty($data['type']) || !in_array($data['type'], ['government', 'private'])) {
                                $data['type'] = 'government';
                            }
                        }

                        if ($table === 'seo_meta' && !array_key_exists('keywords', $data)) {
                            $data['keywords'] = null;
                        }

                        // Sanitize empty strings and invalid MySQL zero-dates for timestamp columns
                        foreach ($data as $key => $val) {
                            if (is_string($val)) {
                                if ($val === '0000-00-00 00:00:00' || $val === '0000-00-00') {
                                    $data[$key] = null;
                                } elseif ($val === '' && (str_ends_with($key, '_at') || str_ends_with($key, '_date'))) {
                                    $data[$key] = null;
                                }
                            }
                        }

                        $batch[] = $data;
                    }

                    if (!empty($batch)) {
                        $target->table($table)->insert($batch);
                        $inserted += count($batch);
                        $pct = round(($inserted / $totalRows) * 100, 1);
                        $this->output->write("\r  Progress: {$inserted}/{$totalRows} rows ({$pct}%)...");
                    }
                });

                $this->line("\r  ✓ Completed {$table}: {$inserted} rows inserted.       ");
            }

            $this->info("\nRestoring PostgreSQL session replication role...");
            $target->statement("SET session_replication_role = 'origin';");

            $this->info("Updating PostgreSQL auto-increment sequences...");
            foreach ($tables as $table) {
                if ($table === 'taggables') {
                    continue;
                }

                try {
                    $target->statement("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), coalesce(max(id), 1)) FROM \"{$table}\";");
                } catch (\Exception $e) {
                    // Ignore tables without an 'id' sequence
                }
            }
            $this->info("✓ PostgreSQL sequences updated successfully.");

            $elapsed = round(microtime(true) - $startTime, 2);
            $this->info("\n==============================================");
            $this->info("🎉 MIGRATION COMPLETED SUCCESSFULLY in {$elapsed}s!");
            $this->info("==============================================\n");

            return 0;

        } catch (\Exception $e) {
            $this->error("\n❌ Migration failed: " . $e->getMessage());
            $this->warn("Restoring replication role to origin...");
            $target->statement("SET session_replication_role = 'origin';");
            return 1;
        }
    }
}
