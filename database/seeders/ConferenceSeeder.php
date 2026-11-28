<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (__('conferences.seed') as $conference) {
            Conference::firstOrCreate(
                ['title' => $conference['title']],
                $conference
            );
        }
    }
}
