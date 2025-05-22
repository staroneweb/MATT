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
            $table->text('testcase_steps_and_data')->nullable()->change();
            $table->text('testcase_post_condition')->nullable()->change();
            $table->text('testcase_actual_result')->nullable()->change();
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
            $table->text('testcase_steps_and_data')->nullable(false)->change();
            $table->text('testcase_post_condition')->nullable(false)->change();
            $table->text('testcase_actual_result')->nullable(false)->change();
        });
    }
};
