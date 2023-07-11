<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->dateTime('birthday')->nullable();
            $table->string('email')->nullable();
            $table->string('avatar')->nullable();
            $table->enum('marital_status', ['remarried', 'divorced', 'single', 'married'])->nullable();
            $table->string('ethnic')->nullable();
            $table->string('nationality')->nullable();
            $table->string('degree')->nullable();
            $table->unsignedInteger('native_country_province')->nullable();
            $table->unsignedInteger('native_country_district')->nullable();
            $table->unsignedInteger('native_country_sub_district')->nullable();
            $table->unsignedInteger('resident_address_province')->nullable();
            $table->unsignedInteger('resident_address_district')->nullable();
            $table->unsignedInteger('resident_address_sub_district')->nullable();
            $table->unsignedInteger('resident_address_detail')->nullable();
            $table->unsignedInteger('current_address_province')->nullable();
            $table->unsignedInteger('current_address_district')->nullable();
            $table->unsignedInteger('current_address_sub_district')->nullable();
            $table->string('current_address_detail')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->datetimes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
