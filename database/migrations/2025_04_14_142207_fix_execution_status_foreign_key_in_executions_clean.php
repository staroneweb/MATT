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
        Schema::table('executions', function (Blueprint $table) {
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME 
                                      FROM information_schema.key_column_usage 
                                      WHERE table_name = 'executions' 
                                      AND column_name = 'execution_status' 
                                      AND referenced_table_name IS NOT NULL");

            foreach ($foreignKeys as $foreignKey) {
                try {
                    $table->dropForeign($foreignKey->CONSTRAINT_NAME);
                } catch (\Exception $e) {
                    // Ignore if not exists
                }
            }

            // Rename column if it exists
            if (Schema::hasColumn('executions', 'execution_status')) {
                $table->renameColumn('execution_status', 'testcase_status_id');
            }

            // Ensure correct foreign key
            try {
                $table->dropForeign(['testcase_status_id']);
            } catch (\Exception $e) {
                // Ignore if not exists
            }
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
        Schema::table('executions', function (Blueprint $table) {
            try {
                $table->dropForeign(['testcase_status_id']);
            } catch (\Exception $e) {
                // Ignore if not exists
            }

            // Rename back
            if (Schema::hasColumn('executions', 'testcase_status_id')) {
                $table->renameColumn('testcase_status_id', 'execution_status');
            }

            // Restore the old foreign key
            $table->foreign('execution_status')->references('exe_status_id')->on('execution_status');
        });
    }
};
