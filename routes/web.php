<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;

Route::get('/', [AnalysisController::class, 'index'])->name('shopping.index');
Route::post('/upload', [AnalysisController::class, 'upload'])->name('shopping.upload');
Route::get('/result', [AnalysisController::class, 'showResult'])->name('shopping.result');
Route::get('/download-template', [AnalysisController::class, 'downloadTemplate'])->name('shopping.template');
