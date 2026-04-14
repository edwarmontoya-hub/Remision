<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TblUsuario extends Model
{
    protected $table = 'tbl_usuario';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Identificacion',
        'Tipo_id',
        'Primer_nombre',
        'Segundo_nombre',
        'Primer_apellido',
        'Segundo_apellido',
        'Sexo',
        'Fecha_nacimiento',
        'Direccion',
        'Telefono',
        'Celular',
        'Barrio',
        'Aseguradora',
        'Identificacion_cotizante',
    ];

    protected $casts = [
        'Fecha_nacimiento' => 'date',
    ];

    public function barrio(): BelongsTo
    {
        return $this->belongsTo(Barrio::class, 'Barrio', 'Codigo');
    }

    public function remisiones()
    {
        return $this->hasMany(Remision::class, 'Identificacion', 'Identificacion');
    }
}