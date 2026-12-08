<?php

namespace Database\Seeders;

use App\Models\QcSubmission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $member = User::factory()->create([
            'name' => 'Member User',
            'email' => 'member@example.com',
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Reviewer User',
            'email' => 'reviewer@example.com',
            'role' => 'reviewer',
        ]);

        QcSubmission::factory()->count(3)->create(['user_id' => $member->id]);
    }
}
