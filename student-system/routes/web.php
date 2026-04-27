<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', fn() => redirect('/students'));

// Students CRUD
Route::get('/students',             [StudentController::class, 'index']);
Route::get('/students/create',      [StudentController::class, 'create']);
Route::post('/students',            [StudentController::class, 'store']);
Route::get('/students/{id}/edit',   [StudentController::class, 'edit']);
Route::put('/students/{id}',        [StudentController::class, 'update']);
Route::delete('/students/{id}',     [StudentController::class, 'destroy']);

// Exports
Route::get('/students/export/csv',  [StudentController::class, 'exportCsv']);
Route::get('/students/export/pdf',  [StudentController::class, 'exportPdf']);
