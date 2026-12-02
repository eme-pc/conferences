<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ConferenceSeeder::class);

        $email = config('auth.administrator.email');
        $password = config('auth.administrator.password');

        if (filled($email) && filled($password)) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => __('demo.administrator'), 'password' => $password],
            );
        }
    }
}
