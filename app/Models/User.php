<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;

//class User extends Model
class User extends Authenticatable{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'user_id';
    public function role() {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    public function assignments(){
        return $this->hasMany(ProjectAssignment::class, 'user_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
