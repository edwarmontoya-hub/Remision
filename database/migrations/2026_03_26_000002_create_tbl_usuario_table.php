<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_usuario')) {
            Schema::create('tbl_usuario', function (Blueprint $table) {
                $table->id('Id');
                $table->string('Identificacion', 15)->unique();
                $table->string('Tipo_id', 2);
                $table->string('Primer_nombre', 50);
                $table->string('Segundo_nombre', 50)->nullable();
                $table->string('Primer_apellido', 50);
                $table->string('Segundo_apellido', 50)->nullable();
                $table->string('Sexo', 10)->nullable();
                $table->date('Fecha_nacimiento')->nullable();
                $table->string('Direccion', 50)->nullable();
                $table->string('Telefono', 15)->nullable();
                $table->string('Celular', 15)->nullable();
                $table->string('Barrio', 2)->nullable();
                $table->string('Aseguradora', 100)->nullable();
                $table->string('Identificacion_cotizante', 15)->nullable();
                $table->timestamps();

                $table->foreign('Barrio')->references('Codigo')->on('barrios')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_usuario');
    }
};