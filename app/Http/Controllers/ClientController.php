<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;


use App\Models\Client;
use App\Models\RolePermission;

class ClientController extends Controller{
    function Clients(Request $request){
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
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            $can_add = $can_edit = $can_delete = $can_view = false;
        }
        if ($request->has('client_search_data')) {
            /*$clients = Client::where('client_name', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('company_name', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('email', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('contact_no', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('created_by', 'like', '%' . $request->client_search_data . '%')
            ->paginate(3);*/
            $clients = Client::with('creator', 'updater')->where('client_name', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('company_name', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('email', 'like', '%' . $request->client_search_data . '%')
            ->orwhere('contact_no', 'like', '%' . $request->client_search_data . '%')
            ->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->client_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->client_search_data . '%');
            })->paginate(10);
        }else{
            //$clients = Client::paginate(3);
            $clients = Client::with('creator', 'updater')->paginate(10);
        }
        $totalClients = $clients->total();
        if ($request->ajax()) {
            $clients->getCollection()->transform(function ($client) {
                $client->encrypted_id = Crypt::encrypt($client->client_id);
                return $client;
            });

            return response()->json([
                'clients' => $clients,
                'totalClients' => $totalClients,
                'pagination' => (string) $clients->appends(['client_search_data' => $request->client_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.clients.clients', compact('clients', 'totalClients'));
    }
    function AddClient(Request $request){
        if ($request->isMethod('post')) {
            //$input = $request->all();                
            //dd($input);die;
            $validator = Validator::make($request->all(), [
                'company_name' => 'required|string',
                'client_name' => 'required|string',
                'email' => 'required',
                'contact_no' => 'required|numeric',
                'company_logo' => 'nullable|image|mimes:jpeg,png,jpg',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }            

            $client = new Client();
            $client->company_name = $request->company_name;
            $client->client_name = $request->client_name;
            $client->email = $request->email;
            $client->contact_no = $request->contact_no;
            $client->client_status = $request->has('client_status') && $request->client_status === 'on' ? 1 : 0;
            

            $clientDIr = public_path('images/client_images');
            if (!File::exists($clientDIr)) {
                Log::info('Creating main directory: ' . $clientDIr);
                File::makeDirectory($clientDIr, 0755, true);                
            }
            if ($request->hasFile('company_logo')) {
                Log::info('Files received: ' . $request->file('company_logo'));
                $image = $request->file('company_logo');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move($clientDIr, $imageName);
                $client->company_logo = 'client_images/' . $imageName;
            }else {
                Log::info('Upload default company logo image.');
                $defaultImagePath = 'default_user_images/no-logo-1.jpg';
                $client->company_logo = $defaultImagePath;
            }

            $client->created_on = now();
            $client->created_by = Auth::id();
            $client->save();

            // Redirect with a success message
            return redirect()->route('client.clients')->with('success', 'Client added successfully!');
        }
        return view('admin.clients.addClients');
    }
    function EditClient($client_id,Request $request){
        try {
            $decryptedId = Crypt::decrypt($client_id);  
            $clientEdit = Client::findOrFail($decryptedId);
            //$clientEdit = Client::findOrFail($client_id);

            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'company_name' => 'required|string',
                    'client_name' => 'required|string',
                    'email' => 'required',
                    'contact_no' => 'required|numeric',
                    'company_logo' => 'nullable|image|mimes:jpeg,png,jpg',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }

                $clientEdit->company_name = $request->company_name;
                $clientEdit->client_name = $request->client_name;
                $clientEdit->email = $request->email;
                $clientEdit->contact_no = $request->contact_no;
                $clientEdit->client_status = $request->has('client_status') && $request->client_status === 'on' ? 1 : 0;

                $clientDIr = public_path('images/client_images');
                if ($request->hasFile('company_logo')) {
                    //$oldUserImagePath = public_path('images/' . $request->input('hidden_company_logo'));
                    $oldUserImagePath = str_replace(url('/') . '/images/', '', $request->input('hidden_company_logo'));
                    $oldUserImageFullPath = public_path('images/' . $oldUserImagePath);
                    // Check if the old user photo is not from the default_user_images directory
                    if (!str_contains($oldUserImageFullPath, 'default_user_images') && File::exists($oldUserImageFullPath)) {
                        File::delete($oldUserImageFullPath);
                    }                    
                    Log::info('Files received: ' . $request->file('company_logo'));
                    $image = $request->file('company_logo');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move($clientDIr, $imageName);
                    $clientEdit->company_logo = 'client_images/' . $imageName;
                }
                $clientEdit->updated_on = now();
                $clientEdit->updated_by = Auth::id();
                $clientEdit->save();
                return redirect()->route('client.clients')->with('info', 'Client updated successfully!');
            }
            return view('admin.clients.editClients', compact('clientEdit'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('client.clients')->with('error', 'Invalid Client ID');
        }
    }
    function ViewClient($client_id){
        //$clientView = Client::findOrFail($client_id);
        $decryptedId = Crypt::decrypt($client_id);  
        $clientView = Client::with('creator', 'updater')->findOrFail($decryptedId);
//        $clientView = Client::with('creator', 'updater')->findOrFail($client_id);
        return view('admin.clients.viewClients', compact('clientView'));
    }
    function DeleteClient(Request $request){
        $ids = $request->input('client_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $client = Client::find($decryptedId);
                $company_logo = $client['company_logo'];
                if (strpos($company_logo, 'default_user_images') === false) {
                    $file_path = public_path('images/' .$company_logo);                    
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }

                if ($client) {
                    $client->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('client.clients')->with('danger', 'Failed to delete some client(s) due to invalid data.');
            }
        } 
        return redirect()->route('client.clients')->with('danger', 'Selected client(s) deleted successfully.');
    }
}
