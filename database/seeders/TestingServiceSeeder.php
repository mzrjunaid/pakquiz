<?php

namespace Database\Seeders;

use App\Models\TestingService;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestingServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $services = [
            [
                'name' => 'Federal Public Service Commission',
                'short_name' => 'FPSC',
                'slug' => 'fpsc',
                'description' => 'Federal Public Service Commission (FPSC) conducts recruitment tests and CSS examinations for civil service posts in federal ministries and departments of Pakistan.',
            ],
            [
                'name' => 'Punjab Public Service Commission',
                'short_name' => 'PPSC',
                'slug' => 'ppsc',
                'description' => 'Punjab Public Service Commission (PPSC) conducts recruitment for provincial government departments, educators, lectureship, police, and administration in Punjab.',
            ],
            [
                'name' => 'National Testing Service',
                'short_name' => 'NTS',
                'slug' => 'nts',
                'description' => 'National Testing Service (NTS) provides screening tests for government departments, autonomous bodies, academic admissions, and recruitment in Pakistan.',
            ],
            [
                'name' => 'Sindh Public Service Commission',
                'short_name' => 'SPSC',
                'slug' => 'spsc',
                'description' => 'Sindh Public Service Commission (SPSC) conducts competitive examinations and recruitment tests for government departments in Sindh.',
            ],
            [
                'name' => 'Khyber Pakhtunkhwa Public Service Commission',
                'short_name' => 'KPPSC',
                'slug' => 'kppsc',
                'description' => 'Khyber Pakhtunkhwa Public Service Commission (KPPSC) is responsible for civil service recruitment and department tests in Khyber Pakhtunkhwa.',
            ],
            [
                'name' => 'Balochistan Public Service Commission',
                'short_name' => 'BPSC',
                'slug' => 'bpsc',
                'description' => 'Balochistan Public Service Commission (BPSC) conducts provincial competitive exams and recruitment tests in Balochistan.',
            ],
            [
                'name' => 'Azad Jammu & Kashmir Public Service Commission',
                'short_name' => 'AJKPSC',
                'slug' => 'ajkpsc',
                'description' => 'Azad Jammu & Kashmir Public Service Commission conducts recruitment tests for public service jobs in Azad Kashmir.',
            ],
            [
                'name' => 'Educational Testing and Evaluation Agency',
                'short_name' => 'ETEA',
                'slug' => 'etea',
                'description' => 'ETEA conducts educational and public sector recruitment entrance tests in Khyber Pakhtunkhwa.',
            ],
            [
                'name' => 'Sukkur IBA Testing Services',
                'short_name' => 'STS',
                'slug' => 'sts',
                'description' => 'SIBA Testing Services (STS) administers transparent recruitment screening and merit tests for Sindh and federal projects.',
            ],
            [
                'name' => 'Open Testing Service',
                'short_name' => 'OTS',
                'slug' => 'ots',
                'description' => 'Open Testing Service (OTS) conducts assessment and recruitment tests for various public and private organizations.',
            ],
        ];

        foreach ($services as $data) {
            TestingService::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['created_by' => $user?->id ?? 1])
            );
        }
    }
}

