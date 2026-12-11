<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Teacher\Calendar\Events\CancelEventController;
use App\Http\Controllers\Teacher\Calendar\Events\CreateEventController;
use App\Http\Controllers\Teacher\Calendar\Events\DeleteEventController;
use App\Http\Controllers\Teacher\Calendar\Events\PlanEventController;
use App\Http\Controllers\Teacher\Calendar\Events\UpdateEventController;
use App\Http\Controllers\Teacher\Calendar\ShowCalendarController;
use App\Http\Controllers\Teacher\Calendar\UpdateAvailabilitiesController;
use App\Http\Controllers\Teacher\ShowDashboardController;
use App\Http\Controllers\Teacher\Student\CreateStudentController;
use App\Http\Controllers\Teacher\Student\ListStudentsController;
use App\Http\Controllers\Teacher\Student\UpdateStudentController;
use Illuminate\Routing\Router;

/** @var Router $router */

$router->inertia('/', 'public/Home')->name('home');
$router->inertia('/privacy', 'public/Privacy')->name('privacy');

$router->middleware('guest')->name('auth.')->group(function (Router $router) {
    $router->inertia('/login', 'auth/Login')->name('show');
    $router->post('/login', LoginController::class)->name('login');
});

$router->middleware('auth')->group(function (Router $router) {
    $router->post('/logout', LogoutController::class)->name('auth.logout');

    $router->prefix('teacher')->name('teacher.')->group(function (Router $router) {
        $router->get('/', ShowDashboardController::class)->name('dashboard');

        $router->prefix('students')->name('students.')->group(function (Router $router) {
            $router->get('/', ListStudentsController::class)->name('index');
            $router->post('/', CreateStudentController::class)->name('store');
            $router->patch('/{student}', UpdateStudentController::class)->name('update');
        });

        $router->prefix('calendar')->name('calendar.')->group(function (Router $router) {
            $router->get('/', ShowCalendarController::class)->name('show');
            $router->put('/availabilities', UpdateAvailabilitiesController::class)->name('availabilities.update');

            $router->prefix('events')->name('events.')->group(function (Router $router) {
                $router->post('/', CreateEventController::class)->name('store');

                $router->prefix('{event}')->group(function (Router $router) {
                    $router->patch('/', UpdateEventController::class)->name('update');
                    $router->delete('/', DeleteEventController::class)->name('delete');
                    $router->patch('/plan', PlanEventController::class)->name('plan');
                    $router->patch('/cancel', CancelEventController::class)->name('cancel');
                });
            });
        });
    });
});
