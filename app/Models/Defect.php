<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Defect extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'defect_id'; 

    public function defect_severity() {
        return $this->belongsTo(Defect_severity::class, 'defect_severity', 'defect_sev_id');
    }
    public function defect_priority() {
        return $this->belongsTo(defect_priority::class, 'defect_priority', 'defect_pri_id');
    }
    public function defect_status() {
        return $this->belongsTo(Defect_status::class, 'defect_status', 'defect_status_id');
    }
    public function defect_type() {
        return $this->belongsTo(Defect_type::class, 'defect_type', 'defect_type_id');
    }
    public function def_creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function def_updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
    public function def_reviewer(){
        return $this->belongsTo(User::class, 'reviewd_by', 'user_id');
    }
    public function project(){
        return $this->belongsTo(Project::class);
    }
    public function execution(){
        return $this->belongsTo(Execution::class, 'execution_id', 'execution_id');
    }
}
