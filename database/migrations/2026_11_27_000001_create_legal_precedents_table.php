<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_precedents', function (Blueprint $table) {
            $table->id();
            $table->string('source', 40)->default('supreme_court'); // supreme_court, high_court
            $table->string('court_name', 150)->default('Supreme Court of India');
            $table->string('case_title', 255);
            $table->string('citation', 150)->nullable();
            $table->string('case_number', 150)->nullable();
            $table->string('cnr_number', 60)->nullable();
            $table->date('decision_date')->nullable()->index();
            $table->integer('year')->index();
            $table->string('judges', 255)->nullable();
            $table->string('disposal_nature', 80)->nullable();
            $table->string('bench_strength', 50)->nullable();
            $table->text('issue_summary')->nullable();
            $table->string('s3_path', 120)->unique();
            $table->string('pdf_url', 500)->nullable();
            $table->boolean('is_bookmarked')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_precedents');
    }
};
