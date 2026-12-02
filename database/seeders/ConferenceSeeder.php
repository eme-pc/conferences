<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (__('demo.conferences') as $conference) {
            Conference::firstOrCreate(['title' => $conference['title']], $conference);
        }
    }
}
