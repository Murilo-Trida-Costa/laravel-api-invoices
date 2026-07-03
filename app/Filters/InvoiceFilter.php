<?php

namespace App\Filters;

use DeepCopy\Exception\PropertyException;
use Illuminate\Http\Request;

//Classe responsavel por armazenar a lógica do filtro da requisição
class InvoiceFilter{

    //Propriedade com os campos e as operação se filtragem que podem acontecer
    protected array $allowedOperatorsFields = [
        'value' => ['gt', 'eq', 'lt', 'gte', 'lte', 'ne'],
        'type' => ['eq', 'ne', 'in'],
        'paid' => ['eq', 'ne'],
        'payment_date' => ['gt', 'eq', 'lt', 'gte', 'lte', 'ne'],
    ];

    //Propriedade com os a tradução das siglas para sinais logicos
    protected array $translateOperatorFileds = [
        'gt' => '>',
        'gte' => '>=',
        'lt' => '<',
        'lte' => '<=',
        'eq' => '=',
        'ne' => '!=',
        'in' => 'in',
    ];


    //Função que irá realizar o filtro 
    public function filter(Request $request){
        //Arrays de retorno da função com as querys
        $where = []; //Para cosulta unica
        $whereIn = []; //Para consulta com mais de um campo

        //Verifica se o allowedOperatorsFields está vazio
        if(empty($this->allowedOperatorsFields)){
            //Para a execução e envia o erro
            throw new PropertyException("A propriedade allowedOperatorsFields está vazia");
        }

        //Percorre o array com os campos e tiopos de consulta permitida | 'value' => ['gt', 'eq', 'lt', 'gte', 'lte', 'ne'],
        //$param = 'value e $operators =  ['gt', 'eq', 'lt', 'gte', 'lte', 'ne']
        foreach($this->allowedOperatorsFields as $param => $operators){

            //Pega o array do operador da url | Exemplo: $param = 'value'
            //$request->query($param) = value
            //$queryOperator = ["gt" => "5000"]
            $queryOperator = $request->query($param);

            //Verifica se exise algum operador passadado na URL
            if($queryOperator){

                //Percorre os operador extradaido da url | $operator = 'gt' e $value = '5000'
                foreach($queryOperator as $operator => $value){

                    //Verifica se o operador passado exite na array permitido
                    if(!in_array($operator, $operators)){
                        //Lança um exeção caso o operador não existe para aquele parametro
                        throw new PropertyException("O {$param} não tem {$operator} operador");
                    }

                    //Verifica se o parametro pasado é um array
                    if(str_contains($value, '[')){
                        
                        //Adiciona em uma nova posição: O parametro, o filtro e o valor
                        $whereIn[] = [
                            $param, //Paratero
                            explode(',', str_replace(['[',']'], ['',''], $value)), //Filtro de seleção
                            $value //Valor bruto
                        ];
                    }else{

                        //Adiciona em uma nova posição: 1°) Nome da coluna, 2°) Operador e 3°) Valor
                        $where[] = [
                            $param, //Nome da coluna
                            $this->translateOperatorFileds[$operator], //Operador, realiza a tradução do campo para o valor | gt => >
                            $value //Valor da consulat
                        ];
                    }
                }
            }
        }

        //Caso ambos os filtros sejam vazios a função retorna um array vazio
        if(empty($where) && empty($whereIn)){

            //Retrona um array vazio
            return [];
        }

        //Retorna uma array nomeado com os o filtro simples e o filtro com varios campos
        return [
            'where' => $where,
            'whereIn' => $whereIn
        ];  
    }
}