<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table): void {
            $table->id();
            $table->ipAddress('ip_address')->nullable();
            $table->string('city')->nullable();
            $table->string('device_type')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('page_url', 2048)->nullable();
            $table->string('visitor_hash')->index();
            $table->timestamp('visited_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
