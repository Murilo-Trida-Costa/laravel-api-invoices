<?php

namespace App\Http\Controllers;

use App\HttpResponse;
use Illuminate\Http\Request;

class TesteController extends Controller
{
    //Chamanda a trait com a formatação padão do Json
    use HttpResponse;

    //Função que verifica se o usuário está logado
    //Para acessar essa função, o rota passa pelo middleware padão de validação do token 
    public function index(){

        //Retorna um Json com formatação padão para sucesso e usuário autorizado
        return $this->resonse('Autoridado', 200);
    }

    //
    public function store(){

    }
}
