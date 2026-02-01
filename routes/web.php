<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// កែពី welcome ទៅជាការ Redirect ទៅ products វិញ
Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);
