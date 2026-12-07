<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazard_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('purok');
            $table->string('risk_level', 10); // High | Moderate | Low
            $table->text('hazard_details');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hazard_zones');
    }
};
