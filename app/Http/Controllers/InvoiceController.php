<?php

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResources;
use App\HttpResponse;
use App\Models\Invoice;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class InvoiceController extends Controller
{
    //Chamando a trait
    use HttpResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // //Retornando todos os invoices e passando pelo filtro do resuerces
        // return InvoiceResources::collection(Invoice::all());

        //($request->query('value'));

        //Instancia o model invoice
        $invoice = new Invoice();

        //Chamada a função de filtro do invoice e passa a requisição da url
        $dados = $invoice->filter($request);

        //Retorna os dados filtrados | Com filtro ou sem filtro(Todos os registros)
        return $dados;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Verifica se o usuário tem a permição de realizar essa ação
        //O user é salvo na memória do servidor apartir do middlware auth:sanctun que adiciona o user na request global
        //Além de também adicionar as ações daquele token
        if(!request()->user()->tokenCan('invoice-store')){
            return $this->error('Não autorizado', 403);
        }

        //Realizando uma validação dos dados recebidos da requisição
        //O Validator, funciona de modo semelhante ao ->validade(), mas permite configurar a saida em caso de erro
        $validator = Validator::make($request->all(), [
            'user_id'      => 'required',
            'type'         => 'required|max:1',
            'paid'         => 'required|numeric|between:0,1',
            'payment_date' => 'nullable',
            'value' => 'required|numeric|between:1,9999.99'
        ]);

        //Exibe a menssagem em caso de erro na validação
        if($validator->fails()){
            return $this->error("Dados invalidos", 422, $validator->errors());
        }

        //Salva os dados no banco de dados | ->validatec() retorna os métodos já validados
        $create = Invoice::create($validator->validated());

        //Se caso o invoice não for criado
        if(!$create){
            return $this->error("Não foi possivel criar o invoice", 400,);
        }

        //Retorna a menssagem com a formatação padrão para sucesso
        return $this->resonse("Invoice criado!", 200, new InvoiceResources($create->load('user')));
    }   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Retornando um invoice e passando pelo filtro do resuerces
        return new InvoiceResources(Invoice::find($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Validando os dados da requisição
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'type' => 'required|max:1',
            'paid' => 'required|numeric|between:0,1',
            'value' => 'required|numeric',
            'payment_date' => 'nullable|date_format:Y-m-d H:i:s'
        ]);

        //Lança um erro caso a validação esteja errada
        if($validator->fails()){
            return $this->error('Falha na validação', 422, $validator->errors());
        }

        //Pegando todos os valores da validaçaõ
        $validated = $validator->validated();

        //Pegando o registro antigo no banco de dados
        $invoice = Invoice::find($id);

        //Atualizando os dados
        $updated =  $invoice->update([
            'user_id' => $validated['user_id'],
            'type' => $validated['type'],
            'paid' => $validated['paid'],
            'value' => $validated['value'],
            'payment_date' => $validated['paid'] ? $validated['payment_date'] : null
        ]);

        //Se o update não foi atualizado
        if(!$updated){
            return $this->resonse("Não foi possivel realizar a atualização do Invoice", 400);
        }

        //Retorna o registro atualizado com a formatação padão de sucesso
        return $this->resonse("Invoice atualizado", 200, new InvoiceResources($invoice->load('user')));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Recupera o registro do banco de dados
        $invoice = Invoice::find($id);

        //Deleta o invoice
        $deleted = $invoice->delete();

        //Se o registro não foi apadado 
        if(!$deleted){

            //Retorna um Json com formatação padão para erro
            return $this->error("Não foi possivel deletar o invoice", 400);
        }

        //Retorna um Json com formatação padão para sucesso
        return $this->resonse('Invoice apagado com sucesso', 200);
    }
}
