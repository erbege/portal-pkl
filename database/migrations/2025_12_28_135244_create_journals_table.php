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
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->text('activities'); // Kegiatan hari ini
            $table->text('learning_outcomes')->nullable(); // Hasil pembelajaran
            $table->text('challenges')->nullable(); // Kendala/masalah
            $table->text('solutions')->nullable(); // Solusi
            $table->text('attachments')->nullable(); // JSON: Foto, video, dokumen
            $table->enum('status', ['draft', 'submitted', 'reviewed', 'revision_needed'])->default('draft');
            $table->text('supervisor_feedback')->nullable();
            $table->text('mentor_feedback')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'date']);
            $table->index(['placement_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
