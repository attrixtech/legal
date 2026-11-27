<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_code', 50)->unique();
            $table->string('name');
            $table->string('client_type', 30)->default('individual'); // individual, corporate, organization, government
            $table->string('email')->nullable();
            $table->string('phone', 30);
            $table->string('alternate_phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('company_name', 150)->nullable();
            $table->string('tax_id', 50)->nullable(); // GST / PAN / Tax number
            $table->string('emergency_contact', 150)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('active'); // active, inactive
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
