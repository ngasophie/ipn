<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_configs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('job_id');
            $table->enum('type', ['address', 'required-document', 'prepare-document', 'position']);
            $table->enum('object_type', ['province', 'district', 'document', 'position']);
            $table->unsignedInteger('object_id');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->datetimes();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_configs');
    }
};
