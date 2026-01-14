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
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Panadol Forte
            $table->string('purpose');          // Para el dolor de cabeza
            $table->string('frequency');        // Cada 8h o Mañana/Tarde/Noche
            $table->string('duration');         // 2 días
            $table->string('unit');             // tabletas, mg, ml, sobres
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medications');
    }
};
