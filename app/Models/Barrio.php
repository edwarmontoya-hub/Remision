<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barrio extends Model
{
    protected $table = 'barrios';
    protected $primaryKey = 'Codigo';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Codigo',
        'descripcion',
    ];
}