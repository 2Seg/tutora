<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

final readonly class StudentPolicy
{
    public function update(User $user, Student $student): bool
    {
        return $student->user_id === $user->id;
    }
}
