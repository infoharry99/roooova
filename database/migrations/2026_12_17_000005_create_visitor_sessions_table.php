<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 120)->unique();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('country', 100)->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('region', 120)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('isp', 160)->nullable();
            $table->string('device_type', 30)->default('Desktop');
            $table->string('browser', 60)->default('Other');
            $table->string('os', 60)->default('Other');
            $table->string('referrer', 500)->nullable();
            $table->string('referrer_host', 160)->nullable();
            $table->string('traffic_channel', 40)->default('Direct');
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->string('landing_page', 500)->nullable();
            $table->unsignedInteger('pages_count')->default(0);
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_sessions');
    }
};
