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
        Schema::create('pollings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username')->nullable();
            $table->string('email')->unique();
            $table->string('login_type')->nullable();
            $table->string('avatar')->nullable();
            $table->string('postcode')->nullable();
            $table->string('municipality')->nullable();
            $table->string('formatted_address')->nullable(); // fixed spelling
            $table->string('state')->nullable();
            $table->string('county')->nullable();
            $table->string('hckey')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->decimal('lat', 10, 7)->nullable(); // latitude
            $table->decimal('lng', 10, 7)->nullable(); // longitude (changed from "log")
            $table->timestamps(); // created_at & updated_at
            $table->softDeletes(); // adds nullable deleted_at column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pollings');
    }
};
