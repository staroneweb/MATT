<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectAssignment extends Model{
    use HasFactory;
    protected $table = 'project_assignment';
    public $timestamps = false;
    protected $primaryKey = 'project_assignment_id';
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    // for notifications //
    public function role(){
        return $this->belongsTo(Role::class, 'role_id');
    }
    // Relationship with Project
    public function project(){
        return $this->belongsTo(Project::class, 'project_id');
    }
    // Relationship with ProjectModule
    public function project_module() {
        return $this->belongsTo(ProjectModule::class, 'project_module_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
