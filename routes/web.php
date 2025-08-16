<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\It_EmployeeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('it-employees/create', [It_EmployeeController::class, 'create'])->name('it-employees.create');
Route::get('it-employees/store', [It_EmployeeController::class, 'store'])->name('it-employees.store');
Route::get('it-employees/edit/{id}', [It_EmployeeController::class, 'edit'])->name('it-employees.edit');
Route::get('it-employees/{id}/update', [It_EmployeeController::class, 'update'])->name('it-employees.update');
Route::delete('it-employees/{id}', [It_EmployeeController::class, 'destroy'])->name('it-employees.destroy');
Route::get('it-employees', [It_EmployeeController::class, 'index'])->name('it-employees');