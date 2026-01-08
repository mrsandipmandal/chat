<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\ChatController;


/* Login */
Route::get('/', [AdminController::class, 'website']);
Route::get('/login', [AdminController::class, 'login']);
Route::post('/login', [AdminController::class, 'logins']);


Route::middleware(['isLogged'])->group(function () {
    /* Dashbord and password change */
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'dashboard');
        Route::post('/change-password', 'changepass');
        Route::post('/change-password', 'changepass');

        Route::get('/menu-setup', 'menu_setup')->name('menu.setup');
        Route::post('/menu-setup', 'menu_setups')->name('menu.save');
        Route::get('/menu-edit', 'menu_edit')->name('menu.edit');
        Route::get('/menu-assign', 'menu_assign');
        Route::post('/menu-assigns', 'menu_assigns')->name('menu.assign');
        Route::get('/menu-status-update', 'menu_status_update')->name('menu.status.update');

        /* Chat */
        Route::get('/messages', function () {
            return view('chat.index');
        });

        Route::post('/messages/send', [ChatController::class,'sendMessage']);
        Route::post('/messages/typing', [ChatController::class,'typing']);
        Route::post('/messages/mark-seen', [ChatController::class,'markSeen']);
        Route::post('/messages/upload', [ChatController::class,'upload']);
        Route::get('/messages/history', [ChatController::class,'history']);

    });

    /* Setup  */
    Route::controller(SetupController::class)->group(function () {

        Route::get('/game-entry', 'Game_Entry')->name('Game.Entry');
        Route::post('/game-entry', 'Game_Entrys')->name('Game.Store');

    });

});

/* Logout */
Route::get('/logout', function () {
    session()->forget(['isLoged']);
    return redirect("/dashboard");
});

/* If Route is not found in menu then it will redirect to noaccess page */
Route::get('/noaccess', function () {
    return view('errors.noaccess');
});
