<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Laravel\Fortify\Features;
use App\Http\Controllers\ProyectoController;

/*
|--------------------------------------------------------------------------
| Página principal (HOME)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home'); // ESTA SERÁ TU PÁGINA HOME
})->name('home');

/*
|--------------------------------------------------------------------------
| Menú principal (ya dentro del sistema)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Página del menú principal
    Route::get('/menu', function () {
        return view('menu');
    })->name('menu');


    /*
    |--------------------------------------------------------------------------
    | Listado de Proyectos
    |--------------------------------------------------------------------------
    */
 Route::get('/proyectos', [ProyectoController::class, 'index'])
    ->middleware('auth')
    ->name('proyectos.index');

    /*
    |--------------------------------------------------------------------------
    | Listado de Usuarios
    |--------------------------------------------------------------------------
    */
    Route::get('/usuarios', function () {
        return view('usuarios.index');
    })->name('usuarios.index');


    /*
    |--------------------------------------------------------------------------
    | Dashboard final
    |--------------------------------------------------------------------------
    */
    Route::view('dashboard', 'dashboard')
        ->middleware(['auth', 'verified'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Ajustes de Usuario (Fortify)
    |--------------------------------------------------------------------------
    */

    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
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
