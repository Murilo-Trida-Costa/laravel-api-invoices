<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory;

    //Adicionando o relacionamento na tabela de invoices
    public function user(){
        return $this->belongsTo(User::class);
    }
}
