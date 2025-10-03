<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Execution extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'execution_id';
    /*public function exe_creator() {
        return $this->belongsTo(User::class, 'exe_created_by', 'user_id');
    }
    public function exe_updater(){
        return $this->belongsTo(User::class, 'exe_updated_by', 'user_id');
    }*/
    public function exec_attachments(){
        return $this->hasMany(ExecutionAttachment::class, 'execution_id', 'execution_id');
    }
    public function comments(){
        return $this->hasMany(ExecutionComment::class, 'execution_id', 'execution_id');
    }
    public function testcase() {
        return $this->belongsTo(Testcase::class, 'test_case_id', 'test_case_id');
    }
    public function defects(){
        return $this->hasMany(Defect::class, 'execution_id', 'execution_id');
    }
}
