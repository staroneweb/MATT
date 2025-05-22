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
    public function up()
    {
        Schema::table('testcases', function (Blueprint $table) {
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME 
                                      FROM information_schema.key_column_usage 
                                      WHERE table_name = 'testcases' 
                                      AND column_name IN ('testcase_status_id', 'exe_status_id') 
                                      AND referenced_table_name IS NOT NULL");

            foreach ($foreignKeys as $foreignKey) {
                try {
                    $table->dropForeign($foreignKey->CONSTRAINT_NAME);
                } catch (\Exception $e) {
                    // Ignore if not exists
                }
            }

            // Rename exe_status_id if it exists (unlikely but for safety)
            if (Schema::hasColumn('testcases', 'exe_status_id')) {
                $table->renameColumn('exe_status_id', 'testcase_status_id');
            }

            // Ensure correct foreign key
            $table->foreign('testcase_status_id')->references('testcase_status_id')->on('testcase_status');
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
            try {
                $table->dropForeign(['testcase_status_id']);
            } catch (\Exception $e) {
                // Ignore if not exists
            }

            // Rename back (optional, based on your needs)
            if (Schema::hasColumn('testcases', 'testcase_status_id')) {
                $table->renameColumn('testcase_status_id', 'exe_status_id');
            }

            // Restore old foreign key (optional)
            $table->foreign('exe_status_id')->references('exe_status_id')->on('execution_status');
        });
    }
};
