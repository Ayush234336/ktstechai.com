<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('student_registrations', 'current_status')) {
            Schema::table('student_registrations', function (Blueprint $table) {
                $table->string('current_status', 40)->nullable()->change();
            });
        }

        Schema::table('student_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('student_registrations', 'secondary_mobile')) {
                $table->string('secondary_mobile', 15)->nullable()->after('whatsapp_number');
            }
            if (! Schema::hasColumn('student_registrations', 'secondary_email')) {
                $table->string('secondary_email', 150)->nullable()->after('email');
            }
            if (! Schema::hasColumn('student_registrations', 'graduation_qualification')) {
                $table->string('graduation_qualification', 100)->nullable()->after('secondary_email');
            }
            if (! Schema::hasColumn('student_registrations', 'graduation_passout_year')) {
                $table->string('graduation_passout_year', 20)->nullable()->after('graduation_qualification');
            }
            if (! Schema::hasColumn('student_registrations', 'masters_qualification')) {
                $table->string('masters_qualification', 120)->nullable()->after('graduation_passout_year');
            }
            if (! Schema::hasColumn('student_registrations', 'masters_passout_year')) {
                $table->string('masters_passout_year', 20)->nullable()->after('masters_qualification');
            }
            if (! Schema::hasColumn('student_registrations', 'father_name')) {
                $table->string('father_name', 100)->nullable()->after('masters_passout_year');
            }
            if (! Schema::hasColumn('student_registrations', 'guardian_relationship')) {
                $table->string('guardian_relationship', 60)->nullable()->after('guardian_mobile');
            }
            if (! Schema::hasColumn('student_registrations', 'current_street_address')) {
                $table->string('current_street_address', 300)->nullable()->after('guardian_relationship');
            }
            if (! Schema::hasColumn('student_registrations', 'current_city')) {
                $table->string('current_city', 80)->nullable()->after('current_street_address');
            }
            if (! Schema::hasColumn('student_registrations', 'current_state')) {
                $table->string('current_state', 80)->nullable()->after('current_city');
            }
            if (! Schema::hasColumn('student_registrations', 'current_country')) {
                $table->string('current_country', 80)->nullable()->after('current_state');
            }
            if (! Schema::hasColumn('student_registrations', 'permanent_street_address')) {
                $table->string('permanent_street_address', 300)->nullable()->after('current_country');
            }
            if (! Schema::hasColumn('student_registrations', 'permanent_city')) {
                $table->string('permanent_city', 80)->nullable()->after('permanent_street_address');
            }
            if (! Schema::hasColumn('student_registrations', 'permanent_state')) {
                $table->string('permanent_state', 80)->nullable()->after('permanent_city');
            }
            if (! Schema::hasColumn('student_registrations', 'permanent_country')) {
                $table->string('permanent_country', 80)->nullable()->after('permanent_state');
            }
            if (! Schema::hasColumn('student_registrations', 'reference_contact')) {
                $table->string('reference_contact', 150)->nullable()->after('heard_other');
            }
        });
    }

    public function down(): void
    {
        $cols = [
            'secondary_mobile',
            'secondary_email',
            'graduation_qualification',
            'graduation_passout_year',
            'masters_qualification',
            'masters_passout_year',
            'father_name',
            'guardian_relationship',
            'current_street_address',
            'current_city',
            'current_state',
            'current_country',
            'permanent_street_address',
            'permanent_city',
            'permanent_state',
            'permanent_country',
            'reference_contact',
        ];

        Schema::table('student_registrations', function (Blueprint $table) use ($cols) {
            foreach ($cols as $col) {
                if (Schema::hasColumn('student_registrations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
