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
        Schema::create('pkl_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('supervisor_id')->nullable()->constrained('teachers')->nullOnDelete(); // Guru pembimbing
            $table->date('applied_date');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('motivation_letter')->nullable(); // Surat motivasi
            $table->string('cv_file')->nullable();
            $table->text('documents')->nullable(); // JSON: Dokumen pendukung
            $table->enum('status', [
                'draft',
                'submitted',
                'school_review',
                'school_approved',
                'school_rejected',
                'company_review',
                'accepted',
                'rejected',
                'cancelled'
            ])->default('draft');
            $table->text('school_notes')->nullable();
            $table->text('company_notes')->nullable();
            $table->foreignId('reviewed_by_school')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by_company')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('school_reviewed_at')->nullable();
            $table->timestamp('company_reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_id', 'status']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pkl_applications');
    }
};
