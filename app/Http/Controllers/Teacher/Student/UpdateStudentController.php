<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teacher\Student;

use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Repositories\Student\StudentRepository;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

final readonly class UpdateStudentController
{
    public function __construct(
        private Gate $gate,
        private Redirector $redirector,
        private UrlGenerator $urlGenerator,
        private StudentRepository $studentRepository,
    ) {}

    public function __invoke(UpdateStudentRequest $updateStudentRequest, Student $student): RedirectResponse
    {
        $this->gate->authorize('update', $student);

        $this->studentRepository->update($student, $updateStudentRequest->toStudentData());

        return $this->redirector->back(fallback: $this->urlGenerator->route('teacher.students.index'));
    }
}
