<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('initials', 3);
            $table->string('color', 7);
            $table->string('assigned_area');
            $table->string('equipment');
            $table->string('vhf_channel', 20);
            $table->string('phone', 30);
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responders');
    }
};