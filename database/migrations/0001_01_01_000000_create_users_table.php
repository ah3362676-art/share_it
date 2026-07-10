<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('username')->unique();

            $table->string('email')->unique();

            $table->timestamp('email_verified_at')->nullable();

            $table->string('password');

            $table->string('phone')->nullable();

            $table->string('avatar')->nullable();

            $table->enum('role', array_column(UserRole::cases(), 'value'))
                ->default(UserRole::USER->value);

            $table->unsignedBigInteger('storage_limit')
                ->default(1073741824);

            $table->unsignedBigInteger('storage_used')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->rememberToken();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
