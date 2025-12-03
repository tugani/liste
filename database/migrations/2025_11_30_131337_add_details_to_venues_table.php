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
        Schema::table('venues', function (Blueprint $table) {
            // Lokasyon (Harita için)
            $table->decimal('latitude', 10, 8)->nullable()->after('address');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');

            // İletişim & Detay
            $table->string('website')->nullable()->after('phone');
            $table->string('email')->nullable()->after('website');
            $table->integer('price_level')->nullable(); // 1: Ucuz, 4: Çok Pahalı

            // JSON Alanlar
            $table->json('amenities')->nullable(); // ["Wifi", "Otopark", "Teras"]
            $table->json('working_hours')->nullable(); // { "pazartesi": ["09:00", "22:00"] ... }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venues', function (Blueprint $table) {
            //
        });
    }
};
