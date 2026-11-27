<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hearings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->onDelete('cascade');
            $table->date('hearing_date')->index();
            $table->time('hearing_time')->nullable();
            $table->string('court_room', 80)->nullable();
            $table->string('judge_name', 150)->nullable();
            $table->string('purpose', 200)->nullable(); // First Appearance, Framing Issues, Cross-Exam, Final Arguments, Order/Judgment
            $table->text('summary_of_proceedings')->nullable();
            $table->text('order_details')->nullable();
            $table->date('next_hearing_date')->nullable();
            $table->string('next_hearing_purpose', 200)->nullable();
            $table->string('attended_by', 150)->nullable(); // Advocate / associate who appeared
            $table->string('status', 30)->default('scheduled'); // scheduled, adjourned, passed_over, concluded, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hearings');
    }
};
