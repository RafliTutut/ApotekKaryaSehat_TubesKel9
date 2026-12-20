<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacy_infos', function (Blueprint $table) {
            $table->string('apj')->nullable(); // Apoteker Penanggung Jawab
        });
    }

    public function down(): void
    {
        Schema::table('pharmacy_infos', function (Blueprint $table) {
            $table->dropColumn('apj');
        });
    }
};
