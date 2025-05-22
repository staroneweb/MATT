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
        Schema::create('testcases', function (Blueprint $table) {
            $table->id('test_case_id');
            $table->unsignedBigInteger('project_id');
            $table->foreign('project_id')->references('project_id')->on('projects');
            $table->unsignedBigInteger('module_id');
            $table->foreign('module_id')->references('module_id')->on('project_modules');
            $table->string('test_case_title');
            $table->text('test_case_desc')->nullable();
            $table->unsignedBigInteger('testcase_category');
            $table->foreign('testcase_category')->references('tc_category_id')->on('testcase_categories');
            $table->unsignedBigInteger('testcase_prioroty');
            $table->foreign('testcase_prioroty')->references('tcase_pri_id')->on('testcase_priorities');
            $table->string('testcase_version');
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
        Schema::dropIfExists('testcases');
    }
};
