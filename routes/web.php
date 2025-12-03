<?php

<<<<<<< HEAD
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductsController;
=======
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DashboardController;
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7

Route::get('/', function () {
    return view('welcome');
});
Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});
<<<<<<< HEAD
Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']) ->name('mahasiswa.show');

Route::get('/home',[HomeController::class,'index']) ->name('home');

Route::get('/nama/{param1?}', function ($param1 = '') {
=======
Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');
Route::get('/nama/{param1}', function ($param1) {
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
    return 'Nama saya: '.$param1;
});
Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: '.$param1;
});
<<<<<<< HEAD
Route::get('/nama/{param1?}/{nim?}', function ($param1 = '',$nim='') {
    return 'Nama saya: '.$param1.'<br>Nim : '.$nim;
});

Route::get('/about', function(){
    return view('halaman-about');
});
Route::post('question/store', [QuestionController::class, 'store'])
		->name('question.store');

Route::resource('mhs', MahasiswaController::class);

Route::resource('pelanggan', PelangganController::class);

Route::resource('user', UserController::class);

Route::resource('products', ProductsController::class);

Route::post('/pelanggan/upload', [PelangganController::class, 'uploadFiles'])
    ->name('pelanggan.upload');

Route::post('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan')
    ->middleware('checkislogin');

Route::group(['middleware' => ['checkrole:Admin']], function () {
    Route::resource('user', UserController::class);
});

Route::delete('/pelanggan/file/{id}', [PelangganController::class, 'deleteFile'])
    ->name('pelanggan.file.delete');

    //route login
Route::get('auth', [AuthController::class, 'index']) -> name('auth.index');
Route::post('auth/login', [AuthController::class, 'login']) -> name('auth.login');
Route::get('auth/logout', [AuthController::class, 'logout']) -> name('auth.logout');
=======
Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});
Route::get('dashboard', [DashboardController::class, 'index']) ->name('dashboard');
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
