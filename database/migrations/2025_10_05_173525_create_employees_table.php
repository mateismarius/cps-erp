<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('employee_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('national_insurance_number')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postcode')->nullable();
            $table->date('employment_start_date');
            $table->date('employment_end_date')->nullable();
            $table->string('job_title')->nullable();
            $table->string('department')->nullable();
            $table->decimal('salary_amount', 10, 2)->nullable();
            $table->enum('salary_period', ['hourly', 'daily', 'weekly', 'monthly', 'annual'])->default('monthly');
            $table->integer('holiday_allowance_days')->default(28);
            $table->json('emergency_contact')->nullable();
            $table->json('bank_details')->nullable();
            $table->enum('status', ['active', 'inactive', 'on_leave', 'terminated'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
