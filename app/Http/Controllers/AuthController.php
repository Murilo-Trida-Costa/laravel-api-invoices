<?php

namespace App\Http\Controllers;

use App\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
    OBSERVAÇÃO: PARA MURILO DO FUTURO NÃO ESQUECER
    LOGIN
    O usuário manda um Json com o E-mail e Senha e o attempt valida o usuário passado. Se o
    usuário estiver cadastrado o Auth guarda o usuário cadastrado. O método $request->user(), busca se
    se tem algum usuário autenticado no Auth ou no auth:sanctun.

    LOGOUT
    O usuário aparece na request por que quando se passa um token para a request,
    o meddleware auth:sanctum verifica e o token e adiciona o usuário do token na request.


*/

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
            //Para criar o token se passa: 1°) XXXXXXXX(Alterar aqui), 2°) As ações que esse tokem permite realizar | pega a propriedade do token
            $token = $request->user()->createToken('invoice', ['invoice-store', 'invoice-update'])->plainTextToken;

            //Retorna um Json com formatação padão para usuário autorizado
            return $this->resonse('Authorized', 200, ['token' => $token]);
        }

        //Retorna um Json com formatação padão para usuário não autorizado
        return $this->resonse('Não autorizado', 403);
    }

    //Função que realizar o logout
    public function logout(Request $request){

        //Recebe a requisição e deleta o token
        $request->user()->currentAccessToken()->delete();

        //Retorna um Json com formatação padão que para sucesso
        return  $this->resonse('Token revogado', 200);
    }
}
