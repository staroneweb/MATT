<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Defect_severity extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'defect_sev_id';
    protected $table = 'defect_severities';
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
