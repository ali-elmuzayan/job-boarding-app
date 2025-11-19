<?php

use App\Models\Company;
use App\Models\JobCategory;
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
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('description');
            $table->string('location');
            $table->string('salary');
            $table->string('type');
            $table->timestamps();
            $table->softDeletes();

            // Relationships
            $table->foreignIdFor(Company::class)->constrained()->onDelete('restrict');
            $table->foreignIdFor(JobCategory::class)->constrained()->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
