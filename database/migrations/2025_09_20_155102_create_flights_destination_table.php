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
        Schema::create('flights_destination', function (Blueprint $table) {
            $table->id();
            $table->string('destination',225);

            // One To One Relationship
            // بتع جدول اخر idنعمل مفتاح اجنبي وربطة مع
            $table->foreignId('flight_id')->references('id')->on('flights')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights_destination');
    }
};
