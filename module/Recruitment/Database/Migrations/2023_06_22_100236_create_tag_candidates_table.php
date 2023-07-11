<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidate_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tag_id');
            $table->unsignedInteger('candidate_id');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->datetimes();
            $table->softDeletes();

            $table->unique(['tag_id', 'candidate_id'], 'candidate_tag_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_tags');
    }
};
