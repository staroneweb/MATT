<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Defect_type extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'defect_type_id';
    protected $table = 'defect_types';  // table name //
    /*public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }*/
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
