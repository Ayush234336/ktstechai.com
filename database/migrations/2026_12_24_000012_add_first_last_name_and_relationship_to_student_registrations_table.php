<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('student_registrations', 'first_name')) {
                $table->string('first_name', 60)->nullable()->after('photo_path');
            }
            if (! Schema::hasColumn('student_registrations', 'last_name')) {
                $table->string('last_name', 60)->nullable()->after('first_name');
            }
            if (! Schema::hasColumn('student_registrations', 'guardian_relationship')) {
                $table->string('guardian_relationship', 60)->nullable()->after('guardian_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            foreach (['first_name', 'last_name'] as $col) {
                if (Schema::hasColumn('student_registrations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
