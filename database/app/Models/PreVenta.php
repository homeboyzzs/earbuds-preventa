<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreVenta extends Model
{
    use HasFactory;

    
    protected $table = 'pre_ventas';

    // Campos que se pueden llenar
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
    ];
}
