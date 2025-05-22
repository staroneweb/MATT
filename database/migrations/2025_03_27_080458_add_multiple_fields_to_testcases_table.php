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
        Schema::table('testcases', function (Blueprint $table) {
            $table->text('testcase_pre_condition')->after('testcase_version');
            $table->text('testcase_steps_and_data');
            $table->text('testcase_post_condition');
            $table->text('testcase_expected_result');
            $table->text('testcase_actual_result');
            $table->unsignedBigInteger('exe_status_id');
            $table->foreign('exe_status_id')->references('exe_status_id')->on('execution_status');
            $table->text('testcase_attachment')->nullable();            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('testcases', function (Blueprint $table) {
            //
        });
    }
};
