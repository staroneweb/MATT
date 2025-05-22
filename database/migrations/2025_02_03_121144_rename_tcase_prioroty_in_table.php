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
        Schema::table('testcase_priorities', function (Blueprint $table) {
            $table->renameColumn('tcase_prioroty', 'tcase_priority');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('testcase_priorities', function (Blueprint $table) {
            $table->renameColumn('tcase_priority', 'tcase_prioroty');
        });
    }
};
