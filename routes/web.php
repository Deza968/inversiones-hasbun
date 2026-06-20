<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/', function () {
    $featuredProducts = Product::query()
        ->where('is_featured', true)
        ->orderBy('sort_order')
        ->take(4)
        ->get();

    return view('inicio', [
        'featuredProducts' => $featuredProducts,
    ]);
});

Route::get('/quienes-somos', function () {
    return view('quienes-somos');
});

Route::get('/servicios', function () {
    return view('servicios');
});

Route::get('/productos', function () {
    $products = Product::query()
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $featuredProducts = $products->where('is_featured', true)->values();

    return view('productos', [
        'products' => $products,
        'featuredProducts' => $featuredProducts->isNotEmpty() ? $featuredProducts : $products->take(4),
    ]);
});

Route::get('/contacto', function () {
    return view('contacto');
});
