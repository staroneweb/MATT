<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\User;


class LoginController extends Controller{
    function Authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ],
        [
            'email.required' => 'Email is required.',
            'password.required' => 'Password is required.'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed, store details in session
            $user = Auth::user();
            $roleName = $user->role->role_name;             
            $userSession = [
                'user' => $user,
                'role_name' => $roleName
            ];
            $request->session()->put('userSession', $userSession);
            //$user_id = $user->user_id;
            //$LoginTimeUpdate = User::find($user_id);
            $user->last_login = now();
            $user->login_status = 1;
            $user->save();
            return response()->json(['success' => true, 'role_name' => $roleName], 200);
        } else {
            // Check if the user exists to provide the correct error message
           $user = User::where('email', $credentials['email'])->first();
            if (!$user) {
                return response()->json(['errors' => ['email' => 'Email is wrong.']], 422);
            } else {
                return response()->json(['errors' => ['password' => 'Incorrect password.']], 422);
            }
        }
    }
    function UpdateSession(Request $request){
        $projectID = $request->projectID; 
        $selectedProject = $request->selectedProject;       
        $userSession = session('userSession');      // Get the current user session
        $userSession['project_id'] = $projectID;    // Add the new project ID to the session
        session(['userSession' => $userSession]);   // Update the session
        return response()->json([
            'success' => true,
            'message' => 'Project ID added to session',
            'project_id' => $projectID,
            'selectedProject' => $selectedProject
        ]);
    }
    
    function Logout(Request $request){   
        $user = Auth::user();
        $user->login_status = 0;
        $user->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
