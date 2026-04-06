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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id(); // [cite: 130]
            // Links the command to the user (client) [cite: 131]
            $table->foreignId('id_client')->constrained('users')->cascadeOnDelete();
            $table->date('date_comm'); // [cite: 132]
            $table->timestamps(); // [cite: 133]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
