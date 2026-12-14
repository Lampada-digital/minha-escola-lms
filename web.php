<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Admin\CourseController;
use Illuminate\Support\Facades\Route;
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/cursos/{course:slug}', [PortalController::class, 'show'])->name('courses.show');
Route::middleware('guest')->group(function () {
 Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
 Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
 Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
 Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
 Route::get('/dashboard', DashboardController::class)->name('dashboard');
 Route::post('/cursos/{course:slug}/matricular', [LearningController::class, 'enroll'])->name('courses.enroll');
 Route::get('/minha-aprendizagem', [LearningController::class, 'index'])->name('learning.index');
 Route::get('/aulas/{lesson}', [LearningController::class, 'show'])->name('lessons.show');
 Route::post('/aulas/{lesson}/concluir', [LearningController::class, 'complete'])->name('lessons.complete');
 Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
  Route::resource('courses', CourseController::class)->except(['show']);
 });
});
