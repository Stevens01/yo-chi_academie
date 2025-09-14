<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('user-login-store', [AuthController::class, 'store'])->name('login.store');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/', function () {
        $users = User::all(); 
        $roles = Role::all(); 
        return view('Welcome', compact('users','roles'));
    })->name('index');
    
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);

    // Notes & Bulletins
Route::get('/notes', [GradeController::class, 'index'])->name('grades.index');

// Emploi du temps (exemple avec paramètre classId)
Route::get('/emplois/{classId}', [TimetableController::class, 'index'])->name('timetables.index');

// Activités extrascolaires
Route::get('/activites', [ActivityController::class, 'index'])->name('activities.index');

// Messagerie
Route::get('/messagerie', [MessageController::class, 'index'])->name('messages.index');

// Documents
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

});
