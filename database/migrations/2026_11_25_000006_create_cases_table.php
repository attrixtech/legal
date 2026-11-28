<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number', 60)->unique(); // Internal tracking number e.g. TL-2026-0001
            $table->string('case_title', 200);
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('case_category_id')->nullable()->constrained('case_categories')->nullOnDelete();
            $table->foreignId('court_id')->nullable()->constrained('courts')->nullOnDelete();
            $table->string('court_name', 150)->nullable(); // fallback or specific court name
            $table->string('registration_number', 100)->nullable(); // Court suit / case reg number
            $table->string('cnr_number', 50)->nullable(); // CNR number if available
            $table->string('plaintiff', 200)->nullable(); // Petitioner / Complainant
            $table->string('defendant', 200)->nullable(); // Respondent / Accused
            $table->string('opposite_party_advocate', 150)->nullable();
            $table->string('judge_name', 150)->nullable();
            $table->date('filing_date')->nullable();
            $table->date('next_hearing_date')->nullable()->index();
            $table->string('status', 30)->default('active')->index(); // pre_filing, active, hearing, evidence, arguments, order_reserved, disposed, appealed, closed
            $table->string('stage', 100)->nullable();
            $table->string('priority', 20)->default('medium'); // low, medium, high, urgent
            $table->decimal('total_agreed_fee', 12, 2)->default(0.00);
            $table->string('act_sections', 255)->nullable(); // IPC 420, NI Act Sec 138, etc.
            $table->text('description')->nullable();
            $table->text('relief_sought')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
