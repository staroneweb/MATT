<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExecutionAttachment extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'execution_attachment_id';
    public function creator() {
        return $this->belongsTo(User::class, 'attached_by', 'user_id');
    }
}
