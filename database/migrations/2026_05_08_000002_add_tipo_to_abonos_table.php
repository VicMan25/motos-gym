<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abonos', function (Blueprint $table) {
            $table->string('tipo')->default('efectivo')->after('fecha');
            $table->foreignId('motocicleta_id')->nullable()->after('tipo')
                  ->constrained('motocicletas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('abonos', function (Blueprint $table) {
            $table->dropForeign(['motocicleta_id']);
            $table->dropColumn(['tipo', 'motocicleta_id']);
        });
    }
};
