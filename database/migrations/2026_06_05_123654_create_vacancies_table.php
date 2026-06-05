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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description');
            $table->string('salary');
            $table->string('location');
            $table->enum('type', ['full-time', 'part-time', 'contract', 'hybrid', 'remote'])->default('full-time');
            $table->softDeletes();
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreignUuid('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignUuid('category_id')->constrained('categories')->restrictOnDelete();

            // index 
            $table->index(['category_id', 'deleted_at']);
            $table->index(['company_id', 'deleted_at']);
            $table->index('type');
            $table->index(['deleted_at', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
