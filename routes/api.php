<?php

//ARQUIVOS DAS ROTAS A API
//Arquivo com as rotas da minha API
//php artisan install:api | Comando que cria o arquivo da API

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TesteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//ENDPOINTS
//Um endpoint de API é a URL específica ou o endereço digital onde um serviço ou recurso
//de software pode ser acessado por outra aplicação. Ou seja, as Rotas

//Pegando todos os usuário
Route::get('/users', [UserController::class, 'index']);

//Pegando apenas um usuário
Route::get('/users/{id}', [UserController::class, 'show']);

//Adicioando o middleware nas toras que só podem ser acessadas pelo usuário logado
Route::middleware('auth:sanctum')->group(function (){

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

});

//Criando o registro do invoice | Aplicamdo o filtro do sanctum para validar o token
//Route::post('/invoices', [InvoiceController::class, 'store'])->middleware('auth:sanctum');


//Criando o login e retornando um json com o token
Route::post('/login', [AuthController::class, 'login']);

//Rota de teste para ver se o usuário está logado ou não, apartir do token fornecido pelo login
//Essa rota só permite o acesso ao usuário com um token valido
Route::get('/test', [TesteController::class, 'index'])->middleware('auth:sanctum'); 


//Rota para deletar o token
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

//EXEMPLO DE LÓGICA PARA O Route::apiResource
// use App\Http\Controllers\InvoiceController;
// use Illuminate\Support\Facades\Route;

// // 1. Rotas PROTEGIDAS pelo Sanctum (Apenas store e update)
// Route::apiResource('invoices', InvoiceController::class)
//     ->only(['store', 'update'])
//     ->middleware('auth:sanctum');

// // 2. Rotas PÚBLICAS (Todo o resto: index, show, destroy)
// Route::apiResource('invoices', InvoiceController::class)
//     ->except(['store', 'update']);

