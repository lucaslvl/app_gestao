<?php

use Illuminate\Support\Facades\Route;


Route::get('/', [\App\http\Controllers\HomeController::class, 'home'])->name('website.index');

Route::get('/sobre', [\App\http\Controllers\AboutController::class, 'about'])->name('website.about');

Route::get('/contato', [\App\http\Controllers\ContactController::class, 'contact'])->name('website.contact');

Route::get('/login', function () {
    return 'Login';
})->name('website.login');


Route::prefix('/app')->group(function () {
    Route::get('/clientes', function () {
        return 'Clientes';
    })->name('clients');
    Route::get('/fornecedores', [\App\http\Controllers\FornecedorController::class, 'index'])->name('fornecedores');
    Route::get('/produtos', function () {
        return 'Produtos';
    })->name('products');
});

Route::get('/test/{p1}/{p2}', [\App\http\Controllers\TestController::class, 'test'])->name('test');

Route::fallback(function () {
    echo 'A rota acessada nao existe. <a href="' . route('website.index') . '">Clique aqui </a>para ir para a pagina inicial';
});
