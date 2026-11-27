<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('advocate')->after('password'); // admin, advocate, paralegal, staff
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('designation', 100)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('designation');
            $table->string('status', 20)->default('active')->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'designation', 'avatar', 'status']);
        });
    }
};
