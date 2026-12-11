<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'email' => $this->email,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'fullName' => $this->full_name,
            'initials' => $this->initials,
            'phone' => $this->phone,
            'avatarImg' => $this->avatar_img,
            'timezone' => $this->timezone,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
            'pastLessonsCount' => $this->whenCounted('pastLessons'),
            'nextLesson' => $this->whenLoaded('nextLesson', fn() => [
                'id' => $this->nextLesson->id,
                'title' => $this->nextLesson->lesson->title,
                'status' => $this->nextLesson->lesson->status,
                'startsAt' => $this->nextLesson->starts_at->toIso8601String(),
                'endsAt' => $this->nextLesson->ends_at->toIso8601String(),
            ]),
        ];
    }
}
