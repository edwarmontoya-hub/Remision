<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('barrios')) {
            Schema::create('barrios', function (Blueprint $table) {
                $table->string('Codigo', 2)->primary();
                $table->string('descripcion', 30);
            });
        }

        if (!Schema::hasTable('eps')) {
            Schema::create('eps', function (Blueprint $table) {
                $table->string('codigo_eps', 6)->primary();
                $table->string('nombre_eps', 50);
                $table->string('Estado', 20)->default('Activo');
            });
        }

        if (!Schema::hasTable('remision_pyp')) {
            Schema::create('remision_pyp', function (Blueprint $table) {
                $table->string('Codigo', 2)->primary();
                $table->string('descripcion', 100);
            });
        }

        if (!Schema::hasTable('remision_secretaria')) {
            Schema::create('remision_secretaria', function (Blueprint $table) {
                $table->string('Codigo', 2)->primary();
                $table->string('descripcion', 100);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('remision_secretaria');
        Schema::dropIfExists('remision_pyp');
        Schema::dropIfExists('eps');
        Schema::dropIfExists('barrios');
    }
};