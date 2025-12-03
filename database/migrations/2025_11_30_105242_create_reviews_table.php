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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('venue_id')->constrained()->cascadeOnDelete();
            
            $table->integer('rating'); // Bu GENEL ORTALAMA puan olacak (Örn: 4)
            
            // ÖNEMLİ: Alt puanları burada tutacağız
            // Örn: {"Temizlik": 5, "Lezzet": 3}
            $table->json('detailed_ratings')->nullable();
            
            $table->text('content')->nullable();
            $table->json('images')->nullable(); // Çoklu resim için JSON yaptık
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
