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
        Schema::create('toners', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // napr. CF259A
            $table->boolean('is_color')->default(false); // multicolor
            $table->integer('stock_count')->default(0); // aktuálny počet na sklade
            $table->integer('min_stock_level')->default(2); // upozornenie pri nízkom stave
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('toners');
    }
};
