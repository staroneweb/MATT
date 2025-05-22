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
        Schema::table('testcase_exp_dates', function (Blueprint $table) {            
            $table->unsignedBigInteger('test_case_id');
            $table->foreign('test_case_id')->references('test_case_id')->on('testcases');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('testcase_exp_dates', function (Blueprint $table) {
            //
        });
    }
};
