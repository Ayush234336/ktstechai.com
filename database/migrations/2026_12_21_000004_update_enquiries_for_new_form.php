<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            if (! Schema::hasColumn('enquiries', 'email')) {
                $table->string('email', 150)->nullable()->after('mobile');
            }
            if (! Schema::hasColumn('enquiries', 'qualification')) {
                $table->string('qualification', 100)->nullable()->after('email');
            }
            if (! Schema::hasColumn('enquiries', 'message')) {
                $table->text('message')->nullable()->after('course');
            }
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $drop = [];
            foreach (['email', 'qualification', 'message'] as $col) {
                if (Schema::hasColumn('enquiries', $col)) {
                    $drop[] = $col;
                }
            }
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
