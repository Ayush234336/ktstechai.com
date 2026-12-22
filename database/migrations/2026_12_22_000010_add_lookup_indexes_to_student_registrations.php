<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (! Schema::hasIndex('student_registrations', 'idx_student_reg_mobile')) {
                $table->index('mobile', 'idx_student_reg_mobile');
            }
            if (! Schema::hasIndex('student_registrations', 'idx_student_reg_email')) {
                $table->index('email', 'idx_student_reg_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (Schema::hasIndex('student_registrations', 'idx_student_reg_mobile')) {
                $table->dropIndex('idx_student_reg_mobile');
            }
            if (Schema::hasIndex('student_registrations', 'idx_student_reg_email')) {
                $table->dropIndex('idx_student_reg_email');
            }
        });
    }
};
