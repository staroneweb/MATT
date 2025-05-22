<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExecutionComment extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'execution_comment_id';
    public function commenter() {
        return $this->belongsTo(User::class, 'comment_by', 'user_id');
    }
    public function exec_comment_updater() {
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
