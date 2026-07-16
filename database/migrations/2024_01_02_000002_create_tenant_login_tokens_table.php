<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('central')->create('tenant_login_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('tenant_id'); // Tenant::$id is a UUID string
            $table->unsignedBigInteger('tenant_user_id');
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();

            $table->index(['token', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('tenant_login_tokens');
    }
};
