<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eps extends Model
{
    protected $table = 'eps';
    protected $primaryKey = 'codigo_eps';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'codigo_eps',
        'nombre_eps',
        'Estado',
    ];
}