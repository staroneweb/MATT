<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectModule extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'project_module_id';
    public function project() {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }
    public function assignments(){
        return $this->hasMany(ProjectAssignment::class, 'project_module_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
