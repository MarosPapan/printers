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
        Schema::create('printers', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // HP, Xerox, atď.
            $table->string('model'); // napr. LaserJet Pro M404n
            $table->string('serial_number');
            $table->string('location')->nullable(); // kde v budove sa nachádza
            $table->timestamps();
            // plus ip_address bude přidáno v další migraci
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('printers');
    }
};
