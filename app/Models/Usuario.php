<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'login';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'login',
        'clave',
        'tipo',
    ];

    protected $hidden = [
        'clave',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function opciones()
    {
        return $this->hasMany(UsuarioOpcion::class, 'login', 'login');
    }

    public function hasOption($opcion)
    {
        return $this->opciones()->where('opcion', $opcion)->exists();
    }
}