<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('work_email', 160);
            $table->string('company_name', 160);
            $table->string('phone_number', 40)->nullable();
            $table->string('target_icp', 300);
            $table->string('track_focus', 40)->default('all');
            $table->text('message')->nullable();
            $table->string('status', 40)->default('new');
            $table->text('admin_notes')->nullable();
            $table->string('session_id', 120)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('referrer', 500)->nullable();
            $table->string('landing_page', 500)->nullable();
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
