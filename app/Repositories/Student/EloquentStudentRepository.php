<?php

declare(strict_types=1);

namespace App\Repositories\Student;

use App\Data\Student\StudentData;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final readonly class EloquentStudentRepository implements StudentRepository
{
    public function getAllFromUser(User $user): Collection
    {
        return $user->students()->with('nextLesson')->withCount('pastLessons')->latest('updated_at')->get();
    }

    public function belongsToUser(int $studentId, User $user): bool
    {
        return $user->students()->whereKey($studentId)->exists();
    }

    public function storeForUser(User $user, StudentData $studentData): void
    {
        $user->students()->create([
            'email' => $studentData->email,
            'first_name' => $studentData->firstName,
            'last_name' => $studentData->lastName,
            'phone' => $studentData->phone,
            'timezone' => $studentData->timezone,
        ]);
    }

    public function update(Student $student, StudentData $studentData): void
    {
        $student->update([
            'email' => $studentData->email,
            'first_name' => $studentData->firstName,
            'last_name' => $studentData->lastName,
            'phone' => $studentData->phone,
            'timezone' => $studentData->timezone,
        ]);
    }
}
