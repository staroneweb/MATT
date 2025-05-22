<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RolePermission extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'role_permission_id';

    // Add the fields you want to allow for mass assignment
    protected $fillable = [
        'role_id', 'menu_id', 'sub_menu_id', 'can_add', 'can_edit', 'can_delete','can_view',
        'created_on', 'created_by', 'updated_on', 'updated_by'
    ];
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
    /*public static function boot(){
        parent::boot();

        static::creating(function ($model) {
            //$model->created_on = now();
            //$model->created_by = Auth::id(); // Assuming you are using Laravel's Auth system
            //$model->created_by = Auth::id() ?? 'Admin'; // Use 'Admin' if Auth::id() is null
        });

        static::updating(function ($model) {
            //$model->updated_on = now();
            //$model->updated_by = Auth::id(); // Assuming you are using Laravel's Auth 
            //$model->updated_by = Auth::id() ?? 'Admin'; // Use 'Admin' if Auth::id() is null
        });
    }*/
}
