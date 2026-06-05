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
        Schema::create('resumes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('filename');
            $table->string('file_url');
            $table->string('contact_details');
            $table->text('education');
            $table->text('summary');
            $table->text('experience');
            $table->text('skills');
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraint
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::dropIfExists('resumes');
    }
};
