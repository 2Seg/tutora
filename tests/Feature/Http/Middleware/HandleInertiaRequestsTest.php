<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Middleware;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\User;
use Illuminate\Config\Repository;
use Illuminate\Http\Request;
use Tests\Feature\FeatureTestCase;

final class HandleInertiaRequestsTest extends FeatureTestCase
{
    private readonly Request $request;
    private readonly HandleInertiaRequests $handleInertiaRequests;

    protected function setUp(): void
    {
        parent::setUp();

        $this->request = new Request();
        $this->handleInertiaRequests = new HandleInertiaRequests(new Repository([
            'tutora' => [
                'teacher_name' => 'Jane Doe',
                'contact_email' => 'jane@example.com',
            ],
        ]));
    }

    public function testItSharesUserDataIfAuthenticated(): void
    {
        // Arrange
        $user = User::factory()->makeOne([
            'id' => 1,
            'first_name' => 'Average',
            'last_name' => 'Joe',
            'timezone' => 'Europe/Paris',
        ]);
        $this->request->setUserResolver(fn() => $user);

        // Act
        $actual = $this->handleInertiaRequests->share($this->request);

        // Assert
        $excepted = [
            'id' => 1,
            'fullName' => 'Average Joe',
            'initials' => 'AJ',
            'timezone' => 'Europe/Paris',
        ];
        $this->assertSame($excepted, $actual['auth']['user']());
    }

    public function testItDoesNotShareAnyDataIfGuest(): void
    {
        // Act
        $actual = $this->handleInertiaRequests->share($this->request);

        // Assert
        $this->assertNull($actual['auth']['user']());
    }

    public function testItSharesTheTeacherNameAndContactEmail(): void
    {
        // Act
        $actual = $this->handleInertiaRequests->share($this->request);

        // Assert
        $expected = [
            'teacherName' => 'Jane Doe',
            'contactEmail' => 'jane@example.com',
        ];
        $this->assertSame($expected, $actual['tutora']);
    }
}
