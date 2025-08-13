<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\PredictionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Data Latih
Route::get('/training', [TrainingController::class, 'index'])->name('training.index');
Route::get('/training/create', [TrainingController::class, 'create'])->name('training.create');
Route::post('/training', [TrainingController::class, 'store'])->name('training.store');
Route::get('/training/{training}/edit', [TrainingController::class, 'edit'])->name('training.edit');
Route::put('/training/{training}', [TrainingController::class, 'update'])->name('training.update');
Route::delete('/training/{training}', [TrainingController::class, 'destroy'])->name('training.destroy');
Route::post('/training/train', [TrainingController::class, 'train'])->name('training.train');

// Prediksi
Route::get('/predict', [PredictionController::class, 'index'])->name('predict.index');
Route::get('/predict/create', [PredictionController::class, 'create'])->name('predict.create');
Route::post('/predict', [PredictionController::class, 'store'])->name('predict.store');
