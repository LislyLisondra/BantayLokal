<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('resident')->after('email');
            $table->foreignId('resident_id')->nullable()->after('role')->constrained('residents')->nullOnDelete();
        });

        Schema::table('incidents', function (Blueprint $table) {
            $table->string('contact_phone', 30)->nullable()->after('reporter_name');
            $table->foreignId('user_id')->nullable()->after('image_path')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('contact_phone');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resident_id');
            $table->dropColumn('role');
        });
    }
};