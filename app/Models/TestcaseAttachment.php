<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestcaseAttachment extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'testcase_attachments';
    protected $primaryKey = 'testcase_attachment_id';
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
