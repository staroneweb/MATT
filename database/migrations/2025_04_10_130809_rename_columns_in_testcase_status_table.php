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
        Schema::table('testcase_status', function (Blueprint $table) {
            $table->renameColumn('exe_status_id', 'testcase_status_id');
            $table->renameColumn('exe_status', 'testcase_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('testcase_status', function (Blueprint $table) {
            $table->renameColumn('testcase_status_id', 'exe_status_id');
            $table->renameColumn('testcase_status', 'exe_status');
        });
    }
};
