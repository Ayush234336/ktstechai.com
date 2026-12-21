<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('course', 150);
            $table->string('photo_path', 255)->nullable();
            $table->string('full_name', 100);
            $table->date('date_of_birth')->nullable();
            $table->string('mobile', 15);
            $table->string('whatsapp_number', 15)->nullable();
            $table->string('email', 150);
            $table->string('qualification', 100)->nullable();
            $table->string('specialization', 120)->nullable();
            $table->string('college', 180)->nullable();
            $table->string('passing_year', 10)->nullable();
            $table->string('current_status', 40);
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_mobile', 15)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('state', 80)->nullable();
            $table->string('pin_code', 10)->nullable();
            $table->string('address', 300)->nullable();
            $table->string('heard_about', 255)->nullable();
            $table->string('heard_other', 120)->nullable();
            $table->boolean('declaration_accepted')->default(true);
            $table->string('status', 30)->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};
