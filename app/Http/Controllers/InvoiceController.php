<?php

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResources;
use App\HttpResponse;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    //Chamando a trait
    use HttpResponse;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Retornando todos os invoices e passando pelo filtro do resuerces
        return InvoiceResources::collection(Invoice::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
        return new InvoiceResources(Invoice::with('user')->get());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
