<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ridercontroller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/add_riders', [AdminController::class, 'add_riders']);
Route::get('/all_riders', [AdminController::class, 'all_riders']);
Route::get('/all_users', [AdminController::class, 'all_users']);
Route::get('/pending_order', [AdminController::class, 'pending_order']);
Route::get('/success_order', [AdminController::class, 'success_order']);
Route::get('/decline_order', [AdminController::class, 'decline_order']);
Route::get('/proccess_order', [AdminController::class, 'process_order']);
Route::post('/upload_rider', [AdminController::class, 'upload_rider']);
Route::get('/edit_rider/{id}', [AdminController::class, 'edit_rider']);
Route::get('/delete_rider/{id}', [AdminController::class, 'delete_rider']);
Route::post('/update_rider/{id}', [AdminController::class, 'update_rider']);

Route::get('/pendingorders', [ridercontroller::class, 'pendingorders']);
Route::get('/succeedOrder', [ridercontroller::class, 'succeedOrder']);
Route::get('/approvedOrder', [ridercontroller::class, 'approvedOrder']);
Route::get('/declineOrder', [ridercontroller::class, 'declineOrder']);
Route::get('/processOrder', [ridercontroller::class, 'processOrder']);
Route::get('/app_req/{id}', [ridercontroller::class, 'app_req']);
Route::get('/dec_req/{id}', [ridercontroller::class, 'dec_req']);
Route::get('/success/{id}', [ridercontroller::class, 'success']);

Route::get('/request_order/{id}', [usercontroller::class, 'request_order']);
Route::post('/request_order', [userController::class, 'request_order']);

Route::get('/', function () {
    return view('user.index');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::id()) {
            if (Auth::user()->usertype == '0') {
                return view('user.index');
            } else if (Auth::user()->usertype == '1') {
                return view('rider.index');
            } else {
                return view('admin.index');
            }
        } else {
            return redirect()->back();
        }
    })->name('dashboard')->middleware('auth' , 'verified');
});
