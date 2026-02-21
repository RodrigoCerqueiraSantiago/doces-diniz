<?php

use Illuminate\Support\Facades\Route;



Route::view('/', 'home')->name('home');

Route::view('/produtos', 'produtos')->name('produtos');
Route::view('/nossa-historia', 'nossa-historia')->name('nossa-historia');
Route::get('/contato', fn () => view('contato'))->name('contato');

Route::post('/contato', function () {
    $data = request()->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:180'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    // Para a apresentação (sem depender de configuração de e-mail),
    // apenas confirmamos o envio e registramos no log.
    logger()->info('Contato - Doces Diniz (site)', $data);

    return back()->with('success', 'Mensagem enviada! Em breve entraremos em contato.');
})->name('contato.enviar');
