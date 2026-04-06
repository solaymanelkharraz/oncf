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
    Schema::create('voyages', function (Blueprint $table) {
        $table->id();
        $table->string('code_voyage')->unique(); // Example: ABC123 [cite: 117]
        $table->time('heureDepart'); // Departure time [cite: 118]
        $table->string('villeDepart'); // Departure city [cite: 120]
        $table->time('heureDarrivee'); // Arrival time [cite: 121]
        $table->string('villeDarrivee'); // Arrival city [cite: 122]
        $table->decimal('prixVoyage', 8, 2); // Ticket price [cite: 125]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};
