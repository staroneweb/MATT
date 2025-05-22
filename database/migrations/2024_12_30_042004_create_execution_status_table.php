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
        Schema::create('execution_status', function (Blueprint $table) {
            $table->id('exe_status_id');
            $table->string('exe_status');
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
        Schema::dropIfExists('execution_status');
    }
};
