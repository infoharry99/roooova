<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_session_id')->constrained('visitor_sessions')->cascadeOnDelete();
            $table->string('session_id', 120)->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('path', 300)->index();
            $table->string('full_url', 500)->nullable();
            $table->string('route_name', 100)->nullable();
            $table->string('referrer', 500)->nullable();
            $table->timestamp('viewed_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
