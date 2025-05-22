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
        Schema::table('defect_priorities', function (Blueprint $table) {
            $table->renameColumn('defect_prioroty', 'defect_priority');            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('defect_priorities', function (Blueprint $table) {
            $table->renameColumn('defect_priority', 'defect_prioroty');
        });
    }
};
