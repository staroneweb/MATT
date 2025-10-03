<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'project_id';
    public function client() {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }
    public function modules(){
        return $this->hasMany(ProjectModule::class, 'project_id', 'project_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
    public function defects() {
        return $this->hasMany(Defect::class);
    }
}
