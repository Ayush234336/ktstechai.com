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
        Schema::create('project_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('email', 150);
            $table->string('mobile', 20);
            $table->string('organization', 150);
            $table->string('project_type', 150);
            $table->text('project_details');
            $table->string('estimated_timeline', 80)->nullable();
            $table->string('budget_range', 80)->nullable();
            $table->string('status', 30)->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index('mobile');
            $table->index('email');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_consultations');
    }
};
