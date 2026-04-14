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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nis')->nullable(); // Nomor Induk Siswa
            $table->string('nisn')->nullable(); // Nomor Induk Siswa Nasional
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->text('address')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();
            $table->text('skills')->nullable(); // JSON: Keahlian siswa
            $table->enum('pkl_status', ['not_applied', 'pending', 'accepted', 'in_progress', 'completed', 'failed'])->default('not_applied');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'nis']);
            $table->index('nisn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
