<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioOpcion extends Model
{
    protected $table = 'usuario_opcion';
    public $timestamps = true;

    protected $fillable = [
        'login',
        'opcion',
        'Pagina',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'login', 'login');
    }
}