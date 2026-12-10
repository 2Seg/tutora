<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\Student;
use App\Models\User;
use App\Policies\StudentPolicy;
use Tests\Unit\UnitTestCase;

final class StudentPolicyTest extends UnitTestCase
{
    private readonly StudentPolicy $studentPolicy;

    protected function setUp(): void
    {
        $this->studentPolicy = new StudentPolicy();
    }

    public function testItDeniesUpdateIfStudentBelongsToAnotherUser(): void
    {
        // Arrange
        $user = new User();
        $user->id = 1;
        $student = new Student();
        $student->user_id = 2;

        // Act & Assert
        $this->assertFalse($this->studentPolicy->update($user, $student));
    }

    public function testItAllowsUpdateIfStudentBelongsToUser(): void
    {
        // Arrange
        $user = new User();
        $user->id = 1;
        $student = new Student();
        $student->user_id = 1;

        // Act & Assert
        $this->assertTrue($this->studentPolicy->update($user, $student));
    }
}
