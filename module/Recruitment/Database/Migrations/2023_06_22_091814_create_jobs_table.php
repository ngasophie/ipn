<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['active', 'disable'])->default('active');
            $table->string('name', 255)->nullable(false);
            $table->string('short_desc', 255);
            $table->text('description');
            $table->unsignedBigInteger('created_by');
            $table->datetimes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
