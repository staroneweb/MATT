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
        Schema::create('defect_notresolve_logs', function (Blueprint $table) {
            $table->id('defect_log_id');
            $table->unsignedBigInteger('defect_id');
            $table->foreign('defect_id')->references('defect_id')->on('defects');
            $table->string('old_defect_status');
            $table->string('old_resolve_by_dt')->nullable();
            $table->string('old_defect_inprogress_dt')->nullable();
            $table->string('old_defect_resolved_dt')->nullable();
            $table->string('mark_as_unresolved_by',100);
            $table->dateTime('date_time', $precision = 0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('defect_notresolve_logs');
    }
};
