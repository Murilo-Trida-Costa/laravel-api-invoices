<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResources extends JsonResource
{
    //Definindo tipos privados para as letras salvas no banco de dados
    private array $types = ['C' => 'Cartão', 'B' => 'Boleto', 'P' => 'Pix' ];

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //Pegando se o pagamento já foi pago ou não
        $paid = $this->paid;

        //Retornando o array com os campos que irá ser devolvidos na API
        return[
            'user' =>[
                'firstName' => $this->user->firstName,
                'lastName' => $this->user->lastName,
                'fullName' => $this->user->firstName . ' ' . $this->user->lastName,
                'email' => $this->user->email
            ],
            'type' => $this->types[$this->type],
            'value' => "R$ " .  number_format($this->value, 2, ',', '.'),
            'paid' => $paid ? 'Pago' : "Não Pago",
            'paymentDate' => $paid ? Carbon::parse($this->payment_date)->format('d/m/Y H:i:s') : null,
            'paymentSince' => $paid ? Carbon::parse($this->payment_date)->diffForHumans() : null
        ];
    }
}
