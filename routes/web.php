<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/',function(){
    return redirect('posts');
});

Route::resource('posts',PostController::class)->only(['index', 'show']);

Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('posts',PostController::class)->except(['index', 'show']);

});
