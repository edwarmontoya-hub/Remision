<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_remision')) {
            Schema::create('tbl_remision', function (Blueprint $table) {
                $table->id('Id');
                $table->string('Tipo_id', 2)->nullable();
                $table->string('Identificacion', 15)->nullable();
                $table->date('Fecha_visita')->nullable();
                $table->date('Fecha_digitacion')->nullable();
                $table->integer('Edad')->nullable();
                $table->string('Programa', 50)->nullable();
                $table->string('Nombre', 100)->nullable();
                $table->string('Apellido', 100)->nullable();
                $table->string('Telefono', 20)->nullable();
                $table->string('Celular', 20)->nullable();
                $table->string('Direccion', 100)->nullable();
                $table->string('Barrio', 50)->nullable();
                $table->string('Aseguradora', 100)->nullable();
                $table->string('Sexo', 10)->nullable();
                $table->date('Fecha_nacimiento')->nullable();
                $table->string('Tipo_afiliacion', 50)->nullable();
                $table->string('Regimen', 50)->nullable();
                $table->string('Nivel', 10)->nullable();
                $table->string('Tipo_usuario', 50)->nullable();
                $table->string('Nombre_cotizante', 100)->nullable();
                $table->string('Identificacion_cotizante', 20)->nullable();
                $table->string('Tipo_id_cotizante', 5)->nullable();
                $table->text('Observaciones')->nullable();
                $table->string('Usuario_digita', 50)->nullable();
                $table->timestamps();

                $table->foreign('Identificacion')->references('Identificacion')->on('tbl_usuario')->onDelete('cascade');
                $table->index('Identificacion');
                $table->index('Programa');
                $table->index('Fecha_digitacion');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_remision');
    }
};