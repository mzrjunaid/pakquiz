<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $subjects = [
            [
                'name' => 'English MCQs',
                'slug' => 'english-mcqs',
                'description' => 'Complete English MCQs for FPSC, PPSC, NTS, CSS, and PMS exams covering grammar, vocabulary, idioms, sentence correction, and comprehension.',
                'is_active' => true,
            ],
            [
                'name' => 'General Knowledge MCQs',
                'slug' => 'general-knowledge-mcqs',
                'description' => 'World and Pakistan General Knowledge MCQs with verified answers for all competitive exams and government job tests.',
                'is_active' => true,
            ],
            [
                'name' => 'Pakistan Studies MCQs',
                'slug' => 'pakistan-studies-mcqs',
                'description' => 'History of Pakistan, constitution, geography, culture, economy, and Pakistan affairs MCQs for competitive exams.',
                'is_active' => true,
            ],
            [
                'name' => 'Islamic Studies MCQs',
                'slug' => 'islamic-studies-mcqs',
                'description' => 'Quran, Hadith, Seerah, Islamic history, pillars of Islam, and Islamic studies MCQs for competitive testing.',
                'is_active' => true,
            ],
            [
                'name' => 'Current Affairs MCQs',
                'slug' => 'current-affairs-mcqs',
                'description' => 'Latest Pakistan and international current affairs MCQs updated monthly and annually for CSS, PMS, and PPSC.',
                'is_active' => true,
            ],
            [
                'name' => 'Everyday Science MCQs',
                'slug' => 'everyday-science-mcqs',
                'description' => 'Physics, Chemistry, Biology, Environmental Sciences, Astronomy, and everyday science questions from past papers.',
                'is_active' => true,
            ],
            [
                'name' => 'Computer Science MCQs',
                'slug' => 'computer-science-mcqs',
                'description' => 'Computer basics, MS Office, networking, database, operating systems, and IT MCQs for test preparation.',
                'is_active' => true,
            ],
            [
                'name' => 'Mathematics & Ability MCQs',
                'slug' => 'mathematics-mcqs',
                'description' => 'Basic arithmetic, algebra, percentages, ratios, geometry, and analytical reasoning questions.',
                'is_active' => true,
            ],
            [
                'name' => 'Urdu Literature & Grammar MCQs',
                'slug' => 'urdu-mcqs',
                'description' => 'Urdu grammar, famous writers, poets, books, idioms, and literature MCQs for PPSC educators and lecturers.',
                'is_active' => true,
            ],
        ];

        foreach ($subjects as $data) {
            Subject::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['created_by' => $user?->id ?? 1])
            );
        }
    }
}

