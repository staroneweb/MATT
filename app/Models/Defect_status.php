<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Defect_status extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'defect_status_id';
    protected $table = 'defect_status';  // table name //
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
