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
        Schema::create('admission_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('academic_year'); // e.g. "2026/2027"
            $table->longText('description')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('status')->default('draft')->index(); // draft, open, closed, archived
            $table->timestamp('opens_at')->nullable()->index();
            $table->timestamp('closes_at')->nullable()->index();
            $table->string('registration_url')->nullable();
            $table->foreignId('brochure_document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('admission_institution', function (Blueprint $table) {
            $table->foreignId('admission_program_id')->constrained('admission_programs')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->primary(['admission_program_id', 'institution_id']);
        });

        Schema::create('admission_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_program_id')->constrained('admission_programs')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('admission_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_program_id')->constrained('admission_programs')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('admission_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_program_id')->constrained('admission_programs')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('amount', 15, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('admission_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_program_id')->constrained('admission_programs')->cascadeOnDelete();
            $table->text('question');
            $table->longText('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_faqs');
        Schema::dropIfExists('admission_fees');
        Schema::dropIfExists('admission_steps');
        Schema::dropIfExists('admission_requirements');
        Schema::dropIfExists('admission_institution');
        Schema::dropIfExists('admission_programs');
    }
};
