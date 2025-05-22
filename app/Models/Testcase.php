<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testcase extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'test_case_id';
    public function project() {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
    public function tcase_commenter() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function attachments(){
        return $this->hasMany(TestcaseAttachment::class, 'test_case_id', 'test_case_id');
    }
    public function comments(){
        return $this->hasMany(Testcase_comment::class, 'test_case_id', 'test_case_id');
    }
    public function commentsUpdate(){
        return $this->hasMany(Testcase_comment::class, 'test_case_id', 'test_case_id');
    }
    public function expdates(){
        return $this->hasMany(TestcaseExpDate::class,'test_case_id', 'test_case_id');
    }
    public function executions(){
        return $this->hasMany(Execution::class, 'test_case_id', 'test_case_id');
    }
}
