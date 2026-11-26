<?php

namespace App\Models;

use Database\Factories\GuiaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    /** @use HasFactory<GuiaFactory> */
    use HasFactory;

    protected $table = 'guias';

    protected $fillable = [
        'nombre',
        'telefono',
    ];
}
