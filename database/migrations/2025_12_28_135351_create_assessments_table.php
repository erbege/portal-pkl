<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('assessor_id')->constrained('users')->onDelete('cascade');
            $table->enum('assessor_type', ['supervisor', 'mentor', 'school']); // Penilai
            $table->enum('assessment_type', ['weekly', 'monthly', 'midterm', 'final'])->default('final');
            $table->date('assessment_date');

            // Attitude assessment (0-100)
            $table->integer('discipline_score')->nullable();
            $table->integer('responsibility_score')->nullable();
            $table->integer('cooperation_score')->nullable();
            $table->integer('initiative_score')->nullable();
            $table->integer('attendance_score')->nullable();

            // Skill assessment (0-100)
            $table->integer('technical_skill_score')->nullable();
            $table->integer('communication_score')->nullable();
            $table->integer('problem_solving_score')->nullable();
            $table->integer('work_quality_score')->nullable();
            $table->integer('work_speed_score')->nullable();

            // Knowledge assessment (0-100)
            $table->integer('knowledge_score')->nullable();
            $table->integer('application_score')->nullable();

            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('grade')->nullable(); // A, B, C, D, E
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('recommendations')->nullable();
            $table->text('comments')->nullable();

            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['placement_id', 'assessment_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
