<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relief_resources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('category');
            $table->string('unit', 30)->default('units');
            $table->unsignedInteger('total');
            $table->unsignedInteger('available');
            $table->date('date_added');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relief_resources');
    }
};
