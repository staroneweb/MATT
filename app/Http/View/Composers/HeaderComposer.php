<?php
namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class HeaderComposer
{
    public function compose(View $view)
    {
        $data = [];
        if (Session::has('LoginName')) {
            $data = User::where('username', Session::get('LoginName'))->first();
        }
        $view->with('data', $data);
    }
}