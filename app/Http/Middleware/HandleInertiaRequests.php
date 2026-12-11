<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Resources\Auth\UserResource;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Request;
use Inertia\Middleware;

final class HandleInertiaRequests extends Middleware
{
    public function __construct(private readonly Repository $config) {}

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => fn() => $request->user()
                    ? (new UserResource($request->user()))->resolve()
                    : null,
            ],
            'tutora' => [
                'teacherName' => $this->config->get('tutora.teacher_name'),
                'contactEmail' => $this->config->get('tutora.contact_email'),
            ],
        ];
    }
}
