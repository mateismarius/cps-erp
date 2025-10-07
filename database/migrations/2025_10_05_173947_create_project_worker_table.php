<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['worker', 'team_leader', 'supervisor', 'foreman'])->default('worker');
            $table->date('assigned_date');
            $table->date('removed_date')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'worker_id', 'assigned_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_workers');
    }
};
