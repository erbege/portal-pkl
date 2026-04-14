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
        Schema::create('dispensation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete(); // Teacher/Admin yang mengajukan
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason'); // Alasan singkat (kegiatan sekolah, ujian, dll)
            $table->text('description')->nullable(); // Penjelasan detail
            $table->string('attachment')->nullable(); // Surat dispensasi
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'company_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });

        // Pivot table for students in dispensation
        Schema::create('dispensation_request_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispensation_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['dispensation_request_id', 'student_id'], 'disp_req_student_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispensation_request_student');
        Schema::dropIfExists('dispensation_requests');
    }
};
