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
    public function up(){
        Schema::table('defects', function (Blueprint $table) {
            $table->string('defect_inprogress_dt')->nullable()->after('resolve_by_dt');
            $table->string('defect_resolved_dt')->nullable()->after('defect_inprogress_dt');
            $table->string('defect_closing_date')->nullable()->after('defect_resolved_dt');
            $table->unsignedBigInteger('defect_closed_by')->nullable()->after('defect_closing_date');
            $table->foreign('defect_closed_by')->references('user_id')->on('users')->onDelete('set null');
        });
    }

    public function down(){
        Schema::table('defects', function (Blueprint $table) {
            $table->dropForeign(['defect_closed_by']);
            $table->dropColumn(['defect_inprogress_dt', 'defect_resolved_dt', 'defect_closing_date', 'defect_closed_by']);
        });
    }
};
