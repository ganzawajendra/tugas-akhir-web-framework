<?php

namespace Database\Seeders;

use App\Models\UseCase;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsecaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UseCase::create([
            'title' => 'E-Commerce Website',
            'description' => 'A platform for buying and selling products online.',
            'difficulty' => 'Medium',
            'isActive' => true
        ]);
    }
}
