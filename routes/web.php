<?php


use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $product = Product::query()->first();
    return view('reviewer', ['product' => $product]);
});

Route::get('login', function () {
    $user = User::query()->createOrFirst([ 'email' => 'email'], ['name' => 'laksm', 'email' => 'email', 'password' => 'password']);

   Auth::login($user);

   return redirect()->intended();
})->name('login');

Route::get('logout', function ()  {
   Auth::logout();
});
