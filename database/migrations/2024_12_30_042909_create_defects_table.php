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
        Schema::create('defects', function (Blueprint $table) {
            $table->id('defect_id');
            $table->string('defect_title');
            $table->text('defect_desc')->nullable();
            $table->unsignedBigInteger('defect_severity');
            $table->foreign('defect_severity')->references('defect_sev_id')->on('defect_severities');
            $table->unsignedBigInteger('defect_priority');
            $table->foreign('defect_priority')->references('defect_pri_id')->on('defect_priorities');
            $table->unsignedBigInteger('defect_status');
            $table->foreign('defect_status')->references('defect_status_id')->on('defect_status');
            $table->unsignedBigInteger('assigned_to');
            $table->foreign('assigned_to')->references('user_id')->on('users');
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
        Schema::dropIfExists('defects');
    }
};
