<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/*
serve como uma camada de transformação e formatação entre os dados do seu banco de dados (Models)
e as respostas JSON expostas pela sua API.

Ele permite que você decida exatamente quais informações,
relacionamentos e metadados serão retornados ao cliente, ocultando dados sensíveis e mantendo a
estrutura consistente
*/

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<strin  g, mixed>
     */
    public function toArray(Request $request): array
    {
        //Retornando array com os campos selecionados do banco de dados
        return[
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'fullName' => $this->firstName . ' ' . $this->lastName,
            'email' => $this->email
        ];
    }
}
