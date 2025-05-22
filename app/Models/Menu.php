<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Menu extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'menu_id';
    public function menulabel(){
        return $this->belongsTo(Menulabel::class, 'menu_label_id', 'menu_label_id');
    }
    public function submenus(){
        //return $this->hasMany(Submenu::class, 'menu_id', 'menu_id');
        return $this->hasMany(Submenu::class, 'menu_id')->orderBy('sub_menu_order');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
