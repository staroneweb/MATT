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
        Schema::create('execution_comments', function (Blueprint $table) {
            $table->id('execution_comment_id');
            $table->unsignedBigInteger('execution_id');
            $table->foreign('execution_id')->references('execution_id')->on('executions');
            $table->unsignedBigInteger('test_case_id');
            $table->foreign('test_case_id')->references('test_case_id')->on('testcases');
            $table->text('execution_comment');
            $table->unsignedBigInteger('comment_by');
            $table->foreign('comment_by')->references('user_id')->on('users');
            $table->dateTime('comment_datetime');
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
        Schema::dropIfExists('execution_comments');
    }
};
