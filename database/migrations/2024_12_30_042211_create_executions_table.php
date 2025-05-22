<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('executions', function (Blueprint $table) {
            $table->id('execution_id');
            $table->unsignedBigInteger('test_case_id');
            $table->foreign('test_case_id')->references('test_case_id')->on('testcases');
            $table->unsignedBigInteger('execution_status');
            $table->foreign('execution_status')->references('exe_status_id')->on('execution_status');
            $table->unsignedBigInteger('executed_by');
            $table->foreign('executed_by')->references('user_id')->on('users');
            $table->dateTime('execution_time');
            $table->text('evidence');
            $table->text('comments');
            $table->string('created_by',100);
            $table->dateTime('created_on', $precision = 0);
            $table->string('updated_by',100)->nullable();
            $table->dateTime('updated_on', $precision = 0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('executions');
    }
};
