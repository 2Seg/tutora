<?php

declare(strict_types=1);

namespace App\Repositories\Event;

use App\Data\Event\CreateEventData;
use App\Data\Event\UpdateEventData;
use App\Enums\EventType;
use App\Enums\LessonStatus;
use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class EloquentEventRepository implements EventRepository
{
    public function getFromUserBetween(User $user, CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return $user->events()
            ->where('starts_at', '<', $to->utc())
            ->where('ends_at', '>', $from->utc())
            ->get();
    }

    public function getTodayLessonsFromUser(User $user): Collection
    {
        $today = CarbonImmutable::now($user->timezone)->startOfDay();

        return $user->events()
            ->where('type', EventType::Lesson)
            ->where('starts_at', '<', $today->addDay()->utc())
            ->where('ends_at', '>', $today->utc())
            ->orderBy('starts_at')
            ->get();
    }

    public function storeForUser(User $user, CreateEventData $createEventData): void
    {
        $user->getConnection()->transaction(function () use ($user, $createEventData) {
            $event = $user->events()->create([
                'type' => $createEventData->type,
                'starts_at' => $createEventData->startsAt,
                'ends_at' => $createEventData->endsAt,
            ]);

            if ($createEventData->createLessonData !== null) {
                $event->lesson()->create([
                    'student_id' => $createEventData->createLessonData->studentId,
                    'status' => $createEventData->createLessonData->status,
                    'title' => $createEventData->createLessonData->title,
                ]);
            }
        });
    }

    public function update(Event $event, UpdateEventData $updateEventData): void
    {
        if ($updateEventData->lessonTitle !== null) {
            $event->lesson->update(['title' => $updateEventData->lessonTitle]);

            return;
        }

        $event->update([
            'starts_at' => $updateEventData->startsAt,
            'ends_at' => $updateEventData->endsAt,
        ]);
    }

    public function plan(Event $event): void
    {
        $event->lesson->update(['status' => LessonStatus::Planned]);
    }

    public function cancel(Event $event): void
    {
        $event->lesson->update(['status' => LessonStatus::Cancelled]);
    }

    public function delete(Event $event): void
    {
        $event->delete();
    }
}
