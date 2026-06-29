<?php

namespace Database\Factories;

use App\Models\invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Classe que cria os dados falsos para o model Invoices
 */
class InvoiceFactory extends Factory
{
    /**
     * Função que cria os dados falso para o invoices
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //Criando um valor booleano falso
        $paid = $this->faker->boolean();

        //Retorna os dados falsos
        return [
            'user_id' => User::all()->random()->id, //Pega um id aleatorio dos usuários do DB
            'type' => $this->faker->randomElement(['B', 'C', 'P']), //Sorteia um elemento aleatorio do array
            'paid' => $paid, //Adiciona se o valor foi pago(true) ou não (false)
            'value' => $this->faker->numberBetween(1000, 10000), //Cria números falsos entre os intervalos 
            //Verifica se o paid é true, se for cria uma data falsa
            'payment_date' => $paid ? $this->faker->randomElement([$this->faker->dateTimeThisMonth()]) : null
        ];
    }
}
