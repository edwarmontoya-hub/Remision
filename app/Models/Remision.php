<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remision extends Model
{
    protected $table = 'tbl_remision';
    protected $primaryKey = 'Id';

    protected $fillable = [
        'Tipo_id',
        'Identificacion',
        'Fecha_visita',
        'Fecha_digitacion',
        'Edad',
        'Programa',
        'Nombre',
        'Apellido',
        'Telefono',
        'Celular',
        'Direccion',
        'Barrio',
        'Aseguradora',
        'Sexo',
        'Fecha_nacimiento',
        'Tipo_afiliacion',
        'Regimen',
        'Nivel',
        'Tipo_usuario',
        'Nombre_cotizante',
        'Identificacion_cotizante',
        'Tipo_id_cotizante',
        'Observaciones',
        'Usuario_digita',
    ];

    protected $casts = [
        'Fecha_visita' => 'date',
        'Fecha_digitacion' => 'date',
        'Fecha_nacimiento' => 'date',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(TblUsuario::class, 'Identificacion', 'Identificacion');
    }
}