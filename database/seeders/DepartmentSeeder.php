<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $departments = [
            [
                'name' => 'Punjab Police',
                'slug' => 'punjab-police',
                'type' => 'government',
                'description' => 'Punjab Police recruitment examinations, sub-inspector, constable, and administrative post past papers and test materials.',
            ],
            [
                'name' => 'Federal Investigation Agency',
                'slug' => 'fia',
                'type' => 'government',
                'description' => 'FIA recruitment for Assistant Director, Inspector, Sub-Inspector, and ASI posts through FPSC and NTS.',
            ],
            [
                'name' => 'School Education Department',
                'slug' => 'school-education-department',
                'type' => 'government',
                'description' => 'Educators, AEO, headmaster, and teaching vacancy test preparation and past papers across Pakistan.',
            ],
            [
                'name' => 'Higher Education Department',
                'slug' => 'higher-education-department',
                'type' => 'government',
                'description' => 'Lecturers, assistant professors, and college faculty recruitment past papers through provincial PSCs.',
            ],
            [
                'name' => 'Health Department',
                'slug' => 'health-department',
                'type' => 'government',
                'description' => 'Medical officers, charge nurses, pharmacists, and healthcare staff screening examinations.',
            ],
            [
                'name' => 'Board of Revenue',
                'slug' => 'board-of-revenue',
                'type' => 'government',
                'description' => 'Tehsildar, Naib Tehsildar, Patwari, and revenue officer exam preparation materials.',
            ],
            [
                'name' => 'Water and Power Development Authority',
                'slug' => 'wapda',
                'type' => 'government',
                'description' => 'WAPDA engineering, management, and technical job tests through PTS, OTS, and NTS.',
            ],
            [
                'name' => 'National Accountability Bureau',
                'slug' => 'nab',
                'type' => 'government',
                'description' => 'NAB investigation officers, assistant directors, and legal consultant exam preparation.',
            ],
            [
                'name' => 'Pakistan Railways',
                'slug' => 'pakistan-railways',
                'type' => 'government',
                'description' => 'Pakistan Railways commercial and technical posts recruitment test MCQs and past papers.',
            ],
            [
                'name' => 'Anti-Corruption Establishment',
                'slug' => 'anti-corruption-establishment',
                'type' => 'government',
                'description' => 'ACE officers, investigators, and inspectors recruitment past papers and test preparation.',
            ],
        ];

        foreach ($departments as $data) {
            Department::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['created_by' => $user?->id ?? 1])
            );
        }
    }
}

