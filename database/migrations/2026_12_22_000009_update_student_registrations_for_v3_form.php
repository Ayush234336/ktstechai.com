<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('student_registrations', 'preferred_training_mode')) {
                $table->string('preferred_training_mode', 80)->nullable()->after('course');
            }
            if (! Schema::hasColumn('student_registrations', 'reference_name')) {
                $table->string('reference_name', 100)->nullable()->after('heard_other');
            }
            if (! Schema::hasColumn('student_registrations', 'reference_mobile')) {
                $table->string('reference_mobile', 15)->nullable()->after('reference_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            foreach (['preferred_training_mode', 'reference_name', 'reference_mobile'] as $col) {
                if (Schema::hasColumn('student_registrations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
