<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::get('/',function(){
    return redirect('posts');
});

Route::resource('posts',PostController::class)->only(['index', 'show']);

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {

    Route::resource('posts', PostController::class)->except(['index', 'show']);

    Route::get('posts',[PostController::class, 'adminIndex'])->name('adminIndex');

    Route::get('users',[UserController::class,'index'])->name('adminUsers');

    Route::patch('users/{userId}/role',[UserController::class,'updateRole'])->name('updateRole');

});

Route::middleware('guest')->group(function() {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password',[ForgotPasswordController::class,'showForgotForm'])->name('password.request');
    Route::post('/forgot-password',[ForgotPasswordController::class,'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}',[ResetPasswordController::class,'showResetForm'])->name('password.reset');
    Route::post('/reset-password',[ResetPasswordController::class,'resetPassword'])->name('password.update');

});

//Стандарт laravel
Route::middleware('auth')->group(function(){
    Route::get('/email/verify',function(){
        return view('post.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}',function(EmailVerificationRequest  $request){
        $request->fulfill();

        return redirect('/');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification',function(\Illuminate\Http\Request $request){
        $request->user()->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with('messages','Письмо для подтверждения отправлено');
    })->name('verification.send');

    //Route::middleware('verified')->group();
    //Только для пользователей с подтвержденным email
});
