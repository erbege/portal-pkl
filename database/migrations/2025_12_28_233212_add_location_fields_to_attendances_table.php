<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Add method fields if they don't exist
            if (!Schema::hasColumn('attendances', 'check_in_method')) {
                $table->string('check_in_method')->nullable()->after('check_in');
            }
            if (!Schema::hasColumn('attendances', 'check_out_method')) {
                $table->string('check_out_method')->nullable()->after('check_out');
            }

            // Add location fields only if they don't exist
            if (!Schema::hasColumn('attendances', 'check_in_latitude')) {
                $table->decimal('check_in_latitude', 10, 8)->nullable()->after('status');
            }
            if (!Schema::hasColumn('attendances', 'check_in_longitude')) {
                $table->decimal('check_in_longitude', 11, 8)->nullable()->after('check_in_latitude');
            }
            if (!Schema::hasColumn('attendances', 'check_out_latitude')) {
                $table->decimal('check_out_latitude', 10, 8)->nullable()->after('check_in_longitude');
            }
            if (!Schema::hasColumn('attendances', 'check_out_longitude')) {
                $table->decimal('check_out_longitude', 11, 8)->nullable()->after('check_out_latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'check_in_latitude')) {
                $table->dropColumn('check_in_latitude');
            }
            if (Schema::hasColumn('attendances', 'check_in_longitude')) {
                $table->dropColumn('check_in_longitude');
            }
            if (Schema::hasColumn('attendances', 'check_out_latitude')) {
                $table->dropColumn('check_out_latitude');
            }
            if (Schema::hasColumn('attendances', 'check_out_longitude')) {
                $table->dropColumn('check_out_longitude');
            }
        });
    }
};
