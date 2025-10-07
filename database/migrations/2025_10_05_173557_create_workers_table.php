<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subcontractor_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('worker_type', ['employee', 'self_employed', 'ltd'])->default('employee');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('trades')->nullable(); // ['data_cabling', 'electrician', 'plumber', etc]
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            // Ensure worker is either employee or subcontractor, not both
            $table->unique(['employee_id', 'subcontractor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
