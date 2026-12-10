<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\Student\StudentData;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateStudentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['nullable', 'string', 'email', 'max:255', Rule::unique('students', 'email')->ignore($this->getStudent())],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9](?: ?\d){7,14}$/'],
            'timezone' => ['required', 'string', 'max:64', 'timezone'],
        ];
    }

    public function toStudentData(): StudentData
    {
        $attributes = $this->validated();

        return new StudentData(
            $attributes['email'] ?? null,
            $attributes['first_name'],
            $attributes['last_name'],
            $attributes['phone'],
            $attributes['timezone'],
        );
    }

    private function getStudent(): Student
    {
        $student = $this->route('student');

        assert($student instanceof Student);

        return $student;
    }
}
