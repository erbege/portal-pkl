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
        Schema::create('placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('pkl_applications')->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('supervisor_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->foreignId('company_mentor_id')->nullable()->constrained('users')->nullOnDelete(); // Pembimbing industri
            $table->date('start_date');
            $table->date('end_date');
            $table->string('department')->nullable(); // Departemen penempatan
            $table->text('job_description')->nullable(); // Deskripsi pekerjaan
            $table->enum('status', ['active', 'completed', 'terminated', 'extended'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'company_id', 'start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placements');
    }
};
