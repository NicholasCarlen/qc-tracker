<?php

use App\Http\Controllers\QcSubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/qc-submissions', [QcSubmissionController::class, 'store'])->name('qc-submissions.store');
    Route::post('/qc-submissions/{submission}/submit', [QcSubmissionController::class, 'submit'])->name('qc-submissions.submit');
    Route::post('/qc-submissions/{submission}/revision', [QcSubmissionController::class, 'requestRevision'])->name('qc-submissions.revision');
    Route::post('/qc-submissions/{submission}/approve', [QcSubmissionController::class, 'approve'])->name('qc-submissions.approve');
});
