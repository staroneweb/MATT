<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(){
        /*Schema::table('project_assignment', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->after('project_module_id');
            $table->foreign('role_id')->references('role_id')->on('roles');
        });*/
        Schema::table('project_assignment', function (Blueprint $table) {
            // Check if the role_id column does not exist before adding it
            if (!Schema::hasColumn('project_assignment', 'role_id')) {
                $table->unsignedBigInteger('role_id')->after('project_module_id');
            }

            // Check if the foreign key constraint does not exist before adding it
            $foreignKeyExists = collect(DB::select("SHOW INDEXES FROM project_assignment WHERE Key_name = 'project_assignment_role_id_foreign'"))->isNotEmpty();
            if (!$foreignKeyExists) {
                $table->foreign('role_id')->references('role_id')->on('roles');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(){
        /*Schema::table('project_assignment', function (Blueprint $table) {
            //
        });*/
        Schema::table('project_assignment', function (Blueprint $table) {
            // Drop the foreign key if it exists
            $foreignKeyExists = collect(DB::select("SHOW INDEXES FROM project_assignment WHERE Key_name = 'project_assignment_role_id_foreign'"))->isNotEmpty();
            if ($foreignKeyExists) {
                $table->dropForeign(['role_id']);
            }

            // Drop the role_id column if it exists
            if (Schema::hasColumn('project_assignment', 'role_id')) {
                $table->dropColumn('role_id');
            }
        });
    }
};
