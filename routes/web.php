<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QcSubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/dashboard', '/qc-submissions')->name('dashboard');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/submissions/{submission}', [AdminController::class, 'show'])->name('admin.show');
    Route::post('/admin/submissions/{submission}/status', [AdminController::class, 'updateStatus'])->name('admin.status');

    Route::get('/qc-submissions', [QcSubmissionController::class, 'index'])->name('qc-submissions.index');
    Route::get('/qc-submissions/create', [QcSubmissionController::class, 'create'])->name('qc-submissions.create');
    Route::post('/qc-submissions', [QcSubmissionController::class, 'store'])->name('qc-submissions.store');
    Route::get('/qc-submissions/{submission}', [QcSubmissionController::class, 'show'])->name('qc-submissions.show');
    Route::get('/qc-submissions/{submission}/attachment', [QcSubmissionController::class, 'download'])->name('qc-submissions.download');
    Route::post('/qc-submissions/{submission}/submit', [QcSubmissionController::class, 'submit'])->name('qc-submissions.submit');
    Route::post('/qc-submissions/{submission}/revision', [QcSubmissionController::class, 'requestRevision'])->name('qc-submissions.revision');
    Route::post('/qc-submissions/{submission}/approve', [QcSubmissionController::class, 'approve'])->name('qc-submissions.approve');
});
