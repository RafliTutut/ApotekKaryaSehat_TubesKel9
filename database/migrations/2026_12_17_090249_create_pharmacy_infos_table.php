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
        Schema::create('pharmacy_infos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('history')->nullable();
            $table->text('vision')->nullable();
            $table->string('address');
            $table->string('opening_hours');
            $table->string('phone')->nullable();
            $table->string('whatsapp_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_infos');
    }
};
