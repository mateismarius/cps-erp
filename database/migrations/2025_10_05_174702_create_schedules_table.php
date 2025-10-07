<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('schedule_date');
            $table->enum('shift_type', ['day', 'night'])->default('day');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('role', ['worker', 'team_leader', 'supervisor'])->default('worker');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['worker_id', 'schedule_date', 'shift_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
