<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

//Classe responsavel por salvar os dados falsos no banco de dados
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Função que joga as informações falsas no banco de dados
     */
    public function run(): void
    {
        //Criando os dados falso utilizando as factorys
        User::factory(15)->create();
        Invoice::factory(40)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
