<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Método que irá rodar, quando utilizar o comando no CMD
     */
    public function up(): void
    {
        //Local onde será criada a tabela
        Schema::create('invoices', function (Blueprint $table) {
            //Criando os campos da tabela no banco de dados
            $table->id();
            $table->unsignedBigInteger('user_id'); //Campo da chave estrangeira
            $table->foreign('user_id')->references('id')->on('users'); //Fazendo a referencia do campo à tabela
            $table->string('type');
            $table->boolean('paid');
            $table->decimal('value', 10, 2);
            $table->dateTime('payment_date')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
