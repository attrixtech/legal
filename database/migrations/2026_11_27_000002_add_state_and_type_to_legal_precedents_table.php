<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legal_precedents', function (Blueprint $table) {
            $table->string('state', 100)->nullable()->index()->after('court_name');
            $table->string('case_type', 100)->nullable()->index()->after('case_number');
            $table->string('court_code', 30)->nullable()->after('source');
        });
    }

    public function down(): void
    {
        Schema::table('legal_precedents', function (Blueprint $table) {
            $table->dropColumn(['state', 'case_type', 'court_code']);
        });
    }
};
