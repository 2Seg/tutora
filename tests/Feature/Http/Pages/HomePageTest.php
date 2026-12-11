<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Pages;

use App\Models\User;
use Tests\Feature\FeatureTestCase;

final class HomePageTest extends FeatureTestCase
{
    public function testItRendersTheHomePageForAGuest(): void
    {
        // Arrange
        $expected = 'public/Home';

        // Act
        $actual = $this->get('/');

        // Assert
        $actual->assertOk();
        $this->assertSame($expected, $actual->inertiaPage()['component']);
    }

    public function testItRendersTheHomePageForASignedInUser(): void
    {
        // Arrange
        $user = User::factory()->create();
        $expected = 'public/Home';

        // Act
        $actual = $this->actingAs($user)->get('/');

        // Assert
        $actual->assertOk();
        $this->assertSame($expected, $actual->inertiaPage()['component']);
    }
}
