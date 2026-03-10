<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EmpruntController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\RechercheLivre;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminDashboardController;

Route::get('/etudiant/livres/search', [LivreController::class, 'search'])
    ->name('etudiant.livres.search')
    ->middleware('auth');
    

Route::get('/admin/emprunts', [EmpruntController::class, 'index'])->name('admin.emprunts');
 

Route::get('/etudiant/profil', function () {
    return view('etudiant.profileEtud');
})->name('etudiant.profileEtud');


Route::post('/etudiant/emprunter/{livre}', [\App\Http\Controllers\EmpruntController::class, 'emprunter'])->name('livres.emprunter');
Route::get('/etudiant/emprunts', [EmpruntController::class, 'mesEmprunts'])->name('etudiant.emprunts');

Route::post('/etudiant/emprunts', [EmpruntController::class, 'emprunter'])->name('etudiant.emprunts')->middleware('auth');



Route::get('/etudiant/panel', [EtudiantController::class, 'dashboard'])->name('etudiant.panel');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/etudiant/rechercher', [RechercheLivre::class, 'rechercher'])
    ->name('etudiant.rechercher');
/*
Route::get('/etudiant/panel', function () {
    if (!auth()->check() || auth()->user()->type !== 'etudiant') {
        abort(403, 'Accès refusé. Vous n’êtes pas étudiant.');
    }
    return view('etudiant.panel');
})->name('etudiant.panel');
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'register')->name('register');
    Route::post('register', 'save')->name('register.save');
    Route::get('login', 'login')->name('login');
    Route::post('login', 'loginAction')->name('login.action');
    Route::post('logout', 'logout')->middleware('auth')->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');


    Route::controller(LivreController::class)->prefix('livres')->group(function () {
        Route::get('', 'index')->name('livres.index');
        Route::get('create', 'create')->name('livres.create');
        Route::post('', 'store')->name('livres.store');
        Route::get('edit/{id}', 'edit')->name('livres.edit');
        Route::put('{id}', 'update')->name('livres.update');
        Route::delete('{id}', 'destroy')->name('livres.destroy');
        Route::get('{livre}', 'show')->name('livres.show');
        Route::post('{livre}/avis', [AvisController::class, 'store'])->name('avis.store');
    });

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('', 'index')->name('users.index');
        Route::get('create', 'create')->name('users.create');
        Route::post('', 'store')->name('users.store');
        Route::get('edit/{id}', 'edit')->name('users.edit');
        Route::put('{id}', 'update')->name('users.update');
        Route::delete('{id}', 'destroy')->name('users.destroy');

        Route::controller(EmpruntController::class)->prefix('emprunts')->group(function () {
            Route::get('', 'index')->name('emprunts.index');
            Route::get('create', 'create')->name('emprunts.create');
            Route::post('', 'store')->name('emprunts.store');
            Route::delete('{id}', 'destroy')->name('emprunts.destroy');
            Route::get('edit/{id}', 'edit')->name('emprunts.edit');
            Route::put('{id}', 'update')->name('emprunts.update');
        });
    });

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    Route::controller(AvisController::class)->prefix('avis')->group(function () {
        Route::get('', 'index')->name('avis.index');
        Route::delete('{id}', 'destroy')->name('avis.destroy');
    });
});

Route::get('/etudiant/recommendation', [App\Http\Controllers\EtudiantController::class, 'recommendation'])->name('etudiant.recommendation');