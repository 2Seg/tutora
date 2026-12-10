<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Teacher\Student;

use App\Models\Student;
use App\Models\User;
use Tests\Feature\FeatureTestCase;

final class UpdateStudentControllerTest extends FeatureTestCase
{
    private const array VALID_DATA = [
        'email' => 'jane@doe.com',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'phone' => '+447700900123',
        'timezone' => 'Europe/London',
    ];

    public function testGuestIsRedirectedToLogin(): void
    {
        // Act
        $actual = $this->patch('/teacher/students/1');

        // Assert
        $actual->assertRedirect('/login');
    }

    public function testItForbidsUpdatingStudentOfAnotherUser(): void
    {
        // Arrange
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $otherUser->id, 'first_name' => 'John']);

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/' . $student->id, self::VALID_DATA);

        // Assert
        $actual->assertForbidden();
        $this->assertSame('John', $student->refresh()->first_name);
    }

    public function testItReturnsNotFoundForUnknownStudent(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/999', self::VALID_DATA);

        // Assert
        $actual->assertNotFound();
    }

    public function testItUpdatesTheStudent(): void
    {
        // Arrange
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id]);

        // Act
        $actual = $this->actingAs($user)
            ->from('/teacher/students?student=' . $student->id)
            ->patch('/teacher/students/' . $student->id, self::VALID_DATA);

        // Assert
        $actual->assertRedirect('/teacher/students?student=' . $student->id);
        $student->refresh();
        $this->assertSame('jane@doe.com', $student->email);
        $this->assertSame('Jane', $student->first_name);
        $this->assertSame('Smith', $student->last_name);
        $this->assertSame('+447700900123', $student->phone);
        $this->assertSame('Europe/London', $student->timezone);
    }

    public function testItKeepsTheStudentOwnEmail(): void
    {
        // Arrange
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id, 'email' => self::VALID_DATA['email']]);

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/' . $student->id, self::VALID_DATA);

        // Assert
        $actual->assertSessionHasNoErrors();
        $this->assertSame('Jane', $student->refresh()->first_name);
    }

    public function testItClearsTheEmail(): void
    {
        // Arrange
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id, 'email' => 'john@doe.com']);

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/' . $student->id, ['email' => ''] + self::VALID_DATA);

        // Assert
        $actual->assertSessionHasNoErrors();
        $this->assertNull($student->refresh()->email);
    }

    public function testItRejectsAnEmailTakenByAnotherStudent(): void
    {
        // Arrange
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id, 'email' => 'john@doe.com']);
        Student::factory()->create(['user_id' => $user->id, 'email' => self::VALID_DATA['email']]);

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/' . $student->id, self::VALID_DATA);

        // Assert
        $actual->assertSessionHasErrors('email');
        $this->assertSame('john@doe.com', $student->refresh()->email);
    }

    public function testItRejectsMissingFields(): void
    {
        // Arrange
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id]);

        // Act
        $actual = $this->actingAs($user)->patch('/teacher/students/' . $student->id);

        // Assert
        $actual->assertSessionHasErrors(['first_name', 'last_name', 'phone', 'timezone']);
        $actual->assertSessionDoesntHaveErrors('email');
    }
}
