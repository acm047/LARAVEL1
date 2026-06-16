<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operacion extends Model
{
    protected $fillable = [
        'tipo',
        'valor1',
        'valor2',
        'valor3',
        'resultado'
    ];
}