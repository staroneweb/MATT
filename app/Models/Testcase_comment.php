<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testcase_comment extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'testcase_comments';
    protected $primaryKey = 'tc_comment_id';
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
    public function commenter() {
        //return $this->belongsTo(User::class, 'created_by', 'user_id');
        return $this->belongsTo(User::class, 'comment_by', 'user_id');
    }
    public function comment_updater() {
        //return $this->belongsTo(User::class, 'created_by', 'user_id');
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
