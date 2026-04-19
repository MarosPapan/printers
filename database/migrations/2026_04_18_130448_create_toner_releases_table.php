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
        Schema::create('toner_releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('toner_id')->constrained();
            $table->foreignId('printer_id')->constrained(); // do ktorej tlačiarne išiel
            $table->integer('quantity')->default(1);
            $table->timestamp('released_at');
            $table->timestamps();
            // plus user_name bude přidáno v další migraci
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('toner_releases');
    }
};
