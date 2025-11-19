<?php

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Models\User;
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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('status', JobApplication::STATUS)->default('pending');
            $table->float('ai_generated_score', 2)->default(0);
            $table->text('ai_generated_feedback')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Relationships
            $table->foreignIdFor(User::class)->constrained()->onDelete('restrict');
            $table->foreignIdFor(Resume::class)->constrained()->onDelete('restrict');
            $table->foreignIdFor(model: JobVacancy::class)->constrained()->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
