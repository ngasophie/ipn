<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('mysql_erp_log')->hasTable('failed_jobs')) {
            Schema::connection('mysql_erp_log')->create('failed_jobs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('uuid')->unique()->comment('uuid để run command khi cần retry, forget job lỗi này');
                $table->text('connection')->comment('loại kết nối của job lỗi này');
                $table->string('queue')->comment('tên queue của job lỗi này');
                $table->longText('payload')->comment('payload của job lỗi này');
                $table->longText('exception')->comment('exception lỗi của job này');
                $table->dateTime('failed_at')->useCurrent();
                $table->index(['queue', 'failed_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('failed_jobs');
    }
};
