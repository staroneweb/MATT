<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestcaseExpDate extends Model{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'testcase_exp_date_id';
    public function datechanger() {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }
}
