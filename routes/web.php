<?php

use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('paths.index'));

// ── Learning Paths ─────────────────────────────────────────────
Route::get('/paths', [LearningPathController::class, 'index'])->name('paths.index');
Route::get('/paths/create', [LearningPathController::class, 'create'])->name('paths.create');
Route::post('/paths', [LearningPathController::class, 'store'])->name('paths.store');
Route::get('/paths/{path:slug}/edit', [LearningPathController::class, 'edit'])->name('paths.edit');
Route::patch('/paths/{path:slug}', [LearningPathController::class, 'update'])->name('paths.update');
Route::delete('/paths/{path:slug}', [LearningPathController::class, 'destroy'])->name('paths.destroy');

// ── Modules ────────────────────────────────────────────────────
Route::get('/paths/{path:slug}', [ModuleController::class, 'show'])->name('modules.show');
Route::get('/paths/{path:slug}/modules/create', [ModuleController::class, 'create'])->name('modules.create');
Route::post('/paths/{path:slug}/modules', [ModuleController::class, 'store'])->name('modules.store');
Route::get('/paths/{path:slug}/modules/{module:slug}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
Route::patch('/paths/{path:slug}/modules/{module:slug}', [ModuleController::class, 'update'])->name('modules.update');
Route::delete('/paths/{path:slug}/modules/{module:slug}', [ModuleController::class, 'destroy'])->name('modules.destroy');

// ── Materials ──────────────────────────────────────────────────
Route::get('/paths/{path:slug}/{module:slug}', [MaterialController::class, 'show'])->name('materials.show');
Route::get('/paths/{path:slug}/{module:slug}/create', [MaterialController::class, 'create'])->name('materials.create');
Route::post('/paths/{path:slug}/{module:slug}', [MaterialController::class, 'webStore'])->name('materials.webStore');
Route::get('/paths/{path:slug}/{module:slug}/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
Route::patch('/paths/{path:slug}/{module:slug}/{material}', [MaterialController::class, 'update'])->name('materials.update');
Route::delete('/paths/{path:slug}/{module:slug}/{material}', [MaterialController::class, 'destroyMaterial'])->name('materials.destroy');

// ── Test ───────────────────────────────────────────────────────
Route::post('/tes/{material}/generate', [TestController::class, 'generate'])->name('tes.generate');
Route::get('/tes/{session}', [TestController::class, 'show'])->name('tes.show');
Route::post('/tes/{session}/submit', [TestController::class, 'submit'])->name('tes.submit');
Route::get('/tes/hasil/{attempt}', [TestController::class, 'result'])->name('tes.result');
