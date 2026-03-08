<?php

use App\Http\Controllers\admin\AdvertisementController;
use App\Http\Controllers\admin\ArchiveNewsController;
use App\Http\Controllers\admin\CompanyController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\VideoNewsController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ui\PagesController;
use Illuminate\Support\Facades\Route;


Route::get('about', [PagesController::class, 'about'])->name('about');
Route::get('faq', [PagesController::class, 'faq'])->name('faq');
Route::get('contact', [PagesController::class, 'contact'])->name('contact');
//================
Route::get('/', [App\Http\Controllers\ui\HomeController::class, 'index'])->name('home');
Route::get('news{id}', [App\Http\Controllers\ui\Details::class, 'show'])->name('news');
//----------------
Route::get('latest', [PagesController::class, 'latest'])->name('latest');
Route::get('bangladesh', [PagesController::class, 'bangladesh'])->name('bangladesh');
Route::get('world', [PagesController::class, 'world'])->name('world');
Route::get('business', [PagesController::class, 'business'])->name('business');
Route::get('politics', [PagesController::class, 'politics'])->name('politics');
Route::get('sports', [PagesController::class, 'sports'])->name('sports');
Route::get('intertainment', [PagesController::class, 'intertainment'])->name('intertainment');
Route::get('openion', [PagesController::class, 'openion'])->name('openion');
Route::get('job', [PagesController::class, 'job'])->name('job');
Route::get('lifestyle', [PagesController::class, 'lifestyle'])->name('lifestyle');
Route::get('video', [PagesController::class, 'video'])->name('video');
//==================


Route::middleware(['auth','verified'])->prefix('admin')->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('company', CompanyController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('users', UserController::class);
    Route::get('users-isactive/{status}/{id}', [UserController::class, 'isactive'])->name('usr.isactive');
    Route::post('users-import', [UserController::class, 'import'])->name('users.import');

    Route::resource('news', NewsController::class);
    Route::get('news-isactive/{status}/{id}', [NewsController::class, 'isactive'])->name('pro.isactive');
    Route::delete('news-image-destroy/{id}', [NewsController::class, 'destroyImage'])->name('news.destroy_image');
    
    Route::resource('archive', ArchiveNewsController::class);
    Route::get('archive-isactive/{status}/{id}', [ArchiveNewsController::class, 'isactive'])->name('ord.isactive');
    
    Route::resource('videonews', VideoNewsController::class);
    Route::get('videonews-isactive/{status}/{id}', [VideoNewsController::class, 'isactive'])->name('vdo.isactive');

    Route::resource('advertisement', AdvertisementController::class);
    Route::get('advertisement-isactive/{status}/{id}', [AdvertisementController::class, 'isactive'])->name('adv.isactive');
    
    Route::post('/ads-chunk-upload',
        [AdvertisementController::class,'chunkUpload']
    )->name('ads.chunk.upload');


});
require __DIR__.'/auth.php';
