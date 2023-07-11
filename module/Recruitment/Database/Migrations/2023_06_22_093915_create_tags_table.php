<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['personal', 'global']);
            $table->string('name', 50);
            $table->text('description')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->datetimes();
            $table->softDeletes();
            $table->unique(['type', 'name'], 'tag_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tags');
    }
};
