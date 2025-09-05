<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

// Route::get('tentang', function(){
//     return view('about', [
//         'name' => 'Antony Santos',
//         'email' => 'ahsani@gmail.com'
//     ]);
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// });





Route::get('/dashboard', function () {
    return view('dashboard', [
        'name' => 'Ahsani Fadhli Ilahi',
        'total_rw' => 20,
        'total_rt' => 100,
        'total_warga' => 200,
        'chart_labels' => ['RW 01', 'RW 02', 'RW 03'],
        'chart_data' => [50000, 30000, 70000]
    ]);
});