<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->string('reporter_name')->nullable()->after('location');
            $table->string('status', 10)->default('Pending')->after('reporter_name');
            $table->string('image_path')->nullable()->after('status');
            $table->timestamp('resolved_at')->nullable()->after('reported_at');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn(['reporter_name', 'status', 'image_path', 'resolved_at']);
        });
    }
};