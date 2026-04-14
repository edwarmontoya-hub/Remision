<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('usuarios')) {
            Schema::create('usuarios', function (Blueprint $table) {
                $table->string('login', 50)->primary();
                $table->string('clave', 255);
                $table->string('tipo', 60)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('usuario_opcion')) {
            Schema::create('usuario_opcion', function (Blueprint $table) {
                $table->id();
                $table->string('login', 50);
                $table->string('opcion', 100);
                $table->string('Pagina', 100);
                $table->timestamps();

                $table->foreign('login')->references('login')->on('usuarios')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_opcion');
        Schema::dropIfExists('usuarios');
    }
};