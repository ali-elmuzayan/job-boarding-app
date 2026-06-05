<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('status', ['pending', 'rejected', 'accepted'])->default('pending');
            $table->float('ai_score', 8, 2)->default(0.00);
            $table->text('ai_feedback')->nullable();
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraint
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('vacancy_id')->constrained('vacancies')->restrictOnDelete();
            $table->foreignUuid('resume_id')->constrained('resumes')->restrictOnDelete();

            // Unique constraint
            $table->unique(['user_id', 'vacancy_id']);

            // Indexes
            $table->index('status');
            $table->index(['vacancy_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
