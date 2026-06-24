<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\SuperAdminController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::resource('companies', CompanyController::class);

    Route::get('/companies/{company}/invite-admin', [InvitationController::class, 'create'])
    ->name('invitations.create');

    Route::post('/companies/{company}/invite-admin', [InvitationController::class, 'store'])
    ->name('invitations.store');

    Route::get('/super-admin/urls', [SuperAdminController::class, 'urls']);
});

  // Route::middleware(['auth', 'role:admin'])
   // ->get('/admin/dashboard', [AdminDashboardController::class, 'index'])
   // ->name('admin.dashboard');


Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users/invite', [UserController::class, 'create'])
        ->name('users.invite');

    Route::post('/users/invite', [UserController::class, 'store'])
        ->name('users.store');

       
});


 Route::get('/register/{token}', [InvitationController::class, 'showRegistrationForm'])
    ->name('invitation.register');

    Route::post('/register/{token}', [InvitationController::class, 'register']);


Route::middleware(['auth'])->group(function () {

    Route::resource('short-urls', ShortUrlController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';

Route::get('/{code}', [ShortUrlController::class, 'redirect'])
        ->name('short-url.redirect');
