<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trackfin_users', function (Blueprint $table) {
            $table->id();

            // Basic identity
            $table->string('name');
            $table->string('email')->unique();

            // Auth related
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // Remember token (optional but standard)
            $table->rememberToken();

            // Extra (recommended for real projects)
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trackfin_users');
    }
};
