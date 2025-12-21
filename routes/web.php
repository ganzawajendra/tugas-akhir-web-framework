<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CapstoneGroupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::group(['middleware' => ['auth', 'checkRole:admin']], function(){
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/manage-users', [DashboardController::class, 'manageUsers'])->name('admin.manage-users');
    Route::get('/admin/manage-capstone-groups', [CapstoneGroupController::class, 'admin'])->name('admin.manage-capstone-groups');
    Route::delete('/admin/manage-users/{id}', [DashboardController::class, 'deleteUser'])->name('admin.delete-user');
    Route::get('/admin/manage-capstone-groups/{id}/edit', [CapstoneGroupController::class, 'editCapstoneGroup'])->name('admin.edit-capstone-group');
    Route::put('/admin/manage-capstone-groups/{id}', [CapstoneGroupController::class, 'updateCapstoneGroup'])->name('admin.update-capstone-group');
});

Route::group(['middleware' => ['auth', 'checkRole:user']], function(){
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
    Route::get('/capstone-group', [CapstoneGroupController::class, 'student'])->name('student.capstone-group');
    Route::get('/capstone-group/add', [CapstoneGroupController::class, 'addGroup'])->name('student.capstone-group.add');
    Route::post('/capstone-group/store', [CapstoneGroupController::class, 'store'])->name('student.capstone-group.store');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::get('/edit-profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');

});

Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
