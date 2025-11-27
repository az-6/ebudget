<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

// Admin Routes - Only Super Admin
Route::middleware(['auth', 'role:Super Admin'])->prefix('admin')->group(function () {
    Volt::route('users', 'users.index')->name('admin.users.index');
    Volt::route('users/create', 'users.create')->name('admin.users.create');
    Volt::route('users/{id}/edit', 'users.edit')->name('admin.users.edit');
});

// Majelis Routes - Super Admin and Admin_Majelis
Route::middleware(['auth', 'role:Super Admin,Admin_Majelis'])->prefix('admin')->group(function () {
    Volt::route('majelis', 'majelis.index')->name('admin.majelis.index');
    Volt::route('majelis/create', 'majelis.create')->name('admin.majelis.create');
    Volt::route('majelis/{id}/edit', 'majelis.edit')->name('admin.majelis.edit');
    
    // Majelis Member Routes
    Volt::route('majelis-member', 'majelis-member.index')->name('admin.majelis-member.index');
    Volt::route('majelis-member/create', 'majelis-member.create')->name('admin.majelis-member.create');
    Volt::route('majelis-member/{id}/edit', 'majelis-member.edit')->name('admin.majelis-member.edit');
});

// Submission Type Routes - Super Admin and Pimpinan
Route::middleware(['auth', 'role:Super Admin,Pimpinan'])->prefix('admin')->group(function () {
    Volt::route('submission-type', 'submission-type.index')->name('admin.submission-type.index');
    Volt::route('submission-type/create', 'submission-type.create')->name('admin.submission-type.create');
    Volt::route('submission-type/{id}/edit', 'submission-type.edit')->name('admin.submission-type.edit');
});

// Submission Routes - Admin_Majelis, Ketua_Bidang, Pimpinan, Super Admin
Route::middleware(['auth', 'role:Super Admin,Pimpinan,Ketua_Bidang,Admin_Majelis'])->group(function () {
    Volt::route('submission', 'submission.index')->name('submission.index');
    Volt::route('submission/create', 'submission.create')->name('submission.create');
    Volt::route('submission/{id}', 'submission.show')->name('submission.show');
    Volt::route('submission/{id}/edit', 'submission.edit')->name('submission.edit');
});

// Approval Routes - Only Pimpinan and Super Admin
Route::middleware(['auth', 'role:Super Admin,Pimpinan'])->group(function () {
    Volt::route('approval', 'submission.approval')->name('submission.approval');
});

// Report Routes - Admin_Majelis, Ketua_Bidang, Pimpinan, Super Admin
Route::middleware(['auth', 'role:Super Admin,Pimpinan,Ketua_Bidang,Admin_Majelis'])->group(function () {
    Volt::route('report', 'report.index')->name('report.index');
    Volt::route('report/create', 'report.create')->name('report.create');
    Volt::route('report/{id}', 'report.show')->name('report.show');
    Volt::route('report/{id}/edit', 'report.edit')->name('report.edit');
});

// Workprogram Routes - Admin_Majelis, Ketua_Bidang, Pimpinan, Super Admin
Route::middleware(['auth', 'role:Super Admin,Pimpinan,Ketua_Bidang,Admin_Majelis'])->group(function () {
    Volt::route('workprogram', 'workprogram.index')->name('workprogram.index');
    Volt::route('workprogram/create', 'workprogram.create')->name('workprogram.create');
    Volt::route('workprogram/{id}', 'workprogram.show')->name('workprogram.show');
    Volt::route('workprogram/{id}/edit', 'workprogram.edit')->name('workprogram.edit');
});


