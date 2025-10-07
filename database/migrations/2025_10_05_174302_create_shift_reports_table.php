<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('report_date');
            $table->enum('shift_type', ['day', 'night'])->default('day');
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->text('work_completed')->nullable();
            $table->text('issues')->nullable();
            $table->text('notes')->nullable();
            $table->json('weather_conditions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_reports');
    }
};
