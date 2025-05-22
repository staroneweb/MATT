<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testcase_status extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'testcase_status_id';
    protected $table = 'testcase_status';  // table name //
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
