<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('student_registrations', 'current_pin_code')) {
                $table->string('current_pin_code', 10)->nullable()->after('current_country');
            }
            if (! Schema::hasColumn('student_registrations', 'permanent_pin_code')) {
                $table->string('permanent_pin_code', 10)->nullable()->after('permanent_country');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('student_registrations', 'current_pin_code')) {
                $table->dropColumn('current_pin_code');
            }
            if (Schema::hasColumn('student_registrations', 'permanent_pin_code')) {
                $table->dropColumn('permanent_pin_code');
            }
        });
    }
};
