<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->string('household_no', 30)->unique();
            $table->string('family_name');
            $table->string('contact_number', 30);
            $table->string('risk_level', 10); // High | Moderate | Low
            $table->string('purok', 60);
            $table->string('street_address');
            $table->timestamps();

            $table->index(['purok', 'risk_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
