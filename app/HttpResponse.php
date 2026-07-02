<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\MessageBag;

//É uma classe resonsavel por armazenar as funções de saída do código
//É utilizado para padronizar a saída dos Json
trait HttpResponse
{
    //Função que formata a saída o array em casso de sucesso
    public function resonse(string $message, int|string $status, array|Model|JsonResource $data = []){

        //Retorna um Json com uma formatação padão para sucesso
        return response()->json([
            'message' => $message,
            'status' => $status,
            'data' => $data
        ], $status);
    }
    
    //Função que formata a saída do array em caso de sucesso
    public function error(string $message, int|string $status,array|MessageBag $errors = [], array $data = []){

        //Retorna um Json com uma formatação padão para fracaço
        return response()->json([
            'message' => $message,
            'status' => $status,
            'errors' => $errors,
            'data' => $data
        ], $status);
    }
}
