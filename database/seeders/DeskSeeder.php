<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DharmaCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'answer_line' => 'Answer 1',
                'source_name' => 'Source 1',
                'age_band' => 'child',
                'points' => 3,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\DharmaCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'answer_line' => 'Answer 2',
                'source_name' => 'Source 2',
                'age_band' => 'youth',
                'points' => 7,
                'checked' => false,
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\DharmaCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'answer_line' => 'Answer 3',
                'source_name' => 'Source 3',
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
                'role' => 'family',
                'place_name' => 'Dharmaquiz Temple',
                'reach' => 'desk1@hindu-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Dharmaquiz Temple',
                'reach' => 'desk2@hindu-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Dharmaquiz Temple',
                'reach' => 'desk3@hindu-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
