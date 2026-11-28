<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\PanitiaUserController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\OrganizerScannerController;
use App\Http\Controllers\Panitia\DashboardController as PanitiaDashboardController;
use App\Http\Controllers\Panitia\ScannerController as PanitiaScannerController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicRegistrationController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::post('/events/{event}/registrations', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registrations.store');
Route::get('/events/{event}/register', [PublicRegistrationController::class, 'show'])
    ->name('events.register');

Route::get('/ticket/{token}', [TicketController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.show');
Route::post('/ticket/{token}/email', [PublicRegistrationController::class, 'resend'])
    ->middleware('throttle:5,1')
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.email');
Route::post('/ticket/{token}/feedback', [SurveyController::class, 'store'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.feedback');
Route::post('/ticket/{token}/survey/email', [SurveyController::class, 'resendInvitation'])
    ->middleware('throttle:5,1')
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.survey.email');
Route::get('/ticket/{token}/certificate.pdf', [CertificateController::class, 'download'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.certificate');
Route::post('/ticket/{token}/certificate/email', [CertificateController::class, 'resend'])
    ->middleware('throttle:5,1')
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('tickets.certificate.email');
Route::get('/verify/{certificate}', [CertificateController::class, 'verify'])
    ->where('certificate', '[A-Z0-9]{12}')
    ->name('certificates.verify');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::post('/admins', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/admins/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/admins/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/panitia', [PanitiaUserController::class, 'store'])->name('panitia.store');
    Route::put('/panitia/{user}', [PanitiaUserController::class, 'update'])->name('panitia.update');
    Route::delete('/panitia/{user}', [PanitiaUserController::class, 'destroy'])->name('panitia.destroy');
    Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::put('/registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('/registrations/bulk-delete', [RegistrationController::class, 'bulkDestroy'])->name('registrations.bulk-destroy');
    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/bulk-delete', [EventController::class, 'bulkDestroy'])->name('events.bulk-destroy');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::post('/events/{event}/scanner-link', [EventController::class, 'createScannerLink'])->name('events.scanner-link');
    Route::patch('/events/{event}/scanner', [EventController::class, 'updateScanner'])->name('events.scanner');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/bulk-delete', [TestimonialController::class, 'bulkDestroy'])->name('testimonials.bulk-destroy');
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
});

Route::prefix('panitia')->name('panitia.')->middleware(['auth', 'panitia'])->group(function (): void {
    Route::get('/', [PanitiaDashboardController::class, 'index'])->name('index');
    Route::post('/events/{event}/attendance', [PanitiaScannerController::class, 'recordAttendance'])
        ->middleware('throttle:60,1')
        ->name('scanner.attendance');
    Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::put('/registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('/registrations/bulk-delete', [RegistrationController::class, 'bulkDestroy'])->name('registrations.bulk-destroy');
    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::get('/scan/{token}', [OrganizerScannerController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('scanner.show');
Route::post('/scan/{token}/attendance', [OrganizerScannerController::class, 'recordAttendance'])
    ->middleware('throttle:60,1')
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('scanner.attendance');
