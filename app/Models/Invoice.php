<?php

namespace App\Models;

use App\Filters\InvoiceFilter;
use App\Http\Resources\InvoiceResources;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory;

    //Determinda dados que podem ser preenchidos em massa
    protected $fillable = ['user_id', 'type', 'paid', 'payment_date', 'value'];

    //Adicionando o relacionamento na tabela de invoices
    public function user(){
        return $this->belongsTo(User::class);
    }

    //Função propria do invoice | Todos os registros do banco de dados terão esse método
    public function filter(Request $request){

        //Instancia o invoiceFilter
        $invoiceFilter = new InvoiceFilter();

        //Armazena os filtros tratatos | Chama o método filter e passa a request
        $queryFilter = $invoiceFilter->filter($request);

       //Verifica e o filtro está vazio
       if(empty($queryFilter)){
            //Recebe os invoices com os usuarios
            $dataInvoice = Invoice::with('user')->get();

            //Retorna um Json com formatação padão com todos os usuarios
            return InvoiceResources::collection($dataInvoice);
        }

        //Pega todos os invoices com os usuários
       $data = Invoice::with('user');

       //Verifica se existe o filtro de varios elementos
       if(!empty($queryFilter['whereIn'])){

        //Percorre o array de filtros 
        foreach($queryFilter['whereIn'] as $value){

            //Aplica os filtros de varios valores nos dados
            $data->whereIn($value[0], $value[1]);
        }
       }

       //Recebe os dados com os filtros simples | O Eloquent aceita ->where([['campo','operador','valor'], ['campo2','operador2','valor2']])
       $resource = $data->where($queryFilter['where'])->get();

       //Retorna um Json com formatação padão com os filtros selecionados
       return InvoiceResources::collection($resource);
    }
}
