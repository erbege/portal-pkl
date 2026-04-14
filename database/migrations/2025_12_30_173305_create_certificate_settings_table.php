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
        Schema::create('certificate_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('show_company_logo')->default(true);
            $table->boolean('show_school_logo')->default(true);
            $table->string('certificate_title')->default('SERTIFIKAT');
            $table->text('certificate_footer_text')->nullable();
            $table->string('primary_color')->default('#2b7a78');
            $table->string('secondary_color')->default('#3aa8a5');
            $table->timestamps();
        });

        // Insert default settings
        DB::table('certificate_settings')->insert([
            'show_company_logo' => true,
            'show_school_logo' => true,
            'certificate_title' => 'SERTIFIKAT',
            'certificate_footer_text' => 'Sertifikat ini diterbitkan secara elektronik oleh PKL Portal System',
            'primary_color' => '#2b7a78',
            'secondary_color' => '#3aa8a5',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_settings');
    }
};
