<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Pages;

use App\Models\User;
use Tests\Feature\FeatureTestCase;

final class PrivacyPageTest extends FeatureTestCase
{
    public function testItRendersThePrivacyPageForAGuest(): void
    {
        // Arrange
        $expected = 'public/Privacy';

        // Act
        $actual = $this->get('/privacy');

        // Assert
        $actual->assertOk();
        $this->assertSame($expected, $actual->inertiaPage()['component']);
    }

    public function testItRendersThePrivacyPageForASignedInUser(): void
    {
        // Arrange
        $user = User::factory()->create();
        $expected = 'public/Privacy';

        // Act
        $actual = $this->actingAs($user)->get('/privacy');

        // Assert
        $actual->assertOk();
        $this->assertSame($expected, $actual->inertiaPage()['component']);
    }
}
