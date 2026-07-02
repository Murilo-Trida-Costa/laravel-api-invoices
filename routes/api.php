<?php

//ARQUIVOS DAS ROTAS A API
//Arquivo com as rotas da minha API
//php artisan install:api | Comando que cria o arquivo da API

use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//ENDPOINTS
//Um endpoint de API é a URL específica ou o endereço digital onde um serviço ou recurso
//de software pode ser acessado por outra aplicação. Ou seja, as Rotas

//Pegando todos os usuário
Route::get('/users', [UserController::class, 'index']);

//Pegando apenas um usuário
Route::get('/users/{id}', [UserController::class, 'show']);

//Pegando todos os invoides
Route::get('/invoices', [InvoiceController::class, 'index']);

//Pegando apenas um invice
Route::get('/invoices/{id}', [InvoiceController::class, 'show']);

//Criando o registro do invoice
Route::post('/invoices', [InvoiceController::class, 'store']);

//Atualizando o invoice o invoices
Route::put('/invoices/{id}', [InvoiceController::class, 'update']);

//Apagando o invoice o invoices
Route::delete('/invoices/{id}', [InvoiceController::class, 'destroy']);

