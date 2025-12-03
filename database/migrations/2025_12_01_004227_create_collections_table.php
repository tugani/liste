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
        // 1. Koleksiyonun kendisi (Başlık, Kapak Resmi)
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Örn: İstanbul'un En İyi Burgercileri
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // Kapak resmi
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Hangi mekan hangi koleksiyonda? (Pivot Tablo)
        Schema::create('collection_venue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('venue_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
