<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menulabel extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'menu_label_id';
    public function menus(){
        //return $this->hasMany(Menu::class, 'menu_label_id');
        return $this->hasMany(Menu::class, 'menu_label_id')->orderBy('menu_order');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
