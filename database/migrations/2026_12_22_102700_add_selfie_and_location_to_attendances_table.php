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
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('photo_in')->nullable();       // Path foto selfie absen masuk
            $table->string('photo_out')->nullable();      // Path foto selfie absen pulang
            $table->string('latitude_in')->nullable();    // Koordinat latitude masuk
            $table->string('longitude_in')->nullable();   // Koordinat longitude masuk
            $table->string('latitude_out')->nullable();   // Koordinat latitude pulang
            $table->string('longitude_out')->nullable();  // Koordinat longitude pulang
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'photo_in', 'photo_out',
                'latitude_in', 'longitude_in',
                'latitude_out', 'longitude_out',
            ]);
        });
    }
};