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
    protected $tables = [
        'clients',
        'defects', // Replace with your actual table names
        'defect_priorities',
        'defect_severities',
        'defect_status',
        'defect_types',
        'executions',
        'execution_status',
        'menulabels',
        'menus',
        'projects',
        'project_assignment',
        'project_modules',
        'roles',
        'role_permissions',
        'submenus',
        'testcases',
        'testcase_categories',
        'testcase_comments',
        'testcase_priorities',
        'users'
        // Add all your tables here
    ];
    protected $defaultUserId = 26;
    public function up() {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('created_by')->nullable()->change();
                $table->string('updated_by')->nullable()->change();
            });
        }
        foreach ($this->tables as $table) {
            // Set non-numeric values to null (or a default user_id)
            DB::table($table)
                ->whereNotNull('created_by')
                ->whereRaw("created_by REGEXP '[^0-9]'") // Non-numeric check
                ->update(['created_by' => null]); // Or set to a default, e.g., 1

            DB::table($table)
                ->whereNotNull('updated_by')
                ->whereRaw("updated_by REGEXP '[^0-9]'")
                ->update(['updated_by' => null]); // Or set to a default, e.g., 1

            DB::table($table)->update([
                'created_by' => $this->defaultUserId,
                'updated_by' => $this->defaultUserId
            ]);

        }

        // Phase 2: Change the column data types
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable()->change();
                $table->unsignedBigInteger('updated_by')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('created_by')->nullable()->change();
                $table->string('updated_by')->nullable()->change();
            });
        }
    }
};
