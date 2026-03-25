<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->insert([
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
            ],
            [
                'name' => 'Brian Smith',
                'email' => 'brian@example.com',
            ],
            [
                'name' => 'Carla Gomez',
                'email' => 'carla@example.com',
            ],
        ]);
    }
}
