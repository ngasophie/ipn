<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidate_appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('candidate_id');
            $table->enum('type', ['expected_contact', 'expected_interview', 'interview', 'expected_join']);
            $table->unsignedInteger('station_id');
            $table->dateTime('appointment_time');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->datetimes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_appointments');
    }
};
