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
        Schema::create('planes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airline_id')->constrained()->cascadeOnDelete();
            $table->enum('model',['Airbus A320',
                'Airbus A321',
                'Airbus A330',
                'Airbus A350',
                'Boeing 737',
                'Boeing 747',
                'Boeing 757',
                'Boeing 767',
                'Boeing 777',
                'Boeing 787',
                'Embraer E190',
                'Embraer E195',
                'Bombardier CRJ900']);
            $table->integer('capacity');
            $table->string('regstration_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planes');
    }
};
