<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PrecedentController;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Clients
    Route::resource('clients', ClientController::class);

    // Cases
    Route::resource('cases', CaseController::class);
    Route::patch('/cases/{case}/status', [CaseController::class, 'updateStatus'])->name('cases.status.update');

    // Hearings
    Route::resource('hearings', HearingController::class);

    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

    // Documents
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Invoices & Billing
    Route::resource('invoices', InvoiceController::class);

    // Payments & Receipts
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    // Expenses
    Route::resource('expenses', ExpenseController::class)->except(['show']);

    // Calendar & Appointments
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Case Precedents & Judgment Research (AWS Open Data)
    Route::prefix('precedents')->name('precedents.')->group(function () {
        Route::get('/', [PrecedentController::class, 'index'])->name('index');
        Route::post('/sync', [PrecedentController::class, 'sync'])->name('sync');
        Route::get('/{precedent}', [PrecedentController::class, 'show'])->name('show');
        Route::get('/{precedent}/pdf', [PrecedentController::class, 'pdf'])->name('pdf');
        Route::patch('/{precedent}/bookmark', [PrecedentController::class, 'toggleBookmark'])->name('bookmark');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/cases', [ReportController::class, 'cases'])->name('cases');
        Route::get('/clients', [ReportController::class, 'clients'])->name('clients');
        Route::get('/hearings', [ReportController::class, 'hearings'])->name('hearings');
        Route::get('/collections', [ReportController::class, 'collections'])->name('collections');
        Route::get('/pending-payments', [ReportController::class, 'pendingPayments'])->name('pending_payments');
        Route::get('/expenses', [ReportController::class, 'expenses'])->name('expenses');
        Route::get('/profit', [ReportController::class, 'profit'])->name('profit');
    });

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/firm', [SettingController::class, 'updateFirm'])->name('settings.firm');
    Route::post('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [SettingController::class, 'updatePassword'])->name('settings.password');
});
