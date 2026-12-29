<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['job_seeker', 'employer', 'admin'])->default('job_seeker')->after('password');
        $table->string('phone')->nullable()->after('role');
        $table->boolean('is_active')->default(true)->after('phone');
    });
}

    /**
     * Reverse the migrations.
     */
     public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'phone', 'is_active']);
    });
}
};
