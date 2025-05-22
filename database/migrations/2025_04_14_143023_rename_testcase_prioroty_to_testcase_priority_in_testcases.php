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
        Schema::table('testcase_priority_in_testcases', function (Blueprint $table) {
            if (Schema::hasColumn('testcases', 'testcase_prioroty')) {
                $table->renameColumn('testcase_prioroty', 'testcase_priority');
            }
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
            if (Schema::hasColumn('testcases', 'testcase_priority')) {
                $table->renameColumn('testcase_priority', 'testcase_prioroty');
            }
        });
    }
};
