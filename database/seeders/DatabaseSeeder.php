<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'School Admin', 'password' => Hash::make('password')],
        );

        if (Student::query()->exists()) {
            return;
        }

        $students = Student::factory(12)->create();
        $courses = Course::factory(6)->create();

        foreach ($students as $index => $student) {
            foreach ($courses->take(($index % 3) + 1) as $course) {
                Enrollment::factory()
                    ->for($student)
                    ->for($course)
                    ->create();
            }
        }
    }
}
