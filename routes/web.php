<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Middleware\SchoolController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/add', [ProductController::class, 'addview'])->name('products.addview');
Route::post('/create', [ProductController::class, 'createData'])->name('products.create');
Route::get('/edit/{id}', [ProductController::class, 'editview'])->name('products.editview');
Route::put('/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('products.delete');


Route::get('/home', [EmployeeController::class, 'employee'])->name('employees.home');
Route::get('/addemployee', [EmployeeController::class, 'addemployee'])->name('employees.add');
Route::post('/createemployee', [EmployeeController::class, 'create'])->name('employees.create');
Route::get('/editemployee/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/updateemployee/{id}', [EmployeeController::class, 'update'])->name('employees.update');

//middleware group
Route::middleware(['check'])->group(function(){
    Route::get('/school', [SchoolController::class, 'school'])->name('school');
    Route::get('/addschool', [SchoolController::class, 'addschool'])->name('addschool');
});

// single middleware
Route::get('/single-school',[SchoolController::class,'school'])->middleware('agecheck')->name('school');
// Group name and Single middleware alias have NOTHING to do with each other.
// check → group name
// agecheck → single middleware alias


// global middleware
Route::get('/global-school',[SchoolController::class,'school'])->name('school');