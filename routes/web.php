<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StafController;
use App\Http\Controllers\SupplierController;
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

Route::get('/',[HomeController::class,'index'])->name('index');

// routes client
Route::get('client',[ClientController::class,'index'])->name('client');
Route::get('add_client',[ClientController::class,'create'])->name('add_client');
Route::post('client_store',[ClientController::class,'insert'])->name('client_store');
Route::get('edit_client/{id}',[ClientController::class,'edit'])->name('edit_client');
Route::post('update_client/{id}',[ClientController::class,'update'])->name('update_client');
Route::get('delete_client/{id}',[ClientController::class,'delete'])->name('delete_client');



// routes invoices
Route::get('invoices',[InvoiceController::class,'index'])->name('invoices');
Route::get('/',[InvoiceController::class,'showHome'])->name('index');
Route::get('create_invoice',[InvoiceController::class,'create'])->name('create_invoice');
Route::post('invoice_store',[InvoiceController::class,'store'])->name('invoice_store');
Route::get('edit_invoice/{id}',[InvoiceController::class,'edit'])->name('edit_invoice');
Route::post('update_invoice/{id}',[InvoiceController::class,'update'])->name('update_invoice');
Route::get('delete_invoice/{id}',[InvoiceController::class,'delete'])->name('delete_invoice');



// routes product
Route::get('products',[ProductController::class,'index'])->name('products');
Route::get('add_product',[ProductController::class,'create'])->name('add_product');
Route::post('product_store',[ProductController::class,'store'])->name('product_store');

// routes reports
Route::get('reports',[ReportController::class,'index'])->name('reports');

// routes staf
Route::get('staf',[StafController::class,'index'])->name('staf');
// Route::get('/',[StafController::class,'showStaf'])->name('index');
Route::get('add_staf',[StafController::class,'create'])->name('add_staf');
Route::post('staf_store',[StafController::class,'store'])->name('staf_store');
Route::get('edit_staf/{id}',[StafController::class,'edit'])->name('edit_staf');
Route::post('update_staf/{id}',[StafController::class,'update'])->name('update_staf');
Route::get('delete_staf/{id}',[StafController::class,'delete'])->name('delete_staf');


// routes suppliers
Route::get('suppliers',[SupplierController::class,'index'])->name('suppliers');
Route::get('add_supplier',[SupplierController::class,'create'])->name('add_supplier');
Route::post('supplier_store',[SupplierController::class,'store'])->name('supplier_store');
Route::get('edit_supplier/{id}',[SupplierController::class,'edit'])->name('edit_supplier');
Route::post('update_supplier/{id}',[SupplierController::class,'update'])->name('update_supplier');
Route::get('delete_supplier/{id}',[SupplierController::class,'delete'])->name('delete_supplier');
