<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teacher;

use App\Repositories\Event\EventRepository;
use Illuminate\Http\Request;
use Inertia\Response;
use Inertia\ResponseFactory;

final readonly class ShowDashboardController
{
    public function __construct(
        private ResponseFactory $inertia,
        private EventRepository $eventRepository,
    ) {}

    public function __invoke(Request $request): Response
    {
        return $this->inertia->render('teacher/Dashboard', [
            'todayLessons' => $this->eventRepository
                ->getTodayLessonsFromUser($request->user())
                ->toResourceCollection()
                ->resolve(),
        ]);
    }
}
