<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\BhajanSong::query()->updateOrCreate(
            ['song_title' => 'Song 1'],
            [
                'song_title' => 'Song 1',
                'evening_on' => '2026-12-02',
                'raga_name' => 'Raga 1',
                'leader_name' => 'Leader 1',
                'order_no' => 3,
                'rehearsed' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\BhajanSong::query()->updateOrCreate(
            ['song_title' => 'Song 2'],
            [
                'song_title' => 'Song 2',
                'evening_on' => '2026-12-03',
                'raga_name' => 'Raga 2',
                'leader_name' => 'Leader 2',
                'order_no' => 7,
                'rehearsed' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\BhajanSong::query()->updateOrCreate(
            ['song_title' => 'Song 3'],
            [
                'song_title' => 'Song 3',
                'evening_on' => '2026-12-04',
                'raga_name' => 'Raga 3',
                'leader_name' => 'Leader 3',
                'order_no' => 11,
                'rehearsed' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Bhajanroom Temple',
                'reach' => 'desk1@hindu-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Bhajanroom Temple',
                'reach' => 'desk2@hindu-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Bhajanroom Temple',
                'reach' => 'desk3@hindu-music-playlist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
