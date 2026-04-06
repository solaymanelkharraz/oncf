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
        Schema::create('billets', function (Blueprint $table) {
            $table->id(); // [cite: 135]
            $table->foreignId('id_voyage')->constrained('voyages')->cascadeOnDelete(); // [cite: 137]
            $table->foreignId('id_commande')->constrained('commandes')->cascadeOnDelete(); // [cite: 138]
            $table->unsignedInteger('qte'); // [cite: 139]
            $table->timestamps(); // [cite: 140]

            // Important: prevents adding the same voyage twice to one order [cite: 141-142]
            $table->unique(['id_commande', 'id_voyage']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billets');
    }
};
