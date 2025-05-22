<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Submenu extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'sub_menu_id';
    public function menu(){
        return $this->belongsTo(Menu::class, 'menu_id', 'menu_id');
    }
    public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
