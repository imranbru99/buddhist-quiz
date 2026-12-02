<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DharmaQuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'answer_line' => 'Answer 1',
                'sutta_source' => 'Sutta source 1',
                'age_band' => 'child',
                'points' => 3,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\DharmaQuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'answer_line' => 'Answer 2',
                'sutta_source' => 'Sutta source 2',
                'age_band' => 'youth',
                'points' => 7,
                'checked' => false,
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\DharmaQuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'answer_line' => 'Answer 3',
                'sutta_source' => 'Sutta source 3',
                'age_band' => 'adult',
                'points' => 11,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Dharmaquizzen Center',
                'reach' => 'desk1@buddhist-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Dharmaquizzen Center',
                'reach' => 'desk2@buddhist-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Dharmaquizzen Center',
                'reach' => 'desk3@buddhist-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
