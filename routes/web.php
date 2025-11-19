<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\EmployeeController;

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
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/tambahpegawai',[EmployeeController::class, 'tambahpegawai'])->name('tambahpegawai');
    Route::post('/insertdata',[EmployeeController::class, 'insertdata'])->name('insertdata');

    Route::get('/tampilkandata/{id}',[EmployeeController::class, 'tampilkandata'])->name('tampilkandata');
    Route::post('/updatedata/{id}',[EmployeeController::class, 'updatedata'])->name('updatedata');

    Route::get('/delete/{id}',[EmployeeController::class, 'delete'])->name('delete');
    Route::resource('divisi', DivisiController::class);
    Route::put('/divisi/edit/{id}', [DivisiController::class, 'update']);
    Route::post('/insertdivisi', [DivisiController::class, 'store']);


});


Route::get('/', function () {
    $jumlahpegawai = Employee::count();
    $jumlahpegawailaki = Employee::where('jeniskelamin', 'laki-laki')->count();
    $jumlahpegawaiperempuan = Employee::where('jeniskelamin', 'perempuan')->count();

    return view('welcome', compact('jumlahpegawai', 'jumlahpegawailaki', 'jumlahpegawaiperempuan'));
})->middleware('auth', 'prevent-back-history');



Route::get('/pegawai',[EmployeeController::class, 'index'])->name('pegawai')->middleware('auth');
Route::get('/pegawai-exportexcel',[EmployeeController::class,'export']);
Route::get('/pegawai-exportpdf',[EmployeeController::class,'exportpdf']);
Route::get('/pegawai-exportword', [EmployeeController::class, 'exportWord'])->name('export.word');

Route::middleware('guest')->get('/login',[LoginController::class, 'login'])->name('login')->middleware('prevent-back-history');
Route::middleware('guest')->post('/loginproses',[LoginController::class, 'loginproses'])->name('loginproses')->middleware('prevent-back-history');
Route::post('/logout',[LoginController::class, 'logout'])->name('logout')->middleware('auth')->middleware('auth','prevent-back-history');

Route::get('/register',[LoginController::class, 'register'])->name('register');
Route::post('/registeruser',[LoginController::class, 'registeruser'])->name('registeruser');