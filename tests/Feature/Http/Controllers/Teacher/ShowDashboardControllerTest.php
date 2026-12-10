<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Teacher;

use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;
use Tests\Feature\FeatureTestCase;

final class ShowDashboardControllerTest extends FeatureTestCase
{
    public function testGuestIsRedirectedToLogin(): void
    {
        // Act
        $actual = $this->get('/teacher');

        // Assert
        $actual->assertRedirect('/login');
    }

    public function testItCallsTheExpectedComponent(): void
    {
        // Arrange
        $user = User::factory()->create();
        $expected = 'teacher/Dashboard';

        // Act
        $actual = $this->actingAs($user)->get('/teacher');

        // Assert
        $actual->assertOk();
        $this->assertSame($expected, $actual->inertiaPage()['component']);
    }

    public function testItSendsTodayLessonsToInertia(): void
    {
        // Arrange
        $this->travelTo(CarbonImmutable::parse('2026-11-25 12:00:00'));
        $user = User::factory()->create(['timezone' => 'UTC']);
        $today = Event::factory()->create([
            'user_id' => $user->id,
            'starts_at' => '2026-11-25 10:00:00',
            'ends_at' => '2026-11-25 11:00:00',
        ]);
        Event::factory()->create([
            'user_id' => $user->id,
            'starts_at' => '2026-11-26 10:00:00',
            'ends_at' => '2026-11-26 11:00:00',
        ]);

        // Act
        $actual = $this->actingAs($user)->get('/teacher');

        // Assert
        $this->assertCount(1, $actual->inertiaProps('todayLessons'));
        $this->assertSame($today->id, $actual->inertiaProps('todayLessons.0.id'));
    }
}
