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
        Schema::create('project_assignment', function (Blueprint $table) {
            $table->id('project_assignment_id');

            $table->unsignedBigInteger('project_id');
            $table->foreign('project_id')->references('project_id')->on('projects');

            $table->unsignedBigInteger('project_module_id');
            $table->foreign('project_module_id')->references('project_module_id')->on('project_modules');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users');
            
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
        Schema::dropIfExists('project_assignment');
    }
};
