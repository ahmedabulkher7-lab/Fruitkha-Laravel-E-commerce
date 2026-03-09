<?php
use App\Http\Controllers\CartControlller;
use App\Http\Controllers\CategoriesControlller;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductControlller;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $carigories = DB::table('carigories')->get();
    return view('welcome', ['categories' => $carigories]);
})->name('home');

Route::get('/categories', [CategoriesControlller::class,'index'])->name('categories');

Route::get('/products/{category_id?}',[ProductControlller::class,'index'])->name('shope');
Route::get('/product_details/{id}',[ProductControlller::class,'show_details'])->name('show_details');

Route::get('/cart',[CartControlller::class,'index'])->name('cart');
Route::post('/cart',[CartControlller::class,'store'])->name('cart.add');
Route::delete('/cart/{id}',[CartControlller::class,'destroy'])->name('cart.remove');
Route::patch('/cart/{id}', [CartControlller::class,'update'])->name('cart.update');

// Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout')->middleware('auth');

Route::post('/order',[OrderController::class,'store'])->name('order.store');

// Route::middleware('auth')->group(function(){

    Route::get('/checkout', [CheckoutController::class,'checkout'])->name('checkout');

    Route::post('/order',[OrderController::class,'store'])->name('order.store');

// });

Route::get('/success/{id}', [OrderController::class, 'success'])->name('success');
Route::get('/failed', [PaymentController::class, 'failed'])->name('failed');

Route::get('/search', [ProductControlller::class, 'search'])->name('product.search');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');

Route::post('/contact-send', [ContactController::class,'send'])
->name('contact.send');



Route::get('/about', function () {
    return view('about');
})->name('about');


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';