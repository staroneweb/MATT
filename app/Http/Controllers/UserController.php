<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;

use App\Models\Role;
use App\Models\User;
use App\Models\RolePermission;
use App\Models\ProjectAssignment;

class UserController extends Controller{
    function Users(Request $request){
        //$query = Role::with('role');
        /*$query = User::with('role'); 
        if ($request->has('user_search_data')) {
            $users = User::where('name', 'like', '%' . $request->user_search_data . '%')
            ->orwhere('email', 'like', '%' . $request->user_search_data . '%')
            ->orwhere('contact_no', 'like', '%' . $request->user_search_data . '%')
            ->orwhere('DOB', '=', $request->user_search_data)
            ->orwhere('DOJ', '=', $request->user_search_data)
            ->orwhere('created_by', 'like', '%' . $request->user_search_data . '%')
            ->paginate(5);
        }else{
            $users = User::paginate(5);
        }*/
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $query = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        if ($clicked_submenu !== 'NULL') {
            $query->where('sub_menu_id', $clicked_submenu);
        }
        $permission = $query->first();
        if ($permission) {
            //\Log::info('Permission:', $permission->toArray());
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            //\Log::info('No permission found.');
            $can_add = $can_edit = $can_delete = $can_view = false;
        }

        //$query = User::with('role');
        $query = User::with(['role', 'creator', 'updater']);
        if ($request->has('user_search_data')) {
            $search = $request->user_search_data;
            /*$query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%') 
                  ->orWhere('contact_no', 'like', '%' . $search . '%') 
                  ->orWhere('DOB', 'like', '%' . $search . '%') 
                  ->orWhere('DOJ', 'like', '%' . $search . '%') 
                  ->orWhereHas('role', function($q) use ($search) {
                    $q->where('role_name', 'like', '%' . $search . '%');
                });*/
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%') 
                ->orWhere('contact_no', 'like', '%' . $search . '%') 
                ->orWhere('DOB', 'like', '%' . $search . '%') 
                ->orWhere('DOJ', 'like', '%' . $search . '%')
                ->orwhereHas('creator',function ($query) use ($search){
                    $query->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('updater', function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }) 
                ->orWhereHas('role', function($q) use ($search) {
                  $q->where('role_name', 'like', '%' . $search . '%');
              });
        }

        // This part handles both the search and non-search cases
        $users = $query->paginate(10);
        $totalUsers = $users->total();
        if ($request->ajax()) {
            $users->getCollection()->transform(function ($user) {
                $user->encrypted_id = Crypt::encrypt($user->user_id);
                return $user;
            });

            return response()->json([
                'users' => $users,
                'totalUsers' => $totalUsers,
                'pagination' => (string) $users->appends(['user_search_data' => $request->user_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.users.users', compact('users', 'totalUsers'));        
    }
    function AddUser(Request $request){
        if ($request->isMethod('post')) {
            //$input = $request->all();                
            //dd($input);die;
            $validator = Validator::make($request->all(), [
                'role_id' => 'required',
                'name' => 'required|string',
                'email' => 'required|string',
                'contact_no' => 'nullable',
                'DOB' => 'nullable',
                'DOJ' => 'nullable',
                'gender' => 'required|in:M,F',
                'userphoto' => 'nullable|image|mimes:jpeg,png,jpg',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $user = new User();
            $user->role_id = $request->role_id;
            $user->name = $request->name;
            $user->email = $request->email;

            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $length = 6;
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $characters[rand(0, strlen($characters) - 1)];
            }
            $user->gender = $request->gender;
            $user->dec_pwd = $password;
            $user->password = Hash::make($password);
            $user->contact_no = $request->contact_no;
            $user->DOB = $request->DOB;
            $user->DOJ = $request->DOJ;
            $user->user_status = $request->has('user_status') && $request->user_status === 'on' ? 1 : 0;

            $userDIr = public_path('images/user_images');
            if (!File::exists($userDIr)) {
                //\Log::info('Creating main directory: ' . $userDIr);
                File::makeDirectory($userDIr, 0755, true);                
            }
            if ($request->hasFile('user_photo')) {
                //\Log::info('Files received: ' . $request->file('user_photo'));
                $image = $request->file('user_photo');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move($userDIr, $imageName);
                $user->user_photo = 'user_images/' . $imageName;
            }else {
                //\Log::info('Upload default user image.');
                $defaultImageName = $request->gender == 'M' ? 'default_male.jpg' : 'default_female.png';
                $defaultImagePath = 'default_user_images/'.$defaultImageName;
                $user->user_photo = $defaultImagePath;
            }
            
            $user->created_on = now();
            $user->created_by = Auth::id();
            $user->save();

            $user_id = $user->user_id;
            //$this->SendUserEmail($user_id);
            try {
                $this->SendUserEmail($user_id);
                //return 'User created successfully and login credentials sent in email!';
                return redirect()->route('user.users')->with('success', 'User created successfully and login credentials sent in email!');
            } catch (\Exception $e) {
                //return 'User created but failed to send email: ' . $e->getMessage();
                return redirect('user.users')->back()->with('info', 'User created but failed to send email: ' . $e->getMessage());
            }
            // Redirect with a success message
            //return redirect()->route('admin.users')->with('success', 'User added successfully!');
        }
        $activeRoles = Role::where('role_status', 1)->get();
        return view('admin.users.addUsers',  compact('activeRoles'));
    }
    function SendUserEmail($user_id){
        $userData = User::findOrFail($user_id);
        $subject = 'Manual Application Testing Tool - User Credentials';
        //return $userData;
        $content = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    .email-container {
                        font-family: 'Lato';
                        background-color: #f4f4f4;
                        padding: 20px;
                        border: 1px solid #ddd;
                    }
                    .email-header {
                        background-color: #007bff;
                        color: white;
                        padding: 10px;
                        text-align: center;
                    }
                    .email-body {
                        margin: 20px 0;
                    }
                    .email-footer {
                        text-align: center;
                        font-size: 12px;
                        color: #777;
                    }
                    .td_class{                        
                        background-color : #78bbff;
                        font-weight:500;
                    }
                    .td_pad{
                        padding:5px;
                    }
                </style>
            </head>
            <body>
                <div class='email-container'>                    
                    <div class='email-body'>
                        <p>Hello $userData->name,</p>
                        <p>Here are your login credentials.Use this credentials to login in Manual Application Testing Tool web application!</p>
                        <table border=1 style='border-collapse: collapse;'>
                        <tr>
                            <td class='td_class td_pad'>Username</td>
                            <td class='td_pad'>$userData->email</td>
                        </tr>
                        
                        <tr>
                            <td class='td_class td_pad'>Password</td>
                            <td class='td_pad'>$userData->dec_pwd</td>
                        </tr>
                        </table>
                        <p>Best regards,<br>Star One Web</p>
                    </div>
                    <div class='email-footer'>
                        <p>Manual Application Testing Tool © 2025.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
        Mail::to($userData->email)->send(new SendMail($subject, $content));
//        return 'Email sent successfully!';
    }
    function EditUser($user_id,Request $request){
        try {
            $userEdit = User::findOrFail($user_id);
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'role_id' => 'required',
                    'name' => 'required|string',
                    'email' => 'required|string',
                    'contact_no' => 'nullable',
                    'DOB' => 'nullable',
                    'DOJ' => 'nullable',
                    'gender' => 'required|in:M,F',
                    'userphoto' => 'nullable|image|mimes:jpeg,png,jpg',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }  
                
                $userEdit->role_id = $request->role_id;
                $userEdit->name = $request->name;
                $userEdit->email = $request->email;
                $userEdit->gender = $request->gender;
                $userEdit->contact_no = $request->contact_no;
                $userEdit->DOB = $request->DOB;
                $userEdit->DOJ = $request->DOJ;
                $userEdit->user_status = $request->has('user_status') && $request->user_status === 'on' ? 1 : 0;

                $userDIr = public_path('images/user_images');
                if ($request->hasFile('user_photo')) {
                    //$oldUserImagePath = public_path('images/' . $request->input('hidden_user_photo'));
                    $oldUserImagePath = str_replace(url('/') . '/images/', '', $request->input('hidden_user_photo'));
                    $oldUserImageFullPath = public_path('images/' . $oldUserImagePath);
                    // Check if the old user photo is not from the default_user_images directory
                    if (!str_contains($oldUserImageFullPath, 'default_user_images') && File::exists($oldUserImageFullPath)) {
                        File::delete($oldUserImageFullPath);
                    }                    
                    //\Log::info('Files received: ' . $request->file('user_photo'));
                    $image = $request->file('user_photo');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move($userDIr, $imageName);
                    $userEdit->user_photo = 'user_images/' . $imageName;
                }

                $userEdit->updated_on = now();
                $userEdit->updated_by =  Auth::id();
                $userEdit->save();
                return redirect()->route('user.users')->with('info', 'User updated successfully!');
            }
            $activeRoles = Role::where('role_status', 1)->get();
            return view('admin.users.editUsers', compact('userEdit','activeRoles'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('user.users')->with('error', 'Invalid User ID');
        }
    }
    function viewUser($user_id){        
        //$userView = User::with(['role'])->findOrFail($user_id);
        $userView = User::with(['role','creator','updater'])->findOrFail($user_id);
        return view('admin.users.viewUser', compact('userView'));
    }
    function DeleteUser(Request $request){
        $ids = $request->input('user_ids');   
        foreach ($ids as $id) {            
            try {
                $decryptedId = Crypt::decrypt($id);
                $user = User::find($decryptedId);
                $user_photo = $user['user_photo'];
                if (strpos($user_photo, 'default_user_images') === false) {
                    $file_path = public_path('images/' .$user_photo);                    
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
                if ($user) {
                    $user->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('user.users')->with('danger', 'Failed to delete some user(s) due to invalid data.');
            }
        } 
        return redirect()->route('user.users')->with('danger', 'Selected user(s) deleted successfully.');
    }

    function projectAssignmentNotifications(Request $request){
        $user = Auth::user();
        $role = $user->role->role_name;
        $session_role_id = $user->role->role_id;
        $sess_user_id = $user->user_id;
        if ($role === 'Administrator') {
            $proj_ass_notification = ProjectAssignment::query()
            ->join('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
            ->join('users as creator', 'creator.user_id', '=', 'project_assignment.created_by')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name',
                        'creator.name as creator_name'
                    )->get();
        }else{
            $proj_ass_notification = ProjectAssignment::query()
            ->where('project_assignment.role_id', $session_role_id)
            ->where('project_assignment.user_id', $sess_user_id)
            ->where('notification_seen',0)
            ->join('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
            ->join('users as creator', 'creator.user_id', '=', 'project_assignment.created_by')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name',
                        'creator.name as creator_name'
                    )->get();
        }
        return view('common_views.notifications',compact('proj_ass_notification'));
    }
    function NotificationSign(){
        $user = Auth::user();
        $role = $user->role->role_name;
        $session_role_id = $user->role->role_id;
        $sess_user_id = $user->user_id;
        if ($role === 'Administrator') {
            $proj_ass_notification = ProjectAssignment::query()
            ->where('notification_seen',0)
            ->join('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
            ->join('users as creator', 'creator.user_id', '=', 'project_assignment.created_by')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name',
                        'creator.name as creator_name'
                    )->get();
        }else{
            $proj_ass_notification = ProjectAssignment::query()
            ->where('project_assignment.role_id', $session_role_id)
            ->where('project_assignment.user_id', $sess_user_id)
            ->where('notification_seen',0)
            ->join('users', 'users.user_id', '=', 'project_assignment.user_id')
            ->join('roles', 'roles.role_id', '=', 'project_assignment.role_id')
            ->join('projects', 'projects.project_id', '=', 'project_assignment.project_id')
            ->join('project_modules', 'project_modules.project_module_id', '=', 'project_assignment.project_module_id')
            ->join('users as creator', 'creator.user_id', '=', 'project_assignment.created_by')
                    ->select(
                        'project_assignment.*',
                        'users.name as name',
                        'roles.role_name as role_name',
                        'projects.project_name as project_name',
                        'project_modules.module_name as module_name',
                        'creator.name as creator_name'
                    )->get();
        }
        $notification_count = count($proj_ass_notification);
        return response()->json(['notification_count'=>$notification_count,'proj_ass_notification'=>$proj_ass_notification,'role'=>$role]);
    }
    function SeenNotification(Request $request){
        /*try {
            $project_assignment_id = $request->input('project_assignment_id');  
            $NotifyUpdate = ProjectAssignment::findOrFail($project_assignment_id);
            $NotifyUpdate->notification_seen=1;
            $NotifyUpdate->updated_on = now();
            $NotifyUpdate->updated_on = now();
            $NotifyUpdate->updated_by = 'Admin';
            $NotifyUpdate->save();
            return response()->json(['response'=>1]);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('notifications')->with('error', 'Invalid ID');
        }*/
        try {
            // Validate the input
            $request->validate([
                'project_assignment_id' => 'required|integer',
            ]);
    
            // Get the project_assignment_id from the request
            $project_assignment_id = $request->input("project_assignment_id");
    
            // Find the ProjectAssignment record or throw a ModelNotFoundException
            $NotifyUpdate = ProjectAssignment::findOrFail($project_assignment_id);
    
            // Update the notification_seen status and other fields
            $NotifyUpdate->notification_seen = 1;
            $NotifyUpdate->notification_seen_on = now();
            $NotifyUpdate->save();
    
            // Return a success response
            return response()->json(['response' => 1]);
        } catch (ModelNotFoundException $e) {
            // Handle the case where the ProjectAssignment record is not found
            return response()->json(['error' => 'Project assignment not found'], 404);
        } catch (\Exception $e) {
            // Handle any other unexpected errors
            \Log::error('Error in SeenNotification: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while updating the notification'], 500);
        }
    }
}
