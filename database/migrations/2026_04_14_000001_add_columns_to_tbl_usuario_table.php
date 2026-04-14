<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_usuario', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_usuario', 'Segundo_nombre')) {
                $table->string('Segundo_nombre', 50)->nullable()->after('Primer_nombre');
            }
            if (!Schema::hasColumn('tbl_usuario', 'Primer_apellido')) {
                $table->string('Primer_apellido', 50)->nullable()->after('Segundo_nombre');
            }
            if (!Schema::hasColumn('tbl_usuario', 'Segundo_apellido')) {
                $table->string('Segundo_apellido', 50)->nullable()->after('Primer_apellido');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_usuario', function (Blueprint $table) {
            $table->dropColumn(['Segundo_nombre', 'Primer_apellido', 'Segundo_apellido']);
        });
    }
};