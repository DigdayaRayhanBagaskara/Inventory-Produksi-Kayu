<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
    return redirect('login');
});
//admin
Route::prefix('admin')
    ->namespace('admin')
    ->middleware(['auth'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@index');

        Route::resource('/stok', 'StokController');
        Route::post('/stok/{stokbulanan}', 'StokController@show');
        Route::get('/cetakstokbulanan', 'StokController@cetakstokbulanan');
        Route::post('/cetakstokharian', 'StokController@cetakstokharian');
        
        Route::get('/analisisrls', 'StokController@analisisrls');
        Route::post('/terapkanx', 'StokController@terapkanx');
        Route::get('/cetakanalisisrls', 'StokController@cetakanalisisrls');
        Route::post('/cetakterapkanx', 'StokController@cetakterapkanx');
    });
    
Auth::routes();

Route::get('/home', function () {
    return redirect('/admin');
});
