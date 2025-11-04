<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function (){
    return view('about-Us.about');
})->name('about');

Route::get('/artikel', function() {
    return view('artikel.artikel');
})->name('artikel');

Route::get('/hubungi', function() {
    return view('hubungi-kami.hubungi');
})->name('hubungi');

Route::get('/layanan', function () {
    return view('layanan-kami.layanan');
})->name('layanan');

// Route untuk menampilkan halaman contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// Route untuk submit form contact
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');