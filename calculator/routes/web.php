<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CourseFormController;
Route::get('/', function () {
    return view('auth.login');
});
// Route::get('/', function () {
//     return view('welcome');
// });
Route::post('/login',[LoginController::class,'login'])->name('login');

//calculation
Route::post('/calculator/add',[CalController::class,'add'])->name('calculator.add');
Route::post('/calculator/sub',[CalController::class,'sub'])->name('calculator.sub');
Route::post('/calculator/dev',[CalController::class,'dev'])->name('calculator.dev');
Route::post('/calculator/mul',[CalController::class,'mul'])->name('calculator.mul');
Route::post('/calculator/pre',[CalController::class,'pre'])->name('calculator.pre');

//
Route::post('/calculator/calculate',[CalController::class,'calculate'])->name('calculator.calculate');
//------

//-------testing-----------
Route::post('/tp/add',[TpController::class,'add'])->name('tp.add');
//----------------------

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/calculator', function () {
    return view('calculator');
})->middleware(['auth', 'verified'])->name('calculator.index');

Route::get('/Tp',function(){
    return view('tp');
})->middleware(['auth','verified'])->name('tp');

//Registration Form Route
Route::get('/regForm',function(){
    return view('registrationForm');
})->middleware(['auth','verified'])->name('regForm');


Route::post('/details/add',[RegistrationController::class,'store'])->name('RegDetail.store');

// Route::get('/details',function(){
//     return view('RegisteredUserDetails');
// })->middleware(['auth','verified'])->name('regUsers');

//get
Route::get('details',[RegistrationController::class,'index'])->name('regUsers');

//delete
Route::delete('reg/{id}',[RegistrationController::class, 'destroy' ])->name('RegDetail.destroy');

//search detail
Route::get('reg/{id}',[RegistrationController::class,'edit'])->name('findDet');

//Update
Route::patch('reg/{id}/edit',[RegistrationController::class,'update'])->name('RegDetail.update');

//------------------

//--------course Routes-------
Route::get('/courseForm',function(){
    return view('CourseForm');
})->middleware(['auth','verified'])->name('courseForm');

Route::post('course',[CourseFormController::class,'store'])->name('course.store');
Route::get('course',[CourseFormController::class,'index'])->name('course.index');
//Route::get('course\{id}',[CourseFormController::class,'find'])->name('course.find');
Route::get('course\{id}',[CourseFormController::class,'find'])->name('course.find');
Route::patch('course\{id}\update',[CourseFormController::class,'update'])->name('course.update');

Route::delete('course\{id}',[CourseFormController::class,'destroy'])->name('course.destroy');
//------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
