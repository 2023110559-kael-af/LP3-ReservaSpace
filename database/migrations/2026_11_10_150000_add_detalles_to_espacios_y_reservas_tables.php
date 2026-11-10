<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('espacios', function (Blueprint $table) {
            $table->text('descripcion')->nullable()->after('capacidad');
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->integer('horas')->default(1)->after('fecha_fin');
            $table->string('metodo_pago')->default('yape')->after('total');
            $table->text('comentarios')->nullable()->after('metodo_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropColumn(['horas', 'metodo_pago', 'comentarios']);
        });

        Schema::table('espacios', function (Blueprint $table) {
            $table->dropColumn(['descripcion']);
        });
    }
};

