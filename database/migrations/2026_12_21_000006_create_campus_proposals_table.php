<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('email', 150);
            $table->string('mobile', 15);
            $table->string('college', 180);
            $table->string('current_status', 40);
            $table->string('program', 150);
            $table->string('student_count', 60)->nullable();
            $table->string('status', 30)->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_proposals');
    }
};
