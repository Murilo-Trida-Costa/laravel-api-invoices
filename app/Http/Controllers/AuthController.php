<?php

namespace App\Http\Controllers;

use App\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// "token": "5|AujuNl2uclGuFuwylWp6dS1rDlf9x8rlmpR1VgiOcb6937df"

class AuthController extends Controller
{
    //Chamanda a trait com a formatação padão do Json
    use HttpResponse;

    //Função responsavel por verificar se o usuário está cadastrado no banco de dados
    public function login(Request $request){  
    
        //Verifica se o usuário exite no banco de dados
        //Método da classe auth que verifica se o usuário está cadastrado | Passagem do array nomeado com os memboros da request
        //Além de salvar o usuário na memória interna do servido
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            
            //Cria um novo token para o usuário, chama o usuário que está salvo na memória interna do servidor
            //Para criar o token se passa: 1°) XXXXXXXX(Alterar aqui), 2°) As ações que esse tokem permite realizar, e pega a propriedade do token
            $token = $request->user()->createToken('invoice', ['invoice-store', 'invoice-update'])->plainTextToken;

            //Retorna um Json com formatação padão para usuário autorizado
            return $this->resonse('Authorized', 200, ['token' => $token]);
        }

        //Retorna um Json com formatação padão para usuário não autorizado
        return $this->resonse('Não autorizado', 403);
    }

    //
    public function logout(){

    }
}
