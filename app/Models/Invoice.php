<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
