<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

use App\Models\Menu;
use App\Models\Menulabel;
use App\Models\Submenu;
use App\Models\Role;
use App\Models\RolePermission;

class MenusController extends Controller{
    function MenuLabels(Request $request){          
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

        if ($request->has('menulabel_search_data')) { 
            /*$menuslabels = Menulabel::where('menu_label', 'like', '%' . $request->menulabel_search_data . '%')->orwhere('created_by', 'like', '%'.$request->menulabel_search_data . '%')->paginate(3);*/
            /*$menuslabels = Menulabel::withCount('menus')->where('menu_label', 'like', '%' . $request->menulabel_search_data . '%')->orWhere('created_by', 'like', '%' . $request->menulabel_search_data . '%')->paginate(3);*/ // last commented //
            $menuslabels = Menulabel::withCount('menus')->with('creator', 'updater')->where('menu_label', 'like', '%' . $request->menulabel_search_data . '%')->orwhereHas('creator',function ($query) use ($request){
                $query->where('name', 'like', '%' . $request->menulabel_search_data . '%');
            })->orWhereHas('updater', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->menulabel_search_data . '%');
            })->paginate(10);
        }else{ 
            //$menuslabels = Menulabel::paginate(3);
            //$menuslabels = Menulabel::withCount('menus')->paginate(3); // last commented //
            $menuslabels = Menulabel::withCount('menus')->with('creator', 'updater')->paginate(10);
        }
        $totalMenulabels = $menuslabels->total();

        //$menulabels_menu_exist = Menulabel::with('menus')->get();
        // Load menus relationship
        $menuslabels->load('menus');
        $menuCount = Menu::count();

        if ($request->ajax()) {
            $menuslabels->getCollection()->transform(function ($menulbl) {
                $menulbl->encrypted_id = Crypt::encrypt($menulbl->menu_label_id);
                return $menulbl;
            });

            return response()->json([
                'menuslabels' => $menuslabels,
                'totalMenulabels' => $totalMenulabels,
                'pagination' => (string) $menuslabels->appends(['menulabel_search_data' => $request->menulabel_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.menus.menulabels', compact('menuslabels', 'totalMenulabels','menuCount'));
    }
    function AddMenuLabel(Request $request){
        $validator = Validator::make($request->all(), [
            'menu_label' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $menulabels = new Menulabel();
        $menulabels->menu_label = $request->menu_label;
        $menulabels->created_on = now();
        $menulabels->created_by = Auth::id();
        $menulabels->save();
        // Redirect with a success message
        return redirect()->route('menulabel.menulabels')->with('success', 'Menu Lable added successfully!');
    }
    function EditMenuLabel($menu_label_id,Request $request){       
        try {
            $menuLabelIDEdit = Menulabel::findOrFail($menu_label_id);
            if ($request->isMethod('post')) {
                //$input = $request->all();                
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'MenuLabel' => 'required|string',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                $menuLabelIDEdit->menu_label = $request->MenuLabel;                
                $menuLabelIDEdit->updated_on = now();
                $menuLabelIDEdit->updated_by = Auth::id();
                $menuLabelIDEdit->save();
                //return redirect()->route('admin.menulabels')->with('info', 'Menu Label updated successfully!');
                return response()->json(['info' => 'Menu Label updated successfully!']);
            }
            //$menuLabelData = Menulabel::find($menu_label_id);
            $menuLabelData = Menulabel::select('menu_label_id','menu_label')->where('menu_label_id',$menu_label_id)->first();;
            return response()->json($menuLabelData);
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('menulabel.menulabels')->with('error', 'Invalid Menu Label ID');
        }
    }
    /*function DeleteMenuLabel(Request $request){
        $ids = $request->input('menu_label_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                // Delete related menus first
                Menu::where('menu_label_id', $decryptedId)->delete();
                $menulbls = Menulabel::find($decryptedId);
                if ($menulbls) {
                    $menulbls->delete();
                }                
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('admin.menulabels')->with('danger', 'Failed to delete some menu label(s) due to invalid data.');
            }
        } 
        return redirect()->route('admin.menulabels')->with('danger', 'Selected menu label(s) deleted successfully.');
    }*/
    function DeleteMenuLabel(Request $request) {
        $ids = $request->input('menu_label_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
    
                // Check for related menus
                $menus = Menu::where('menu_label_id', $decryptedId)->get();
                if ($menus->isNotEmpty()) {
                    foreach ($menus as $menu) {
                        // Check for related submenus
                        $submenus = Submenu::where('menu_id', $menu->menu_id)->get();
                        if ($submenus->isNotEmpty()) {
                            // Delete related submenus
                            Submenu::where('menu_id', $menu->menu_id)->delete();
                        }
                        // Delete the menu
                        $menu->delete();
                    }
                }
    
                // Delete the menu label
                $menulbls = Menulabel::find($decryptedId);
                if ($menulbls) {
                    $menulbls->delete();
                }                
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('menulabel.menulabels')->with('danger', 'Failed to delete some menu label(s) due to invalid data.');
            }
        }
        return redirect()->route('menulabel.menulabels')->with('danger', 'Menu label(s) deleted successfully.');
    }
    // MENU //    
    function Menus_xx(Request $request) {
        $query = Menu::with(['menulabel', 'submenus'])
                     ->orderBy('menu_label_id', 'asc')
                     ->orderBy('menu_order', 'asc');    
        /*if ($request->has('menu_search_data')) {
            $search = $request->menu_search_data;
            $query->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q) use ($search) {
                      $q->where('menu_label', 'like', '%' . $search . '%');
                  });
        }    */
        $search = $request->menu_search_data;
        if ($request->has('menu_search_data')) {            
            $query->where(function($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q) use ($search) {
                      $q->where('menu_label', 'like', '%' . $search . '%');
                  });
            });
        }
        $menus = $query->paginate(6);
        $totalMenus = $menus->total();
        $submenuCount = Submenu::count();   

        // Group menus by menulabel to avoid duplicates
        //$groupedMenus = $menus->groupBy('menu_label_id');
        
        // Fetch menulabels with their associated menus
        /*$menulabels = Menulabel::with(['menus' => function($query) use ($search) {
            if ($search) {
                $query->where('menu_title', 'like', '%' . $search . '%')
                    ->orWhere('menu_icon', 'like', '%' . $search . '%')
                    ->orWhere('created_by', 'like', '%' . $search . '%');
            }
        }, 'menus.submenus'])->orderBy('menu_label_id', 'asc')->get();*/


        if ($request->ajax()) {
            $menus->getCollection()->transform(function ($menu) {
                $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                return $menu;
            });    

            // Fetch menulabels with their associated menus
            /*$menulabels = Menulabel::with(['menus' => function($query) use ($search) {
                if ($search) {
                    $query->where('menu_title', 'like', '%' . $search . '%')
                        ->orWhere('menu_icon', 'like', '%' . $search . '%')
                        ->orWhere('created_by', 'like', '%' . $search . '%');
                }
            }, 'menus.submenus'])->orderBy('menu_label_id', 'asc')->get();
            // Group menus by menulabel to avoid duplicates
            $groupedMenus = $menus->groupBy('menu_label_id');*/
            return response()->json([
                'menus' => $menus,
                'totalMenus' => $totalMenus,
                'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
                //'menulabels' => $menulabels,
                //'groupedMenus' => $groupedMenus
            ]);
        }    
        // Fetch menulabels with their associated menus
        //$menulabels = Menulabel::with(['menus.submenus'])->orderBy('menu_label_id', 'asc')->get();
        return view('admin.menus.menus', compact('menus', 'totalMenus','submenuCount'));
    }
    public function Menus_yy(Request $request) {
        /*$query = Menu::with(['menulabel', 'submenus'])
                     ->orderBy('menu_label_id', 'asc')
                     ->orderBy('menu_order', 'asc');
    
        $search = $request->menu_search_data;
        if ($request->has('menu_search_data')) {            
            $query->where(function($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q) use ($search) {
                      $q->where('menu_label', 'like', '%' . $search . '%');
                  });
            });
        }    */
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

        $query = MenuLabel::with(['menus.submenus'])
                      ->orderBy('menu_label_id', 'asc');

        $search = $request->menu_search_data;
        if ($request->has('menu_search_data')) {
            $query->where(function($q) use ($search) {
                $q->where('menu_label', 'like', '%' . $search . '%')
                ->orWhereHas('menus', function($q) use ($search) {
                    $q->where('menu_title', 'like', '%' . $search . '%')
                        ->orWhere('menu_icon', 'like', '%' . $search . '%')
                        ->orWhere('created_by', 'like', '%' . $search . '%');
                });
            });
        }
        //$menus = $query->paginate(20);
        //$totalMenus = $menus->total();
        $menuLabels = $query->paginate(20);

        // Filter the results based on the search criteria
    if ($request->has('menu_search_data')) {
        $menuLabels->getCollection()->transform(function ($menuLabel) use ($search) {
            $menuLabel->menus = $menuLabel->menus->filter(function ($menu) use ($search) {
                return str_contains($menu->menu_title, $search) ||
                       str_contains($menu->menu_icon, $search) ||
                       str_contains($menu->created_by, $search);
            });
            return $menuLabel->menus->isNotEmpty() ? $menuLabel : null;
            return $menuLabel;
        })->filter();;
    }
    
        $totalMenus = Menu::count();        
        $submenuCount = Submenu::count();

        //$groupedMenus = $menus->groupBy('menu_label_id');    
        if ($request->ajax()) {
            /*$menus->getCollection()->transform(function ($menu) {
                $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                return $menu;
            }); */
            $menuLabels->getCollection()->transform(function ($menuLabel) {
                $menuLabel->menus->each(function ($menu) {
                    $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                });
                return $menuLabel;
            });   
            return response()->json([
                //'menus' => $menus,
                'menuLabels' => $menuLabels,
                'totalMenus' => $totalMenus,
                //'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
                'pagination' => (string) $menuLabels->appends(['menu_search_data' => $request->menu_search_data])->links(),
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
                //'groupedMenus' => $groupedMenus
            ]);
        }    
        //return view('admin.menus.menus', compact('menus', 'totalMenus', 'submenuCount', 'groupedMenus'));
        return view('admin.menus.menus', compact('menuLabels', 'totalMenus', 'submenuCount'));
    }
    public function Menus_xxlast(Request $request) {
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
        /*$query = Menu::with(['menulabel', 'submenus'])
                     ->orderBy('menu_label_id', 'asc')
                     ->orderBy('menu_order', 'asc');*/
        /*$query = Menulabel::leftJoin('menus', 'menulabels.menu_label_id', '=', 'menus.menu_label_id')
                     ->with(['submenus'])
                     ->orderBy('menulabels.menu_label_id', 'asc')
                     ->orderBy('menus.menu_order', 'asc')
                     ->select('menulabels.*', 'menus.*');     */
        $menulabels = Menulabel::all();
        /*$query = Menulabel::leftJoin('menus', 'menulabels.menu_label_id', '=', 'menus.menu_label_id')
                     ->with(['menus.submenus'])
                     ->orderBy('menulabels.menu_label_id', 'asc')
                     ->orderBy('menus.menu_order', 'asc')
                     ->select('menulabels.*', 'menus.*');  
        if ($request->has('menu_search_data')) {
            $query->where(function($q) use ($search) {
                $q->where('menus.menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menus.menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('menus.created_by', 'like', '%' . $search . '%')
                  ->orWhere('menulabels.menu_label', 'like', '%' . $search . '%');
            });
        }  */
        $query = Menu::with(['menulabel', 'submenus'])
                     ->orderBy('menu_label_id', 'asc')
                     ->orderBy('menu_order', 'asc');      
    
        $search = $request->menu_search_data;
        /*if ($request->has('menu_search_data')) {
            $query->where(function($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q) use ($search) {
                      $q->where('menu_label', 'like', '%' . $search . '%');
                  });
            });
        }*/
        if ($request->has('menu_search_data')) {
            $query->where(function($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q2) use ($search) {
                      $q2->where('menu_label', 'like', '%' . $search . '%');
                  });
            });
        }
        /*if ($request->has('menu_search_data')) {            
            $query->where(function($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                  ->orWhere('menu_icon', 'like', '%' . $search . '%')
                  ->orWhere('created_by', 'like', '%' . $search . '%')
                  ->orWhereHas('menulabel', function($q) use ($search) {
                      $q->where('menu_label', 'like', '%' . $search . '%');
                  });
            });
        }  */
           
        $menus = $query->paginate(20);
        //echo "<pre>";print_r($menus); echo "</pre>";
        $totalMenus = $menus->total();
        $submenuCount = Submenu::count();
        $groupedMenus = $menus->groupBy('menu_label_id');    
        if ($request->ajax()) {
            $menus->getCollection()->transform(function ($menu) {
                $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                return $menu;
            });    
            return response()->json([
                'menus' => $menus,
                'totalMenus' => $totalMenus,
                'submenuCount' => $submenuCount,
                'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
                'groupedMenus' => $groupedMenus,
                'menulabels' => $menulabels,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }    
        
        return view('admin.menus.menus', compact('menus', 'totalMenus', 'submenuCount', 'groupedMenus', 'menulabels'));
    }    
    public function Menus_today1(Request $request){
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];

        // Permission check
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

        // Base query for menus
        $query = Menu::with(['menulabel', 'submenus'])
            ->orderBy('menu_label_id', 'asc')
            ->orderBy('menu_order', 'asc');

        $search = $request->menu_search_data;

        // If there's a search, filter menus
        if ($request->has('menu_search_data') && !empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                ->orWhere('menu_icon', 'like', '%' . $search . '%')
                ->orWhere('created_by', 'like', '%' . $search . '%')
                ->orWhereHas('menulabel', function ($q2) use ($search) {
                    $q2->where('menu_label', 'like', '%' . $search . '%');
                });
            });
        }

        $menus = $query->paginate(20);
        $totalMenus = $menus->total();
        $submenuCount = Submenu::count();
        $menuLabelIds = $menus->pluck('menu_label_id')->unique();
        // Fetch menulabels based on search criteria
        if ($request->has('menu_search_data') && !empty($search)) {
            // When searching, only include menulabels that match or have matching menus
            
            $menulabels = Menulabel::whereIn('menu_label_id', $menuLabelIds)
                ->orWhere('menu_label', 'like', '%' . $search . '%')
                ->get();
        } else {
            // When no search, fetch all menulabels (including those without menus)
            $menulabels = Menulabel::all();
        }

        $groupedMenus = $menus->groupBy('menu_label_id');

        if ($request->ajax()) {
            $menus->getCollection()->transform(function ($menu) {
                $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                return $menu;
            });

            return response()->json([
                'menus' => $menus,
                'totalMenus' => $totalMenus,
                'submenuCount' => $submenuCount,
                'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
                'groupedMenus' => $groupedMenus,
                'menulabels' => $menulabels,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }

        return view('admin.menus.menus', compact('menus', 'totalMenus', 'submenuCount', 'groupedMenus', 'menulabels'));
    }
    public function Menus_today2(Request $request){
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];

        // Permission check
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
        // Base query for menus
        $query = Menu::with(['menulabel', 'submenus'])
            ->orderBy('menu_label_id', 'asc')
            ->orderBy('menu_order', 'asc');

        $search = $request->menu_search_data;

        // If there's a search, filter menus
        if ($request->has('menu_search_data') && !empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('menu_title', 'like', '%' . $search . '%')
                    ->orWhere('menu_icon', 'like', '%' . $search . '%')
                    ->orWhere('created_by', 'like', '%' . $search . '%')
                    ->orWhereHas('menulabel', function ($q2) use ($search) {
                        $q2->where('menu_label', 'like', '%' . $search . '%');
                    });
            });
        }
        // Fetch all menus (no pagination yet)
        $allMenus = $query->get();
        $totalMenus = $allMenus->count();
        $submenuCount = Submenu::count();
        // Group menus by menu_label_id
        $groupedMenus = $allMenus->groupBy('menu_label_id');

        // Fetch all menulabels
        $menulabels = Menulabel::all();

        // Manual pagination
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;

        $flattenedMenus = collect();
        foreach ($menulabels as $label) {
            if (isset($groupedMenus[$label->menu_label_id])) {
                foreach ($groupedMenus[$label->menu_label_id] as $menu) {
                    $flattenedMenus->push([
                        'menu' => $menu,
                        'menu_label_id' => $label->menu_label_id,
                        'menu_label' => $label->menu_label,
                    ]);
                }
            } else {
                // Include menulabels with no menus
                $flattenedMenus->push([
                    'menu' => null,
                    'menu_label_id' => $label->menu_label_id,
                    'menu_label' => $label->menu_label,
                ]);
            }
        }

    // Apply pagination to the flattened collection
    $paginatedMenus = $flattenedMenus->slice($offset, $perPage);
    $total = $flattenedMenus->count();
    $menusPaginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $paginatedMenus,
        $total,
        $perPage,
        $currentPage,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    // Rebuild groupedMenus for the current page
    $currentGroupedMenus = [];
    foreach ($paginatedMenus as $item) {
        if ($item['menu']) {
            $currentGroupedMenus[$item['menu_label_id']][] = $item['menu'];
        }
    }

    if ($request->ajax()) {
        $menusPaginator->getCollection()->transform(function ($item) {
            if ($item['menu']) {
                $item['menu']->encrypted_id = Crypt::encrypt($item['menu']->menu_id);
            }
            return $item;
        });

        return response()->json([
            'menus' => $menusPaginator,
            'totalMenus' => $totalMenus,
            'submenuCount' => $submenuCount,
            'pagination' => (string) $menusPaginator->appends(['menu_search_data' => $request->menu_search_data])->links(),
            'groupedMenus' => $currentGroupedMenus,
            'menulabels' => $menulabels,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }
    //$menus = $menusPaginator;
    return view('admin.menus.menus', compact('menus' , 'totalMenus', 'submenuCount', 'groupedMenus', 'menulabels'));
    //return view('admin.menus.menus', compact(array('menus'=>$menusPaginator , 'totalMenus', 'submenuCount', 'groupedMenus'=> $currentGroupedMenus, 'menulabels')));
}
public function Menus_aajnulast(Request $request){
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];

    // Permission check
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

    // Base query for menus
    $query = Menu::with(['menulabel', 'submenus'])
        ->orderBy('menu_label_id', 'asc')
        ->orderBy('menu_order', 'asc');

    $search = $request->menu_search_data;

    // If there's a search, filter menus
    if ($request->has('menu_search_data') && !empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('menu_title', 'like', '%' . $search . '%')
                ->orWhere('menu_icon', 'like', '%' . $search . '%')
                ->orWhere('created_by', 'like', '%' . $search . '%')
                ->orWhereHas('menulabel', function ($q2) use ($search) {
                    $q2->where('menu_label', 'like', '%' . $search . '%');
                });
        });
    }

    // Fetch all menus (no pagination yet)
    $allMenus = $query->get();
    $totalMenus = $allMenus->count();
    $submenuCount = Submenu::count();
    // Group menus by menu_label_id
    $groupedMenus = $allMenus->groupBy('menu_label_id');

    // Fetch all menulabels
    $menulabels = Menulabel::all();

    // Manual pagination
    $perPage = 5;
    $currentPage = $request->input('page', 1);
    $offset = ($currentPage - 1) * $perPage;

    $flattenedMenus = collect();
    foreach ($menulabels as $label) {
        if (isset($groupedMenus[$label->menu_label_id])) {
            foreach ($groupedMenus[$label->menu_label_id] as $menu) {
                $flattenedMenus->push([
                    'menu' => $menu,
                    'menu_label_id' => $label->menu_label_id,
                    'menu_label' => $label->menu_label,
                ]);
            }
        } else {
            // Include menulabels with no menus
            $flattenedMenus->push([
                'menu' => null,
                'menu_label_id' => $label->menu_label_id,
                'menu_label' => $label->menu_label,
            ]);
        }
    }

    // Apply pagination to the flattened collection
    $paginatedMenus = $flattenedMenus->slice($offset, $perPage);
    $total = $flattenedMenus->count();
    $menusPaginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $paginatedMenus,
        $total,
        $perPage,
        $currentPage,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    // Rebuild groupedMenus for the current page
    $currentGroupedMenus = [];
    foreach ($paginatedMenus as $item) {
        if ($item['menu']) {
            $currentGroupedMenus[$item['menu_label_id']][] = $item['menu'];
        }
    }

    if ($request->ajax()) {
        /*$menusPaginator->getCollection()->transform(function ($item) {
            if ($item['menu']) {
                $item['menu']->encrypted_id = Crypt::encrypt($item['menu']->menu_id);
            }
            return $item;
        });*/
        $menusPaginator->getCollection()->transform(function ($item) {
            if ($item['menu']) {
                $item['menu']->encrypted_id = Crypt::encrypt($item['menu']->menu_id);
            }
            return $item;
        });

        return response()->json([
            'menusPaginator' => $menusPaginator->items(),
            'menus' => $menusPaginator->items(),
            'totalMenus' => $totalMenus,
            'submenuCount' => $submenuCount,
            'pagination' => (string) $menusPaginator->appends(['menu_search_data' => $request->menu_search_data])->links(),
            'groupedMenus' => $currentGroupedMenus,
            'menulabels' => $menulabels,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    // For non-AJAX requests, use $menusPaginator instead of $menus
    return view('admin.menus.menus', compact('menusPaginator', 'totalMenus', 'submenuCount', 'groupedMenus', 'menulabels'));
}
    public function Menus_aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa(Request $request){
        $clicked_menu = $request->input('clicked_menu');        
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        if ($clicked_submenu !== 'NULL') {
            $query_rolepermission->where('sub_menu_id', $clicked_submenu);
        }
        $permission = $query_rolepermission->first();        
        if ($permission) {
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            $can_add = $can_edit = $can_delete = $can_view = false;
        }
        $developer_role_id = Role::where('role_name','Developer')->pluck('role_id');
        $role_id_developer = $developer_role_id->first();
        $tester_role_id = Role::where('role_name','Tester')->pluck('role_id');
        $role_id_tester = $tester_role_id->first();

        $search = $request->menu_search_data;
        $menulabels = Menulabel::all();

        $menus = Menulabel::when($search, function ($query, $search) {
            $query->where('menu_label', 'like', "%{$search}%")
                ->orWhereHas('menus', function ($query) use ($search) {
                    $query->where('menu_title', 'like', "%{$search}%")
                    ->orWhere('menu_icon', 'like', '%' . $search . '%')
                    ->orWhere('created_by', 'like', '%' . $search . '%');
                });
        })->with(['menus' => function ($query) use ($role_id_developer, $role_id_tester, $search) {
            $query->when($search, function ($query, $search) {
                    // Only apply module name search if the search term is not a project name
                    if (!Menulabel::where('menu_label', 'like', "%{$search}%")->exists()) {
                        $query->where('menu_title', 'like', "%{$search}%")
                        ->orWhere('menu_icon', 'like', '%' . $search . '%')
                    ->orWhere('created_by', 'like', '%' . $search . '%');
                    }
                });
        }]);
   //     $allMenus = $menus->get();
 //   $totalMenus = $allMenus->count();
  //  $submenuCount = Submenu::count();
  //      $menus = $menus->paginate(5);
        //echo "<pre>";print_r($menus);echo "</pre>";
       // $totalMenus = $menus->total();
       // $submenuCount = Submenu::count();

       $menus = $menus->paginate(5);
        $totalMenus = $menus->total();
        $submenuCount = Submenu::count();

        if ($request->ajax()) {
            $menus->getCollection()->transform(function ($menu) {
                $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
                return $menu;
            });
            return response()->json([                
                'menus' => $menus,
                'totalMenus' => $totalMenus,
                'menulabels' => $menulabels,
                'submenuCount' => $submenuCount,
                'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
                'role_id_developer' => $role_id_developer,
                'role_id_tester' => $role_id_tester,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
            
        }
        $jsonresp= response()->json([
            'menus' => $menus,
            'totalMenus' => $totalMenus,
            'menulabels' => $menulabels,
            'submenuCount' => $submenuCount,
            'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
        echo "<pre> jsonresp :: ";print_r($jsonresp);echo "</pre>";
 //       return view('admin.menus.menus', compact('menus','role_id_developer','role_id_tester','totalMenus','menulabels','submenuCount'));
}
public function Menus_bbbbbbbbbbbbbbbb(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name','Developer')->pluck('role_id');
	$role_id_developer = $developer_role_id->first();
	$tester_role_id = Role::where('role_name','Tester')->pluck('role_id');
	$role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 5;

    // Query for menus, not menulabels
    $menuQuery = Menu::with('menulabel');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');

    $totalMenus = $menuQuery->count();
    $menus = $menuQuery->paginate($perPage);

    // Group all menus by menulabel for display purposes
    $allMenus = $search ? $menuQuery->get() : Menu::all();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    $menusPaginator = $menus->items();

    if ($request->ajax()) {
        foreach ($menusPaginator as $menu) {
            $menu->encrypted_id = Crypt::encrypt($menu->menu_id);
        }
        return response()->json([
            'menus' => $menus, // Paginated menus for Blade compatibility
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $menusPaginator,
            //'pagination' => $menus->appends(['menu_search_data' => $search])->links()->toHtml(),
            'pagination' => (string) $menus->appends(['menu_search_data' => $request->menu_search_data])->links(),
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    return view('admin.menus.menus', compact('menus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester'));
}
public function Menus_aa_perfect_Che(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name','Developer')->pluck('role_id');
	$role_id_developer = $developer_role_id->first();
	$tester_role_id = Role::where('role_name','Tester')->pluck('role_id');
	$role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 10;

    // Query for menus with menulabel relationship
    $menuQuery = Menu::with('menulabel');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');

    $totalMenus = $menuQuery->count();
    $menus = $menuQuery->paginate($perPage);

    // Group all menus by menulabel for display purposes
    $allMenus = $search ? $menuQuery->get() : Menu::all();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Flatten menusPaginator with menulabel data
    $menusPaginator = array_map(function ($menu) {
        return [
            'menu_label_id' => $menu->menu_label_id,
            'menu_label' => $menu->menulabel->menu_label,
            'menu' => [
                'encrypted_id' => Crypt::encrypt($menu->menu_id),
                'menu_title' => $menu->menu_title,
                'menu_icon' => $menu->menu_icon,
                'menu_order' => $menu->menu_order,
                'publish_menu' => $menu->publish_menu,
                'only_admin_menu' => $menu->only_admin_menu,
                'created_by' => $menu->created_by,
                'created_on' => $menu->created_on,
                'updated_by' => $menu->updated_by,
                'updated_on' => $menu->updated_on,
            ]
        ];
    }, $menus->items());

    if ($request->ajax()) {
        return response()->json([
            'menus' => $menus, // Paginated menus for Blade compatibility
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $menusPaginator,
            'pagination' => $menus->appends(['menu_search_data' => $search])->links()->toHtml(),
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    return view('admin.menus.menus', compact('menus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester'));
}
public function Menus_hina(Request $request){
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name','Developer')->pluck('role_id');
	$role_id_developer = $developer_role_id->first();
	$tester_role_id = Role::where('role_name','Tester')->pluck('role_id');
	$role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 5;

    // Query for menus with menulabel relationship
    $menuQuery = Menu::with('menulabel','creator', 'updater');
    $matchingLabels = collect();
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
        $matchingLabels = Menulabel::where('menu_label', 'like', "%{$search}%")
            ->whereDoesntHave('menus')
            ->get()
            ->keyBy('menu_label_id');
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');

    $totalMenus = $menuQuery->count();
    $menus = $menuQuery->paginate($perPage);

    // Get all menulabels and their menus
    $allMenulabels = Menulabel::orderBy('menu_label_id')->get()->keyBy('menu_label_id');
    $allMenus = $search ? $menuQuery->get() : Menu::all();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    //echo "<pre>";print_r($allMenulabels);echo "</pre>";
    // Add empty menulabels to groupedMenus
    foreach ($allMenulabels as $labelId => $menulabel) {
        if (!isset($groupedMenus[$labelId])) {
            $groupedMenus[$labelId] = [];
        }
    }
    //echo "<pre>";print_r($groupedMenus);echo "</pre>";
    // Build menusPaginator with all menulabels in the pagination range
    $menusPaginator = [];
    if ($search) {
        // For search, use only matching menus and empty labels
        $menusPaginator = array_map(function ($menu) {
            return [
                'menu_label_id' => $menu->menu_label_id,
                'menu_label' => $menu->menulabel->menu_label,
                'menu' => [
                    'encrypted_id' => Crypt::encrypt($menu->menu_id),
                    'menu_title' => $menu->menu_title,
                    'menu_icon' => $menu->menu_icon,
                    'menu_order' => $menu->menu_order,
                    'publish_menu' => $menu->publish_menu,
                    'only_admin_menu' => $menu->only_admin_menu,
                    'created_by' => $menu->created_by,
                    'created_on' => $menu->created_on,
                    'updated_by' => $menu->updated_by,
                    'updated_on' => $menu->updated_on,
                ]
            ];
        }, $menus->items());

        foreach ($matchingLabels as $labelId => $menulabel) {
            if (!collect($menusPaginator)->contains('menu_label_id', $labelId)) {
                $menusPaginator[] = [
                    'menu_label_id' => $labelId,
                    'menu_label' => $menulabel->menu_label,
                    'menu' => null
                ];
            }
        }
        $totalMenus = count($menusPaginator); // Reflects items on this page
    } else {
        // Without search, include all menulabels in sequence
        $allLabelIds = $allMenulabels->keys()->all();
        $start = ($request->input('page', 1) - 1) * $perPage;
        $end = $start + $perPage;

        $menuItems = $menus->items();
        $menuIndex = 0;
        $itemsAdded = 0;

        foreach ($allLabelIds as $labelId) {
            $menusForLabel = $groupedMenus[$labelId] ?? [];
            $labelName = $allMenulabels[$labelId]->menu_label;

            // If no menus, add the label if within range
            if (empty($menusForLabel)) {
                if ($itemsAdded >= $start && $itemsAdded < $end) {
                    $menusPaginator[] = [
                        'menu_label_id' => $labelId,
                        'menu_label' => $labelName,
                        'menu' => null
                    ];
                    $itemsAdded++;
                }
            } else {
                // Add menus for this label
                foreach ($menusForLabel as $menu) {
                    if ($menuIndex >= $start && $itemsAdded < $end) {
                        $menusPaginator[] = [
                            'menu_label_id' => $menu->menu_label_id,
                            'menu_label' => $labelName,
                            'menu' => [
                                'encrypted_id' => Crypt::encrypt($menu->menu_id),
                                'menu_title' => $menu->menu_title,
                                'menu_icon' => $menu->menu_icon,
                                'menu_order' => $menu->menu_order,
                                'publish_menu' => $menu->publish_menu,
                                'only_admin_menu' => $menu->only_admin_menu,
                                'created_by' => $menu->created_by,
                                'created_on' => $menu->created_on,
                                'updated_by' => $menu->updated_by,
                                'updated_on' => $menu->updated_on,
                            ]
                        ];
                        $itemsAdded++;
                    }
                    $menuIndex++;
                }
            }
            if ($itemsAdded >= $end) break;
        }
    }

    if ($request->ajax()) {
        return response()->json([
            'menus' => $menus,
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $menusPaginator,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            'pagination' => $menus->appends(['menu_search_data' => $search])->links()->toHtml(),
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }
    return view('admin.menus.menus', compact('menus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester','allMenulabels'));
}
public function Menus_hina1(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
    $role_id_developer = $developer_role_id->first();
    $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
    $role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 5;

    // Query for all menulabels
    $allMenulabelsQuery = Menulabel::orderBy('menu_label_id');
    if ($search) {
        $allMenulabelsQuery->where(function ($query) use ($search) {
            $query->where('menu_label', 'like', "%{$search}%")
                  ->orWhereHas('menus', function ($q) use ($search) {
                      $q->where('menu_title', 'like', "%{$search}%");
                  });
        });
    }
    $allMenulabels = $allMenulabelsQuery->get()->keyBy('menu_label_id');

    // Paginate menulabels
    $totalMenulabels = $allMenulabelsQuery->count();
    $menulabels = $allMenulabelsQuery->paginate($perPage);

    // Query for menus with relationships
    $menuQuery = Menu::with('menulabel', 'creator', 'updater');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');
    $allMenus = $menuQuery->get();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Add empty menulabels to groupedMenus
    foreach ($allMenulabels as $labelId => $menulabel) {
        if (!isset($groupedMenus[$labelId])) {
            $groupedMenus[$labelId] = [];
        }
    }

    // Build menusPaginator for the current page of menulabels
    $menusPaginator = [];
    foreach ($menulabels as $menulabel) {
        $labelId = $menulabel->menu_label_id;
        $labelName = $menulabel->menu_label;
        $menusForLabel = $groupedMenus[$labelId] ?? [];

        // Add the menulabel with no menus
        if (empty($menusForLabel)) {
            $menusPaginator[] = [
                'menu_label_id' => $labelId,
                'menu_label' => $labelName,
                'menu' => null
            ];
        } else {
            // Add each menu for the menulabel
            foreach ($menusForLabel as $menu) {
                $menusPaginator[] = [
                    'menu_label_id' => $menu->menu_label_id,
                    'menu_label' => $labelName,
                    'menu' => [
                        'encrypted_id' => Crypt::encrypt($menu->menu_id),
                        'menu_title' => $menu->menu_title,
                        'menu_icon' => $menu->menu_icon,
                        'menu_order' => $menu->menu_order,
                        'publish_menu' => $menu->publish_menu,
                        'only_admin_menu' => $menu->only_admin_menu,
                        'created_by' => $menu->creator ? $menu->creator->name : ($menu->created_by ?: '-'),
                        'created_on' => $menu->created_on,
                        'updated_by' => $menu->updater ? $menu->updater->name : ($menu->updated_by ?: '-'),
                        'updated_on' => $menu->updated_on,
                    ]
                ];
            }
        }
    }

    if ($request->ajax()) {
        return response()->json([
            'menus' => $menulabels,
            'totalMenus' => $totalMenulabels,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $menusPaginator,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            'pagination' => $menulabels->appends(['menu_search_data' => $search])->links()->toHtml(),
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    return view('admin.menus.menus', compact('menulabels', 'totalMenulabels', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels', 'menusPaginator'));
}
public function Menus_hina2(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
    $role_id_developer = $developer_role_id->first();
    $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
    $role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 5;
    //$perPage = 10;

    // Query for all menulabels
    $allMenulabelsQuery = Menulabel::orderBy('menu_label_id');
    if ($search) {
        $allMenulabelsQuery->where(function ($query) use ($search) {
            $query->where('menu_label', 'like', "%{$search}%")
                  ->orWhereHas('menus', function ($q) use ($search) {
                      $q->where('menu_title', 'like', "%{$search}%");
                  });
        });
    }
    $allMenulabels = $allMenulabelsQuery->get()->keyBy('menu_label_id');

    // Paginate menulabels
//    $totalMenulabels = $allMenulabelsQuery->count();
//    $menulabels = $allMenulabelsQuery->paginate($perPage);

    // Query for menus with relationships
    $menuQuery = Menu::with('menulabel', 'creator', 'updater');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');
    $allMenus = $menuQuery->get();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Calculate total number of menus
    $totalMenus = $allMenus->count();

    // Add empty menulabels to groupedMenus
    foreach ($allMenulabels as $labelId => $menulabel) {
        if (!isset($groupedMenus[$labelId])) {
            $groupedMenus[$labelId] = [];
        }
    }

    // Build menusPaginator for the current page of menulabels
    $menusPaginator = [];
    foreach ($allMenulabels as $menulabel) {
        $labelId = $menulabel->menu_label_id;
        $labelName = $menulabel->menu_label;
        $menusForLabel = $groupedMenus[$labelId] ?? [];

        // Add the menulabel header
        $menusPaginator[] = [
            'menu_label_id' => $labelId,
            'menu_label' => $labelName,
            'menu' => null,
            'is_header' => true
        ];

        // Add each menu for the menulabel
        foreach ($menusForLabel as $menu) {
            $menusPaginator[] = [
                'menu_label_id' => $menu->menu_label_id,
                'menu_label' => $labelName,
                'menu' => [
                    'encrypted_id' => Crypt::encrypt($menu->menu_id),
                    'menu_title' => $menu->menu_title,
                    'menu_icon' => $menu->menu_icon,
                    'menu_order' => $menu->menu_order,
                    'publish_menu' => $menu->publish_menu,
                    'only_admin_menu' => $menu->only_admin_menu,
                    'created_by' => $menu->creator ? $menu->creator->name : ($menu->created_by ?: '-'),
                    'created_on' => $menu->created_on,
                    'updated_by' => $menu->updater ? $menu->updater->name : ($menu->updated_by ?: '-'),
                    'updated_on' => $menu->updated_on,
                ],
                'is_header' => false
            ];
        }
    }

    /*$currentPage = $request->input('page', 1);
    $totalItems = count($menusPaginator);
    $offset = ($currentPage - 1) * $perPage;
    $paginatedMenus = array_slice($menusPaginator, $offset, $perPage);
    $totalPages = ceil($totalItems / $perPage);*/

    $currentPage = (int)$request->input('page', 1);
    $totalMenuItems = $allMenus->count(); // Total number of menu items
    $totalPages = ceil($totalMenuItems / $perPage);
    $offset = ($currentPage - 1) * $perPage;
    $paginatedMenus = [];

    $menuIndex = 0;
    $labelIndex = 0;
    foreach ($menusPaginator as $item) {
        if ($item['is_header']) {
            $paginatedMenus[] = $item; // Include header
            $labelIndex++;
        } elseif (!$item['is_header'] && $menuIndex >= $offset && count($paginatedMenus) - $labelIndex < $perPage) {
            $paginatedMenus[] = $item;
            $menuIndex++;
        }
        if ($menuIndex >= $offset + $perPage) break;
    }
    \Log::info('Total Menu Items: ' . $totalMenuItems . ', Total Pages: ' . $totalPages . ', Current Page: ' . $currentPage);
    $pagination = $this->generatePaginationLinks($currentPage, $totalPages, $perPage, $totalMenuItems, $search);
        \Log::info('Pagination HTML: ' . $pagination);
    if ($request->ajax()) {
        
        return response()->json([
            //'menus' => $menulabels,
            'menus' => $paginatedMenus,
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            //'menusPaginator' => $menusPaginator,
            'menusPaginator' => $paginatedMenus,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            //'pagination' => $menulabels->appends(['menu_search_data' => $search])->links()->toHtml(),
            //'pagination' => $this->generatePaginationLinks($currentPage, $totalPages, $perPage, $totalItems, $search),
            'pagination' => $pagination,
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    //return view('admin.menus.menus', compact('menulabels', 'totalMenulabels', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels', 'menusPaginator'));
    return view('admin.menus.menus', compact('paginatedMenus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels','pagination'));
}
public function Menus_hina3(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
    $role_id_developer = $developer_role_id->first();
    $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
    $role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data');
    $perPage = 5;
    //$perPage = 10;

    // Query for all menulabels
    $allMenulabelsQuery = Menulabel::orderBy('menu_label_id');
    if ($search) {
        $allMenulabelsQuery->where(function ($query) use ($search) {
            $query->where('menu_label', 'like', "%{$search}%")
                  ->orWhereHas('menus', function ($q) use ($search) {
                      $q->where('menu_title', 'like', "%{$search}%");
                  });
        });
    }
    $allMenulabels = $allMenulabelsQuery->get()->keyBy('menu_label_id');

    // Query for menus with relationships
    $menuQuery = Menu::with('menulabel', 'creator', 'updater');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');
    $allMenus = $menuQuery->get();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Calculate total number of menus
    $totalMenus = $allMenus->count();

    // Add empty menulabels to groupedMenus
    foreach ($allMenulabels as $labelId => $menulabel) {
        if (!isset($groupedMenus[$labelId])) {
            $groupedMenus[$labelId] = [];
        }
    }

    // Build menusPaginator for the current page of menulabels
    $menusPaginator = [];
    foreach ($allMenulabels as $menulabel) {
        $labelId = $menulabel->menu_label_id;
        $labelName = $menulabel->menu_label;
        $menusForLabel = $groupedMenus[$labelId] ?? [];

        // Add the menulabel header
        $menusPaginator[] = [
            'menu_label_id' => $labelId,
            'menu_label' => $labelName,
            'menu' => null,
            'is_header' => true
        ];

        // Add each menu for the menulabel
        foreach ($menusForLabel as $menu) {
            $menusPaginator[] = [
                'menu_label_id' => $menu->menu_label_id,
                'menu_label' => $labelName,
                'menu' => [
                    'encrypted_id' => Crypt::encrypt($menu->menu_id),
                    'menu_title' => $menu->menu_title,
                    'menu_icon' => $menu->menu_icon,
                    'menu_order' => $menu->menu_order,
                    'publish_menu' => $menu->publish_menu,
                    'only_admin_menu' => $menu->only_admin_menu,
                    'created_by' => $menu->creator ? $menu->creator->name : ($menu->created_by ?: '-'),
                    'created_on' => $menu->created_on,
                    'updated_by' => $menu->updater ? $menu->updater->name : ($menu->updated_by ?: '-'),
                    'updated_on' => $menu->updated_on,
                ],
                'is_header' => false
            ];
        }
    }

    $currentPage = (int)$request->input('page', 1); // Cast to integer
    $totalMenuItems = $allMenus->count(); // Total number of menu items
    $totalPages = ceil($totalMenuItems / $perPage);
    $offset = ($currentPage - 1) * $perPage;
    $paginatedMenus = [];

    $menuIndex = 0;
    $labelIndex = 0;
    foreach ($menusPaginator as $item) {
        if ($item['is_header']) {
            $paginatedMenus[] = $item; // Include header
            $labelIndex++;
        } elseif (!$item['is_header'] && $menuIndex >= $offset && count($paginatedMenus) - $labelIndex < $perPage) {
            $paginatedMenus[] = $item;
            $menuIndex++;
        }
        if ($menuIndex >= $offset + $perPage) break;
    }
    \Log::info('Total Menu Items: ' . $totalMenuItems . ', Total Pages: ' . $totalPages . ', Current Page: ' . $currentPage);
    $pagination = $this->generatePaginationLinks($currentPage, $totalPages, $perPage, $totalMenuItems, $search);
    \Log::info('Pagination HTML: ' . $pagination);
    if ($request->ajax()) {
        return response()->json([
            'menus' => $paginatedMenus,
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $paginatedMenus,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            'pagination' => $pagination,
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    return view('admin.menus.menus', compact('paginatedMenus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels', 'pagination'));
}
public function Menus_hey(Request $request)
{
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
    $role_id_developer = $developer_role_id->first();
    $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
    $role_id_tester = $tester_role_id->first();

    $search = $request->input(' mountains_search_data');
    $perPage = 5; // Limit applies to menus only

    // Query for all menulabels
    $allMenulabelsQuery = Menulabel::orderBy('menu_label_id');
    if ($search) {
        $allMenulabelsQuery->where(function ($query) use ($search) {
            $query->where('menu_label', 'like', "%{$search}%")
                  ->orWhereHas('menus', function ($q) use ($search) {
                      $q->where('menu_title', 'like', "%{$search}%");
                  });
        });
    }
    $allMenulabels = $allMenulabelsQuery->get()->keyBy('menu_label_id');

    // Query for menus with relationships
    $menuQuery = Menu::with('menulabel', 'creator', 'updater');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');
    $allMenus = $menuQuery->get();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Calculate total number of menus
    $totalMenus = $allMenus->count();

    // Pagination parameters
    $currentPage = (int)$request->input('page', 1);
    $totalMenuItems = $allMenus->count();
    $totalPages = ceil($totalMenuItems / $perPage);
    $offset = ($currentPage - 1) * $perPage;

    // Slice the menus for the current page
    $slicedMenus = $allMenus->slice($offset, $perPage);

$paginatedMenus = [];
$currentLabel = null;

foreach ($slicedMenus as $menu) {
    $labelId = $menu->menu_label_id;
    if ($currentLabel !== $labelId) {
        $paginatedMenus[] = [
            'menu_label_id' => $labelId,
            'menu_label' => $allMenulabels[$labelId]->menu_label,
            'menu' => null,
            'is_header' => true
        ];
        $currentLabel = $labelId;
    }
    $paginatedMenus[] = [
        'menu_label_id' => $menu->menu_label_id,
        'menu_label' => $allMenulabels[$labelId]->menu_label,
        'menu' => [
            'encrypted_id' => Crypt::encrypt($menu->menu_id),
            'menu_title' => $menu->menu_title,
            'menu_icon' => $menu->menu_icon,
            'menu_order' => $menu->menu_order,
            'publish_menu' => $menu->publish_menu,
            'only_admin_menu' => $menu->only_admin_menu,
            'created_by' => $menu->creator ? $menu->creator->name : ($menu->created_by ?: '-'),
            'created_on' => $menu->created_on,
            'updated_by' => $menu->updater ? $menu->updater->name : ($menu->updated_by ?: '-'),
            'updated_on' => $menu->updated_on,
        ],
        'is_header' => false
    ];
}

// Replace your existing if ($currentPage === $totalPages) block with this
if ($currentPage === $totalPages) {
    \Log::info('All Menulabels: ', $allMenulabels->toArray());
    \Log::info('Grouped Menus: ', $groupedMenus);
    $includedLabelIds = array_unique(array_column($paginatedMenus, 'menu_label_id'));
    \Log::info('Included Label IDs on Page ' . $currentPage . ': ', $includedLabelIds);
    foreach ($allMenulabels as $labelId => $menulabel) {
        if (empty($groupedMenus[$labelId])) {
            \Log::info('Menulabel ' . $labelId . ' is empty');
            // Check if the menulabel is not already in paginatedMenus
            //if (!in_array($labelId, array_column($paginatedMenus, 'menu_label_id'))) {
            if (!in_array($labelId, $includedLabelIds)) {
                \Log::info('Adding menulabel ' . $labelId . ' to paginatedMenus');
                $paginatedMenus[] = [
                    'menu_label_id' => $labelId,
                    'menu_label' => $menulabel->menu_label,
                    'menu' => null,
                    'is_header' => true
                ];
            }else {
                \Log::info('Menulabel ' . $labelId . ' already included');
            }
        }else {
            \Log::info('Menulabel ' . $labelId . ' has menus');
        }
    }
    \Log::info('Final Paginated Menus: ', $paginatedMenus);
}

    \Log::info('Total Menu Items: ' . $totalMenuItems . ', Total Pages: ' . $totalPages . ', Current Page: ' . $currentPage . ', Offset: ' . $offset);
    \Log::info('Paginated Menus: ', $paginatedMenus);
    $pagination = $this->generatePaginationLinks($currentPage, $totalPages, $perPage, $totalMenuItems, $search);
    \Log::info('Pagination HTML: ' . $pagination);

    if ($request->ajax()) {
        return response()->json([
            'menus' => $paginatedMenus,
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $paginatedMenus,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            'pagination' => $pagination,
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }

    return view('admin.menus.menus', compact('paginatedMenus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels', 'pagination'));
}
public function Menus(Request $request){
    $clicked_menu = $request->input('clicked_menu');
    $clicked_submenu = $request->input('clicked_submenu');
    $userSession = session('userSession');
    $sess_role_id = $userSession['user']['role_id'];
    $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
    if ($clicked_submenu !== 'NULL') {
        $query_rolepermission->where('sub_menu_id', $clicked_submenu);
    }
    $permission = $query_rolepermission->first();
    $can_add = $permission ? $permission->can_add : false;
    $can_edit = $permission ? $permission->can_edit : false;
    $can_delete = $permission ? $permission->can_delete : false;
    $can_view = $permission ? $permission->can_view : false;

    $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
    $role_id_developer = $developer_role_id->first();
    $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
    $role_id_tester = $tester_role_id->first();

    $search = $request->input('menu_search_data'); // Corrected from 'mountains_search_data'
    $perPage = 10; // Limit applies to menus only

    // Query for all menulabels
    $allMenulabelsQuery = Menulabel::orderBy('menu_label_id');
    if ($search) {
        $allMenulabelsQuery->where(function ($query) use ($search) {
            $query->where('menu_label', 'like', "%{$search}%")
                  ->orWhereHas('menus', function ($q) use ($search) {
                      $q->where('menu_title', 'like', "%{$search}%");
                  });
        });
    }
    $allMenulabels = $allMenulabelsQuery->get()->keyBy('menu_label_id');

    // Query for menus with relationships
    $menuQuery = Menu::with('menulabel', 'creator', 'updater');
    if ($search) {
        $menuQuery->where(function ($query) use ($search) {
            $query->where('menu_title', 'like', "%{$search}%")
                  ->orWhereHas('menulabel', function ($q) use ($search) {
                      $q->where('menu_label', 'like', "%{$search}%");
                  });
        });
    }
    $menuQuery->orderBy('menu_label_id')->orderBy('menu_order');
    $allMenus = $menuQuery->get();
    $groupedMenus = $allMenus->groupBy('menu_label_id')->map(function ($group) {
        return $group->values()->all();
    })->all();

    // Calculate total number of menus
    $totalMenus = $allMenus->count();

    // Pagination parameters
    $currentPage = (int)$request->input('page', 1);
    $totalMenuItems = $allMenus->count();
    $totalPages = ceil($totalMenuItems / $perPage);
    $offset = ($currentPage - 1) * $perPage;

    //Log::info('Debug - Before Condition: Current Page = ' . $currentPage . ', Total Pages = ' . $totalPages);

    // Slice the menus for the current page
    $slicedMenus = $allMenus->slice($offset, $perPage);
    $paginatedMenus = [];
    $currentLabel = null;

    foreach ($slicedMenus as $menu) {
        $labelId = $menu->menu_label_id;
        if ($currentLabel !== $labelId) {
            $paginatedMenus[] = [
                'menu_label_id' => $labelId,
                'enc_menu_label_id' => Crypt::encrypt($labelId),
                'menu_label' => $allMenulabels[$labelId]->menu_label,
                'menu' => null,
                'is_header' => true
            ];
            $currentLabel = $labelId;
        }
        $paginatedMenus[] = [
            'menu_label_id' => $menu->menu_label_id,
            'enc_menu_label_id' => Crypt::encrypt($menu->menu_label_id),
            'menu_label' => $allMenulabels[$labelId]->menu_label,
            'menu' => [
                'encrypted_id' => Crypt::encrypt($menu->menu_id),
                'menu_title' => $menu->menu_title,
                'menu_icon' => $menu->menu_icon,
                'menu_order' => $menu->menu_order,
                'publish_menu' => $menu->publish_menu,
                'only_admin_menu' => $menu->only_admin_menu,
                'created_by' => $menu->creator ? $menu->creator->name : ($menu->created_by ?: '-'),
                'created_on' => $menu->created_on,
                'updated_by' => $menu->updater ? $menu->updater->name : ($menu->updated_by ?: '-'),
                'updated_on' => $menu->updated_on,
            ],
            'is_header' => false
        ];
    }

    //if ($currentPage === $totalPages) {
    if ((int)$currentPage === (int)$totalPages) {
        //Log::info('Processing empty menulabels on Page ' . $currentPage);
        //Log::info('All Menulabels: ', $allMenulabels->toArray());
        //Log::info('Grouped Menus: ', $groupedMenus);
        $includedLabelIds = array_unique(array_column($paginatedMenus, 'menu_label_id'));
        //Log::info('Included Label IDs: ', $includedLabelIds);
        foreach ($allMenulabels as $labelId => $menulabel) {
            //Log::info('Checking menulabel ' . $labelId . ' (' . $menulabel->menu_label . ')');
            if (empty($groupedMenus[$labelId] ?? [])) {
                //Log::info('Menulabel ' . $labelId . ' is empty');
                if (!in_array($labelId, $includedLabelIds, true)) {
                    //Log::info('Adding menulabel ' . $labelId . ' (' . $menulabel->menu_label . ') to paginatedMenus');
                    $paginatedMenus[] = [
                        'menu_label_id' => $labelId,
                        'enc_menu_label_id' => Crypt::encrypt($labelId),
                        'menu_label' => $menulabel->menu_label,
                        'menu' => null,
                        'is_header' => true
                    ];
                } else {
                    //Log::info('Menulabel ' . $labelId . ' already included, skipping');
                }
            } else {
                //Log::info('Menulabel ' . $labelId . ' has menus, skipping');
            }
        }
        //Log::info('Final Paginated Menus: ', $paginatedMenus);
    }

    //Log::info('Total Menu Items: ' . $totalMenuItems . ', Total Pages: ' . $totalPages . ', Current Page: ' . $currentPage . ', Offset: ' . $offset);
    //Log::info('Paginated Menus: ', $paginatedMenus);
    $pagination = $this->generatePaginationLinks($currentPage, $totalPages, $perPage, $totalMenuItems, $search);
    //Log::info('Pagination HTML: ' . $pagination);

    if ($request->ajax()) { 
        return response()->json([
            'menus' => $paginatedMenus,
            'totalMenus' => $totalMenus,
            'groupedMenus' => $groupedMenus,
            'menusPaginator' => $paginatedMenus,
            'allMenulabels' => $allMenulabels->pluck('menu_label', 'menu_label_id')->all(),
            'pagination' => $pagination,
            'role_id_developer' => $role_id_developer,
            'role_id_tester' => $role_id_tester,
            'clicked_menu' => $clicked_menu,
            'clicked_submenu' => $clicked_submenu,
            'can_add' => $can_add,
            'can_edit' => $can_edit,
            'can_delete' => $can_delete,
            'can_view' => $can_view
        ]);
    }
    return view('admin.menus.menus', compact('paginatedMenus', 'totalMenus', 'groupedMenus', 'role_id_developer', 'role_id_tester', 'allMenulabels', 'pagination'));
}
/*private function generatePaginationLinks($currentPage, $totalPages, $perPage, $totalItems, $search)
{
    \Log::info('generatePaginationLinks - currentPage: ' . $currentPage . ', totalPages: ' . $totalPages . ', perPage: ' . $perPage . ', totalItems: ' . $totalItems . ', search: ' . $search);
    $links = '';
    if ($totalPages > 1) {
        $links .= '<ul class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $active = $i == $currentPage ? 'active' : '';
            $links .= '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '&menu_search_data=' . urlencode($search) . '">' . $i . '</a></li>';
        }
        $links .= '</ul>';
    }
    \Log::info('Generated Links: ' . $links);
    return $links;
}*/
private function generatePaginationLinks($currentPage, $totalPages, $perPage, $totalItems, $search)
{
    \Log::info('generatePaginationLinks - currentPage: ' . $currentPage . ', totalPages: ' . $totalPages . ', perPage: ' . $perPage . ', totalItems: ' . $totalItems . ', search: ' . $search);
    $links = '<ul class="pagination justify-content-end">';
    
    // Previous button
    $prevDisabled = $currentPage <= 1 ? 'disabled' : '';
    $prevHref = $currentPage > 1 ? '?page=' . ($currentPage - 1) . '&menu_search_data=' . urlencode($search) : '#';
    $links .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link" href="' . $prevHref . '" ' . ($prevDisabled ? '' : 'rel="prev"') . '>Previous</a></li>';

    // Page numbers
    if ($totalPages > 1) {
        for ($i = 1; $i <= $totalPages; $i++) {
            $active = $i == $currentPage ? 'active' : '';
            $links .= '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '&menu_search_data=' . urlencode($search) . '">' . $i . '</a></li>';
        }
    }

    // Next button
    $nextDisabled = $currentPage >= $totalPages ? 'disabled' : '';
    $nextHref = $currentPage < $totalPages ? '?page=' . ($currentPage + 1) . '&menu_search_data=' . urlencode($search) : '#';
    $links .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link" href="' . $nextHref . '" ' . ($nextDisabled ? '' : 'rel="next"') . '>Next</a></li>';

    $links .= '</ul>';
    \Log::info('Generated Links: ' . $links);
    return $links;
}
    function AddMenu($menu_label_id, Request $request) {
        $mode = 'add';
//        $menuEdit = Menu::where('menu_label_id', $menu_label_id)->orderBy('menu_order', 'asc')->get();
//        $menuEditCount = $menuEdit->count();
        $menu_label_id = Crypt::decrypt($menu_label_id);
        if ($request->isMethod('post')) {
            //$input = $request->all();
            //dd($input);die;            
            $validator = Validator::make($request->all(), [
                'menu_title.*' => 'required',
                'menu_icon.*' => 'required',
                //'menu_route.*' => 'required',
            ], [
                'menu_title.*.required' => 'The menu title is required.',
                'menu_icon.*.required' => 'The menu icon is required.',
                //'menu_route.*.required' => 'The menu route is required.',
            ]);
            
            if ($validator->fails()) {
                $errors = $validator->errors();
                $formattedErrors = [];
                if ($errors->has('menu_title.*')) {
                    $formattedErrors['menu_title'] = ['The menu title is required.'];
                }
                if ($errors->has('menu_icon.*')) {
                    $formattedErrors['menu_icon'] = ['The menu icon is required.'];
                }
                /*if ($errors->has('menu_route.*')) {
                    $formattedErrors['menu_route'] = ['The menu route is required.Menu route is the page redirection for menu.'];
                }*/
                return response()->json(['errors' => $formattedErrors], 422);
            }
    
            $menu_order = $request->menu_order;
            $menu_title = $request->menu_title;
            $menu_icon = $request->menu_icon;
            $menu_route = $request->menu_route;
            $menu_publish = $request->menu_publish;
            $admin_menu = $request->admin_menu;
            $menu_sequence = $request->menu_sequence;
    
            //$insertData = [];    
            foreach ($menu_order as $key => $order) {
                /*$insertData[] = [
                    'menu_label_id' => $menu_label_id,
                    'menu_title' => $menu_title[$key],
                    'menu_icon' => $menu_icon[$key],
                    'menu_route' => $menu_route[$key],
                    'menu_order' => $menu_sequence[$key],
                    'publish_menu' => isset($menu_publish[$key]) ? $menu_publish[$key] : 0,
                    'only_admin_menu' => isset($admin_menu[$key]) ? $admin_menu[$key] : 0,
                    'created_on' => now(),
                    'created_by' => 'Admin',
                ];*/
    
                $menu = new Menu();
                $menu->menu_label_id = $menu_label_id;
                $menu->menu_title = $menu_title[$key];
                $menu->menu_icon = $menu_icon[$key];
                $menu->menu_route = $menu_route[$key];
                $menu->menu_order = $menu_sequence[$key];
                $menu->publish_menu = isset($menu_publish[$key]) ? $menu_publish[$key] : 0;
                $menu->only_admin_menu = isset($admin_menu[$key]) ? $admin_menu[$key] : 0;
                $menu->created_on = now();
                $menu->created_by = Auth::id();
                $menu->save();
            }    
            // Redirect with a success message
            //return redirect()->route('menulabel.menulabels')->with('success', 'Menu(s) added successfully!');
            return redirect()->route('menu.menus')->with('success', 'Menu(s) added successfully!');
        }
    
        $getMenuLableName = Menulabel::where('menu_label_id', $menu_label_id)->get();
        return view('admin.menus.addMenus', compact('menu_label_id', 'getMenuLableName','mode'));
    }
    function EditMenu($menu_label_id,Request $request){
        $mode = 'edit';
        $menu_label_id = Crypt::decrypt($menu_label_id);
        try {
            //$menuEdit = Menu::findOrFail($menu_label_id);
            $menuEdit = Menu::where('menu_label_id', $menu_label_id)->orderBy('menu_order', 'asc')->get();
            $menuEditCount = $menuEdit->count();
            if ($request->isMethod('post')) {
                $input = $request->all();   
                //echo "<pre>input ";print_r($input); echo "</pre>";             
                //dd($input);die;
                $validator = Validator::make($request->all(), [
                    'menu_title.*' => 'required',
                    'menu_icon.*' => 'required',
                    //'menu_route.*' => 'required',
                ], [
                    'menu_title.*.required' => 'The menu title is required.',
                    'menu_icon.*.required' => 'The menu icon is required.',
                    //'menu_route.*.required' => 'The menu route is required.',
                ]);
                
                if ($validator->fails()) {
                    $errors = $validator->errors();
                    $formattedErrors = [];
                    if ($errors->has('menu_title.*')) {
                        $formattedErrors['menu_title'] = ['The menu title is required.'];
                    }
                    if ($errors->has('menu_icon.*')) {
                        $formattedErrors['menu_icon'] = ['The menu icon is required.'];
                    }
                    /*if ($errors->has('menu_route.*')) {
                        $formattedErrors['menu_route'] = ['The menu route is required.Menu route is the page redirection for menu.'];
                    }*/
                    return response()->json(['errors' => $formattedErrors], 422);
                }
        
                $menu_order = $request->menu_order;
                $menu_title = $request->menu_title;
                $menu_icon = $request->menu_icon;
                $menu_route = $request->menu_route;
                $menu_publish = $request->menu_publish;
                $admin_menu = $request->admin_menu;
                $menu_sequence = $request->menu_sequence;

                //$insertData = []; 
                //$updateData = [];   
            foreach ($menu_order as $key => $order) {
                $hasChanges = false;
                /*$insertData[] = [
                    'menu_label_id' => $menu_label_id,
                    'menu_title' => $menu_title[$key],
                    'menu_icon' => $menu_icon[$key],
                    'menu_route' => $menu_route[$key],
                    'menu_order' => $menu_sequence[$key],
                    'publish_menu' => isset($menu_publish[$key]) ? $menu_publish[$key] : 0,
                    'only_admin_menu' => isset($admin_menu[$key]) ? $admin_menu[$key] : 0,
                    'created_on' => now(),
                    'created_by' => 'Admin',
                ];   
                echo "<pre>";print_r($insertData); echo "</pre>";*/
                if (isset($menuEdit[$key])) {
                    // Update existing menu
                    $menu = $menuEdit[$key];
                    if ($menu->menu_title != $menu_title[$key] ||
                        $menu->menu_icon != $menu_icon[$key] ||
                        $menu->menu_route != $menu_route[$key] ||
                        $menu->menu_order != $menu_sequence[$key] ||
                        $menu->publish_menu != (isset($menu_publish[$key]) ? $menu_publish[$key] : 0) ||
                        $menu->only_admin_menu != (isset($admin_menu[$key]) ? $admin_menu[$key] : 0)) {
                        $hasChanges = true;
                    }
                    //echo "hasChanges:". $hasChanges;
                    if ($hasChanges) { //echo "if :edit";
                        
                        /*$updateData[] = [
                            
                            'menu_title' => $menu_title[$key],
                            'menu_icon' => $menu_icon[$key],
                            'menu_route' => $menu_route[$key],
                            'menu_order' => $menu_sequence[$key],
                            'publish_menu' => isset($menu_publish[$key]) ? $menu_publish[$key] : 0,
                            'only_admin_menu' => isset($admin_menu[$key]) ? $admin_menu[$key] : 0,
                            'updated_on' => now(),
                            'updated_by' => 'Admin',
                        ];
                        echo "<pre>";print_r($insertData); echo "</pre>";*/
                        //die;
                        $menu->menu_title = $menu_title[$key];
                        $menu->menu_icon = $menu_icon[$key];
                        $menu->menu_route = $menu_route[$key];
                        $menu->menu_order = $menu_sequence[$key];
                        $menu->publish_menu = isset($menu_publish[$key]) ? $menu_publish[$key] : 0;
                        $menu->only_admin_menu = isset($admin_menu[$key]) ? $admin_menu[$key] : 0;
                        $menu->updated_on = now();
                        $menu->updated_by = Auth::id();
                        $menu->save();
                    }
                } else { //echo "else : add";die;
                    // Add new menu
                    /*Menu::create([
                        'menu_label_id' => $menu_label_id,
                        'menu_title' => $menu_title[$key],
                        'menu_icon' => $menu_icon[$key],
                        'menu_route' => $menu_route[$key],
                        'menu_order' => $menu_sequence[$key],
                        'publish_menu' => isset($menu_publish[$key]) ? $menu_publish[$key] : 0,
                        'only_admin_menu' => isset($admin_menu[$key]) ? $admin_menu[$key] : 0,
                        'created_on' => now(),
                        'created_by' => 'Admin',
                    ]);*/

                    $menu = new Menu();
                    $menu->menu_label_id = $menu_label_id;
                    $menu->menu_title = $menu_title[$key];
                    $menu->menu_icon = $menu_icon[$key];
                    $menu->menu_route = $menu_route[$key];
                    $menu->menu_order = $menu_sequence[$key];
                    $menu->publish_menu = isset($menu_publish[$key]) ? $menu_publish[$key] : 0;
                    $menu->only_admin_menu = isset($admin_menu[$key]) ? $admin_menu[$key] : 0;
                    $menu->created_on = now();
                    $menu->created_by = Auth::id();
                    $menu->save();
                }
            }    //die;
            // Redirect with a success message
            //return redirect()->route('menulabel.menulabels')->with('info', 'Menu(s) updated successfully!');
            return redirect()->route('menu.menus')->with('info', 'Menu(s) updated successfully!');
            }
            $getMenuLableName = Menulabel::where('menu_label_id', $menu_label_id)->get();
            //return view('admin.menus.editMenus', compact('menuEdit', 'getMenuLableName','menuEditCount','mode'));
            return view('admin.menus.addMenus', compact('menuEdit', 'getMenuLableName','menuEditCount','mode','menu_label_id'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('menulabel.menulabels')->with('error', 'Invalid Menu ID');
        }
    }
    function ClickedMenu_xx(Request $request){
        $menuId = $request->input('menuId');
        $subMenuId = $request->input('subMenuId');
        $userSession = session('userSession');
        $session_role_id = $userSession['user']['role_id'];
        $rolePermissions = RolePermission::where('role_id', $session_role_id)->get();
        $rolePermissionsArray = $rolePermissions->toArray();

        /*if($subMenuId==null){
            $user_rolePermissions = RolePermission::where('menu_id', $menuId)->get();
        }else{
            $user_rolePermissions = RolePermission::where('menu_id', $menuId)->where('sub_menu_id',$subMenuId)->get();
        }*/
        // Check if the menu and submenu exist in the role permissions
    $hasPermission = false;
    $matchedPermissions = [];
    foreach ($rolePermissionsArray as $permission) {
        if ($permission['menu_id'] == $menuId && $permission['sub_menu_id'] == $subMenuId) {
            $hasPermission = true;
            break;
        }
    }

    foreach ($rolePermissionsArray as $permission) {
        if ($permission['menu_id'] == $menuId && $permission['sub_menu_id'] == $subMenuId) {
            $matchedPermissions[] = $permission;
        }
    }

    if (!empty($matchedPermissions)) {
        // Access the role and permission
        return response()->json([
            'status' => 'success',
            'message' => 'Permission granted',
            'matchedPermissions' => $matchedPermissions
        ]);
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Permission denied',
            'matchedPermissions' => ''
        ]);
    }
        //return response()->json(['user_rolePermissions' => $user_rolePermissions]);
    }

    public function storeMenuIds_xx(Request $request) {
        $menuId = $request->input('menuId');
        $subMenuId = $request->input('subMenuId');
    
        // Retrieve existing session data
        $storedMenuIds = session('storedMenuIds', []);
        $storedSubMenuIds = session('storedSubMenuIds', []);
    
        // Add new menuId and subMenuId if not already present
        if (!in_array($menuId, $storedMenuIds)) {
            $storedMenuIds[] = $menuId;
        }
        if ($subMenuId && !in_array($subMenuId, $storedSubMenuIds)) {
            $storedSubMenuIds[] = $subMenuId;
        }
    
        // Store updated arrays in session
        session(['storedMenuIds' => $storedMenuIds]);
        session(['storedSubMenuIds' => $storedSubMenuIds]);
    
        return response()->json(['status' => 'success']);
    }
    public function checkPermission_xx(Request $request){
        $menuId = $request->input('menuId');
        $subMenuId = $request->input('subMenuId');
        $permissionType = $request->input('permissionType');
        $hasPermission = \App\Helpers\PermissionHelper::hasPermission($menuId, $subMenuId, $permissionType);
        return response()->json(['hasPermission' => $hasPermission]);
    }
    /*function DeleteMenu(Request $request){
        $ids = $request->input('menu_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $menus = Menu::find($decryptedId);
                if ($menus) {
                    $menus->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('admin.menulabels')->with('danger', 'Failed to delete some menu(s) due to invalid data.');
            }
        } 
        return redirect()->route('admin.menus')->with('danger', 'Selected menu(s) deleted successfully.');
    }*/
    function DeleteMenu(Request $request){
        $ids = $request->input('menu_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                // Check for related submenus
                $sub_menus = Menu::where('menu_id', $decryptedId)->get();
                if ($sub_menus->isNotEmpty()) {
                    foreach ($sub_menus as $menuSub) {
                        // Check for related submenus
                        $submenus = Submenu::where('menu_id', $menuSub->menu_id)->get();
                        if ($submenus->isNotEmpty()) {
                            // Delete related submenus
                            Submenu::where('menu_id', $menuSub->menu_id)->delete();
                        }
                        RolePermission::where('menu_id', $decryptedId)->delete();
                        // Delete the menu
                        $menuSub->delete();
                    }
                }

                // Delete the menu label
                $menus = Menu::find($decryptedId);
                if ($menus) {
                    $menus->delete();
                }
            }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                //return redirect()->route('menulabel.menulabels')->with('danger', 'Failed to delete some menu(s) due to invalid data.');
                return redirect()->route('menu.menus')->with('danger', 'Failed to delete some menu(s) due to invalid data.');
            }
        }
        //return redirect()->route('menulabel.menus')->with('danger', 'Selected menu(s) deleted successfully.');
        return redirect()->route('menu.menus')->with('danger', 'Selected menu(s) deleted successfully.');
    }
    function SelectedMenuRowDelete(Request $request){
        $menuIds = $request->input('menu_ids');
        foreach ($menuIds as $menuId) {
            // Delete related submenus first
            Submenu::where('menu_id', $menuId)->delete();
            // Delete the menu
            Menu::where('menu_id', $menuId)->delete();
        }
        return response()->json(['message' => 'Menu item(s) deleted successfully.']);
    }

    function MasterConfig(Request $request){        
        //return view('admin.menus.master_config');
        return view('admin.menus.master_config'); 
    }
    // ---------------------------------- S U B M E N U S ------------------------------------- //    
    function Submenus_28_07_2025_1(Request $request) {
        // Fetch all menulabels and menus with their submenus
//        $menuLabels = MenuLabel::with(['menus.submenus'])->get();
        $menuLabels = MenuLabel::with(['menus.submenus'])->get();
        $allSubmenus = $menuLabels->flatMap(function ($menuLabel) {
            return $menuLabel->menus->flatMap(function ($menu) {
                return $menu->submenus;
            });
        })->values();
        // Apply search if provided
        if ($request->has('sub_menu_search_data')) {            
            $search = $request->input('sub_menu_search_data');
            $allSubmenus = $allSubmenus->filter(function ($submenu) use ($search) {
                $menu = $submenu->menu;
                $menulabel = $menu->menulabel;
                return stripos($submenu->sub_menu_title, $search) !== false ||
                    stripos($submenu->sub_menu_icon, $search) !== false ||
                    stripos($submenu->created_by, $search) !== false ||
                    stripos($menu->menu_title, $search) !== false ||
                    stripos($menulabel->menu_label, $search) !== false;
            })->values();
        }
        // Pagination parameters
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $totalSubmenuItems = $allSubmenus->count();
        $totalPages = ceil($totalSubmenuItems / $perPage);
        $offset = ($currentPage - 1) * $perPage;
        // Slice submenus for the current page
        $slicedSubmenus = $allSubmenus->slice($offset, $perPage);
        $paginatedSubmenus = [];
        $displayedMenuLabels = collect(); // Track menulabels with submenus
        $displayedMenus = collect();     // Track menus with submenus
        // Precompute all menulabels and menus that have submenus
        $menulabelsWithSubmenus = collect();
        $menusWithSubmenus = collect();
        $totalSubmenuCount = Submenu::count();
        foreach ($allSubmenus as $submenu) {
            $menuLabelId = $submenu->menu->menulabel->menu_label_id;
            $menuId = $submenu->menu->menu_id;
            if (!$menulabelsWithSubmenus->contains($menuLabelId)) {
                $menulabelsWithSubmenus->push($menuLabelId);
            }
            if (!$menusWithSubmenus->contains($menuId)) {
                $menusWithSubmenus->push($menuId);
            }
        }
        foreach ($slicedSubmenus as $submenu) {
            $menuLabel = $submenu->menu->menulabel;
            $menu = $submenu->menu;
            if (!$displayedMenuLabels->contains($menuLabel->menu_label_id)) {
                $paginatedSubmenus[] = [
                    'menu_label_id' => $menuLabel->menu_label_id,
                    'menu_label' => $menuLabel->menu_label,
                    'menu' => null,
                    'submenu' => null,
                    'is_header' => true,
                    'is_menu_header' => false
                ];
                $displayedMenuLabels->push($menuLabel->menu_label_id);
            }
            if (!$displayedMenus->contains($menu->menu_id)) {
                $paginatedSubmenus[] = [
                    'menu_label_id' => $menuLabel->menu_label_id,
                    'menu_label' => $menuLabel->menu_label,
                    'menu' => [
                        'menu_id' => $menu->menu_id,
                        'menu_title' => $menu->menu_title,
                        'submenus_count' => $menu->submenus->count(),
                    ],
                    'submenu' => null,
                    'is_header' => false,
                    'is_menu_header' => true
                ];
                $displayedMenus->push($menu->menu_id);
            }
            $submenu->encrypted_id = Crypt::encrypt($submenu->sub_menu_id);
            $submenu->menu->load('submenus'); // Reload submenus relationship
            $paginatedSubmenus[] = [
                'menu_label_id' => $menuLabel->menu_label_id,
                'menu_label' => $menuLabel->menu_label,
                'menu' => null,
                'submenu' => $submenu,
                'is_header' => false,
                'is_menu_header' => false
            ];
        }
        // Add menulabels and menus without submenus on the last page, only if not displayed with submenus
        if ($currentPage == $totalPages) {
            foreach ($menuLabels as $menuLabel) {
                if (!$menulabelsWithSubmenus->contains($menuLabel->menu_label_id)) {
                    $paginatedSubmenus[] = [
                        'menu_label_id' => $menuLabel->menu_label_id,
                        'menu_label' => $menuLabel->menu_label,
                        'menu' => null,
                        'submenu' => null,
                        'is_header' => true,
                        'is_menu_header' => false
                    ];
                }
                foreach ($menuLabel->menus as $menu) {
                    if (!$menusWithSubmenus->contains($menu->menu_id)) {
                        $paginatedSubmenus[] = [
                            'menu_label_id' => $menuLabel->menu_label_id,
                            'menu_label' => $menuLabel->menu_label,
                            'menu' => [
                                'menu_id' => $menu->menu_id,
                                'menu_title' => $menu->menu_title,
                                'submenus_count' => $menu->submenus->count(),
                            ],
                            'submenu' => null,
                            'is_header' => false,
                            'is_menu_header' => true
                        ];
                    }
                }
            }
        }
        $totalSubMenus = $allSubmenus->count();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedSubmenus,
            $totalSubmenuItems,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        if ($request->ajax()) {
            return response()->json([
                'menuLabels' => $menuLabels->pluck('menu_label', 'menu_label_id')->all(),
                'submenus' => $paginatedSubmenus,
                'totalSubMenus' => $totalSubMenus,
                'pagination' => (string) $paginator->appends(['sub_menu_search_data' => $request->sub_menu_search_data])->links(),
                'totalSubmenuCount' => $totalSubmenuCount
            ]);
        }
        return view('admin.menus.submenus', compact('menuLabels', 'paginatedSubmenus', 'totalSubMenus', 'paginator','totalSubmenuCount'));
    }
    function Submenus_working(Request $request) {
        // Apply search if provided
        $search = $request->input('sub_menu_search_data', '');

        // Base query with joins
        $query = MenuLabel::select('menulabels.menu_label_id', 'menulabels.menu_label')
            ->with(['menus' => function ($query) use ($search) {
                $query->select('menus.menu_id', 'menus.menu_label_id', 'menus.menu_title', 'menus.menu_order')
                    ->with(['submenus' => function ($query) use ($search) {
                        $query->select('submenus.sub_menu_id', 'submenus.menu_id', 'submenus.sub_menu_title', 'submenus.sub_menu_icon', 'submenus.sub_menu_order', 'submenus.publish_submenu', 'submenus.only_admin_submenu', 'submenus.created_by', 'submenus.created_on', 'submenus.updated_by', 'submenus.updated_on')
                            ->where(function ($q) use ($search) {
                                $q->where('sub_menu_title', 'like', "%$search%")
                                ->orWhere('sub_menu_icon', 'like', "%$search%")
                                ->orWhere('created_by', 'like', "%$search%")
                                ->orWhereHas('menu', function ($q) use ($search) {
                                    $q->where('menu_title', 'like', "%$search%");
                                })
                                ->orWhereHas('menu.menulabel', function ($q) use ($search) {
                                    $q->where('menu_label', 'like', "%$search%");
                                });
                            });
                    }]);
            }])
            ->get();

        // Flatten and prepare data for pagination
        $allItems = collect();
        foreach ($query as $menuLabel) {
            $allItems[] = [
                'menu_label_id' => $menuLabel->menu_label_id,
                'menu_label' => $menuLabel->menu_label,
                'menu' => null,
                'submenu' => null,
                'is_header' => true,
                'is_menu_header' => false
            ];

            foreach ($menuLabel->menus as $menu) {
                $allItems[] = [
                    'menu_label_id' => $menuLabel->menu_label_id,
                    'menu_label' => $menuLabel->menu_label,
                    'menu' => [
                        'menu_id' => $menu->menu_id,
                        'menu_title' => $menu->menu_title,
                        'submenus_count' => $menu->submenus->count(),
                    ],
                    'submenu' => null,
                    'is_header' => false,
                    'is_menu_header' => true
                ];

                foreach ($menu->submenus as $submenu) {
                    $submenu->encrypted_id = Crypt::encrypt($submenu->sub_menu_id);
                    $allItems[] = [
                        'menu_label_id' => $menuLabel->menu_label_id,
                        'menu_label' => $menuLabel->menu_label,
                        'menu' => null,
                        'submenu' => $submenu,
                        'is_header' => false,
                        'is_menu_header' => false
                    ];
                }
            }
        }

        // Pagination parameters
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $totalItems = $allItems->count();
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($currentPage - 1) * $perPage;

        // Slice items for the current page
        $paginatedItems = $allItems->slice($offset, $perPage);
        $displayedMenuLabels = $paginatedItems->where('is_header', true)->pluck('menu_label_id')->unique();
        $displayedMenus = $paginatedItems->where('is_menu_header', true)->pluck('menu.menu_id')->flatten()->unique();
        $totalSubmenuCount = Submenu::count();

        // Add remaining menus under "Masters" on the last page
        if ($currentPage == $totalPages) {
            $mastersLabel = $query->firstWhere('menu_label', 'Masters');
            if ($mastersLabel && $displayedMenuLabels->contains($mastersLabel->menu_label_id)) {
                foreach ($mastersLabel->menus as $menu) {
                    if (!$displayedMenus->contains($menu->menu_id)) {
                        $paginatedItems[] = [
                            'menu_label_id' => $mastersLabel->menu_label_id,
                            'menu_label' => $mastersLabel->menu_label,
                            'menu' => [
                                'menu_id' => $menu->menu_id,
                                'menu_title' => $menu->menu_title,
                                'submenus_count' => $menu->submenus->count(),
                            ],
                            'submenu' => null,
                            'is_header' => false,
                            'is_menu_header' => true
                        ];
                        $displayedMenus->push($menu->menu_id);
                    }
                }
            }
        }

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems,
            $totalItems,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        if ($request->ajax()) {
            return response()->json([
                'menuLabels' => $query->pluck('menu_label', 'menu_label_id')->all(),
                'submenus' => $paginatedItems->values()->all(),
                'totalSubMenus' => $totalItems,
                'pagination' => (string) $paginator->appends(['sub_menu_search_data' => $search])->links(),
                'totalSubmenuCount' => $totalSubmenuCount
            ]);
        }
        return view('admin.menus.submenus', compact('query', 'paginatedItems', 'totalItems', 'paginator','totalSubmenuCount'));
    }

    function Submenus_working_2(Request $request) {
        $search = $request->input('sub_menu_search_data', '');

        // Base query with joins and filtering
        $query = MenuLabel::select('menulabels.menu_label_id', 'menulabels.menu_label')
            ->with(['menus' => function ($query) use ($search) {
                $query->select('menus.menu_id', 'menus.menu_label_id', 'menus.menu_title', 'menus.menu_order')
                    ->with(['submenus' => function ($query) use ($search) {
                        $query->select('submenus.sub_menu_id', 'submenus.menu_id', 'submenus.sub_menu_title', 'submenus.sub_menu_icon', 'submenus.sub_menu_order', 'submenus.publish_submenu', 'submenus.only_admin_submenu', 'submenus.created_by', 'submenus.created_on', 'submenus.updated_by', 'submenus.updated_on')
                            ->where(function ($q) use ($search) {
                                $q->where('sub_menu_title', 'like', "%$search%")
                                ->orWhere('sub_menu_icon', 'like', "%$search%")
                                ->orWhere('created_by', 'like', "%$search%");
                            });
                    }])
                    ->where(function ($q) use ($search) {
                        $q->where('menu_title', 'like', "%$search%")
                        ->orWhereHas('submenus', function ($q) use ($search) {
                            $q->where('sub_menu_title', 'like', "%$search%");
                        });
                    });
            }])
            ->where(function ($q) use ($search) {
                $q->where('menu_label', 'like', "%$search%")
                ->orWhereHas('menus', function ($q) use ($search) {
                    $q->where('menu_title', 'like', "%$search%")
                        ->orWhereHas('submenus', function ($q) use ($search) {
                            $q->where('sub_menu_title', 'like', "%$search%");
                        });
                });
            })
            ->get();

        // Flatten and prepare data for pagination
        $allItems = collect();
        foreach ($query as $menuLabel) {
            $allItems[] = [
                'menu_label_id' => $menuLabel->menu_label_id,
                'menu_label' => $menuLabel->menu_label,
                'menu' => null,
                'submenu' => null,
                'is_header' => true,
                'is_menu_header' => false
            ];

            foreach ($menuLabel->menus as $menu) {
                if ($menu->submenus->isNotEmpty() || str_contains(strtolower($menu->menu_title), strtolower($search))) {
                    $allItems[] = [
                        'menu_label_id' => $menuLabel->menu_label_id,
                        'menu_label' => $menuLabel->menu_label,
                        'menu' => [
                            'menu_id' => $menu->menu_id,
                            'menu_title' => $menu->menu_title,
                            'submenus_count' => $menu->submenus->count(),
                        ],
                        'submenu' => null,
                        'is_header' => false,
                        'is_menu_header' => true
                    ];

                    foreach ($menu->submenus as $submenu) {
                        $submenu->encrypted_id = Crypt::encrypt($submenu->sub_menu_id);
                        $allItems[] = [
                            'menu_label_id' => $menuLabel->menu_label_id,
                            'menu_label' => $menuLabel->menu_label,
                            'menu' => null,
                            'submenu' => $submenu,
                            'is_header' => false,
                            'is_menu_header' => false
                        ];
                    }
                }
            }
        }

        // Pagination parameters
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $totalItems = $allItems->count();
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($currentPage - 1) * $perPage;

        // Slice items for the current page
        $paginatedItems = $allItems->slice($offset, $perPage);
        $displayedMenuLabels = $paginatedItems->where('is_header', true)->pluck('menu_label_id')->unique();
        $displayedMenus = $paginatedItems->where('is_menu_header', true)->pluck('menu.menu_id')->flatten()->unique();
        $totalSubmenuCount = Submenu::count();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems,
            $totalItems,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        if ($request->ajax()) {
            return response()->json([
                'menuLabels' => $query->pluck('menu_label', 'menu_label_id')->all(),
                'submenus' => $paginatedItems->values()->all(),
                'totalSubMenus' => $totalItems,
                'pagination' => (string) $paginator->appends(['sub_menu_search_data' => $search])->links(),
                'totalSubmenuCount' => $totalSubmenuCount
            ]);
        }
        return view('admin.menus.submenus', compact('query', 'paginatedItems', 'totalItems', 'paginator', 'totalSubmenuCount'));
    }
    function Submenus(Request $request) { 
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        $query_rolepermission = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        if ($clicked_submenu !== 'NULL') {
            $query_rolepermission->where('sub_menu_id', $clicked_submenu);
        }
        $permission = $query_rolepermission->first();
        $can_add = $permission ? $permission->can_add : false;
        $can_edit = $permission ? $permission->can_edit : false;
        $can_delete = $permission ? $permission->can_delete : false;
        $can_view = $permission ? $permission->can_view : false;

        $developer_role_id = Role::where('role_name', 'Developer')->pluck('role_id');
        $role_id_developer = $developer_role_id->first();
        $tester_role_id = Role::where('role_name', 'Tester')->pluck('role_id');
        $role_id_tester = $tester_role_id->first();

        $search = $request->input('sub_menu_search_data');

        // Base query to load all data
        $query = MenuLabel::with(['menus' => function ($query) {
            $query->with(['submenus' => function ($query) {
                $query->select('submenus.sub_menu_id', 'submenus.menu_id', 'submenus.sub_menu_title', 'submenus.sub_menu_icon', 'submenus.sub_menu_order', 'submenus.publish_submenu', 'submenus.only_admin_submenu', 'submenus.created_by', 'submenus.created_on', 'submenus.updated_by', 'submenus.updated_on');
            }]);
        }])
        ->get();

        // Filter and build the result set based on search
        $allItems = collect();
        foreach ($query as $menuLabel) {
            $includeMenuLabel = str_contains(strtolower($menuLabel->menu_label), strtolower($search));

            foreach ($menuLabel->menus as $menu) {
                $matchingSubmenus = $menu->submenus->filter(function ($submenu) use ($search) {
                    return str_contains(strtolower($submenu->sub_menu_title), strtolower($search)) ||
                        str_contains(strtolower($submenu->sub_menu_icon), strtolower($search)) ||
                        str_contains(strtolower($submenu->created_by), strtolower($search));
                });

                $includeMenu = str_contains(strtolower($menu->menu_title), strtolower($search)) || $matchingSubmenus->isNotEmpty();

                if ($includeMenu || $includeMenuLabel) {
                    if (!$allItems->contains('menu_label_id', $menuLabel->menu_label_id)) {
                        $allItems[] = [
                            'menu_label_id' => $menuLabel->menu_label_id,
                            'menu_label' => $menuLabel->menu_label,
                            'menu' => null,
                            'submenu' => null,
                            'is_header' => true,
                            'is_menu_header' => false
                        ];
                    }

                    $allItems[] = [
                        'menu_label_id' => $menuLabel->menu_label_id,
                        'menu_label' => $menuLabel->menu_label,
                        'menu' => [
                            'menu_id' => $menu->menu_id,
                            'encrypted_menu_id' => Crypt::encrypt($menu->menu_id),
                            'menu_title' => $menu->menu_title,
                            'submenus_count' => $menu->submenus->count(),
                        ],
                        'submenu' => null,
                        'is_header' => false,
                        'is_menu_header' => true
                    ];

                    foreach ($menu->submenus as $submenu) {
                        if (str_contains(strtolower($submenu->sub_menu_title), strtolower($search)) ||
                            str_contains(strtolower($submenu->sub_menu_icon), strtolower($search)) ||
                            str_contains(strtolower($submenu->created_by), strtolower($search))) {
                            $submenu->encrypted_id = Crypt::encrypt($submenu->sub_menu_id);
                            $submenu->encrypted_menu_id = Crypt::encrypt($submenu->menu_id);
                            $allItems[] = [
                                'menu_label_id' => $menuLabel->menu_label_id,
                                'menu_label' => $menuLabel->menu_label,
                                'menu' => null,
                                'submenu' => $submenu,
                                'is_header' => false,
                                'is_menu_header' => false,
                                'created_by' => $submenu->creator ? $submenu->creator->name : ($submenu->created_by ?: '-'),
                                'updated_by' => $submenu->updater ? $submenu->updater->name : ($submenu->updated_by ?: '-'),
                            ];
                        }
                    }
                }
            }

            // Include menu label if it has matching menus or if the label itself matches
            if ($includeMenuLabel || $menuLabel->menus->some(function ($menu) use ($search) {
                return str_contains(strtolower($menu->menu_title), strtolower($search)) ||
                    $menu->submenus->some(function ($submenu) use ($search) {
                        return str_contains(strtolower($submenu->sub_menu_title), strtolower($search)) ||
                                str_contains(strtolower($submenu->sub_menu_icon), strtolower($search)) ||
                                str_contains(strtolower($submenu->created_by), strtolower($search));
                    });
            })) {
                if (!$allItems->contains('menu_label_id', $menuLabel->menu_label_id)) {
                    $allItems[] = [
                        'menu_label_id' => $menuLabel->menu_label_id,
                        'menu_label' => $menuLabel->menu_label,
                        'menu' => null,
                        'submenu' => null,
                        'is_header' => true,
                        'is_menu_header' => false
                    ];
                }
            }
        }

        // Pagination parameters
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $totalItems = $allItems->count();
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($currentPage - 1) * $perPage;

        // Slice items for the current page
        $paginatedItems = $allItems->slice($offset, $perPage);
        $displayedMenuLabels = $paginatedItems->where('is_header', true)->pluck('menu_label_id')->unique();
        $displayedMenus = $paginatedItems->where('is_menu_header', true)->pluck('menu.menu_id')->flatten()->unique();
        $totalSubmenuCount = Submenu::count();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems,
            $totalItems,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        if ($request->ajax()) {
            return response()->json([
                'menuLabels' => $query->pluck('menu_label', 'menu_label_id')->all(),
                'submenus' => $paginatedItems->values()->all(),
                'totalSubMenus' => $totalItems,
                'pagination' => (string) $paginator->appends(['sub_menu_search_data' => $search])->links(),
                'totalSubmenuCount' => $totalSubmenuCount
            ]);
        }
        return view('admin.menus.submenus', compact('query', 'paginatedItems', 'totalItems', 'paginator', 'totalSubmenuCount'));
    }
    function AddSubMenu($menu_id,Request $request){
        $mode = 'add';
        $menu_id = Crypt::decrypt($menu_id);
        if ($request->isMethod('post')) {
            //$input = $request->all();
            //dd($input);die;     
            $validator = Validator::make($request->all(), [
                'sub_menu_title.*' => 'required',
                'sub_menu_icon.*' => 'required',
                //'sub_menu_route.*' => 'required',
            ], [
                'sub_menu_title.*.required' => 'The submenu title is required.',
                'sub_menu_icon.*.required' => 'The submenu icon is required.',
                //'sub_menu_route.*.required' => 'The submenu route is required.',
            ]);     
            
            if ($validator->fails()) {
                $errors = $validator->errors();
                $formattedErrors = [];
                if ($errors->has('sub_menu_title.*')) {
                    $formattedErrors['sub_menu_title'] = ['The submenu title is required.'];
                }
                if ($errors->has('sub_menu_icon.*')) {
                    $formattedErrors['sub_menu_icon'] = ['The submenu icon is required.'];
                }
                /*if ($errors->has('sub_menu_route.*')) {
                    $formattedErrors['sub_menu_route'] = ['The submenu route is required.Menu route is the page redirection for submenu.'];
                }*/
                return response()->json(['errors' => $formattedErrors], 422);
            }

            $sub_menu_order = $request->sub_menu_order;
            $sub_menu_title = $request->sub_menu_title;
            $sub_menu_icon = $request->sub_menu_icon;
            $sub_menu_route = $request->sub_menu_route;
            $submenu_publish = $request->submenu_publish;
            $admin_submenu = $request->admin_submenu;
            $sub_menu_sequence = $request->sub_menu_sequence;

            //$insertData = [];    
            foreach ($sub_menu_order as $key => $order) {
                /*$insertData[] = [
                    'menu_id' => $menu_id,
                    'sub_menu_title' => $sub_menu_title[$key],
                    'sub_menu_icon' => $sub_menu_icon[$key],
                    'sub_menu_route' => $sub_menu_route[$key],
                    'sub_menu_order' => $sub_menu_sequence[$key],
                    'publish_submenu' => isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0,
                    'only_admin_submenu' => isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0,
                    'created_on' => now(),
                    'created_by' => 'Admin',
                ];*/

                $submenu = new Submenu();
                $submenu->menu_id = $menu_id;
                $submenu->sub_menu_title = $sub_menu_title[$key];
                $submenu->sub_menu_icon = $sub_menu_icon[$key];
                $submenu->sub_menu_route = $sub_menu_route[$key];
                $submenu->sub_menu_order = $sub_menu_sequence[$key];
                $submenu->publish_submenu = isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0;
                $submenu->only_admin_submenu = isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0;
                $submenu->created_on = now();
                $submenu->created_by = Auth::id();
                $submenu->save();
            }
            // Redirect with a success message
            return redirect()->route('submenu.submenus')->with('success', 'Submenu(s) added successfully!');
        }
        $getMenuName = Menu::where('menu_id', $menu_id)->get();
        //return view('admin.menus.addSubMenus', compact('menu_id', 'getMenuName','mode'));
        return view('admin.menus.addSubMenus', compact('menu_id', 'getMenuName','mode'));
    }
    function EditSubMenu($menu_id,Request $request){
        $mode = 'edit';
        $menu_id = Crypt::decrypt($menu_id);
        try {
            $submenuEdit = Submenu::where('menu_id', $menu_id)->orderBy('sub_menu_order', 'asc')->get();
            $submenuEditCount = $submenuEdit->count();
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'sub_menu_title.*' => 'required',
                    'sub_menu_icon.*' => 'required',
                    //'sub_menu_route.*' => 'required',
                ], [
                    'sub_menu_title.*.required' => 'The submenu title is required.',
                    'sub_menu_icon.*.required' => 'The submenu icon is required.',
                    //'sub_menu_route.*.required' => 'The submenu route is required.',
                ]);                     
                if ($validator->fails()) {
                    $errors = $validator->errors();
                    $formattedErrors = [];
                    if ($errors->has('sub_menu_title.*')) {
                        $formattedErrors['sub_menu_title'] = ['The submenu title is required.'];
                    }
                    if ($errors->has('sub_menu_icon.*')) {
                        $formattedErrors['sub_menu_icon'] = ['The submenu icon is required.'];
                    }
                    /*if ($errors->has('sub_menu_route.*')) {
                        $formattedErrors['sub_menu_route'] = ['The submenu route is required.Menu route is the page redirection for submenu.'];
                    }*/
                    return response()->json(['errors' => $formattedErrors], 422);
                }

                $sub_menu_order = $request->sub_menu_order;
                $sub_menu_title = $request->sub_menu_title;
                $sub_menu_icon = $request->sub_menu_icon;
                $sub_menu_route = $request->sub_menu_route;
                $submenu_publish = $request->submenu_publish;
                $admin_submenu = $request->admin_submenu;
                $sub_menu_sequence = $request->sub_menu_sequence;

                if($sub_menu_order){
                    foreach ($sub_menu_order as $key => $order) {
                        $hasChanges = false;
                        /*$insertData[] = [
                            'menu_id' => $menu_id,
                            'sub_menu_title' => $sub_menu_title[$key],
                            'sub_menu_icon' => $sub_menu_icon[$key],
                            'sub_menu_route' => $sub_menu_route[$key],
                            'sub_menu_order' => $sub_menu_sequence[$key],
                            'publish_submenu' => isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0,
                            'only_admin_submenu' => isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0,
                            'created_on' => now(),
                            'created_by' => 'Admin',
                        ];*/   

                        if (isset($submenuEdit[$key])) {                        
                            // Update existing menu
                            $submenu = $submenuEdit[$key];
                            if ($submenu->sub_menu_title != $sub_menu_title[$key] ||
                                $submenu->sub_menu_icon != $sub_menu_icon[$key] ||
                                $submenu->sub_menu_route != $sub_menu_route[$key] ||
                                $submenu->sub_menu_order != $sub_menu_sequence[$key] ||
                                $submenu->publish_submenu != (isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0) ||
                                $submenu->only_admin_submenu != (isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0)) {
                                $hasChanges = true;
                            }
                            if ($hasChanges) {
                                $submenu->sub_menu_title = $sub_menu_title[$key];
                                $submenu->sub_menu_icon = $sub_menu_icon[$key];
                                $submenu->sub_menu_route = $sub_menu_route[$key];
                                $submenu->sub_menu_order = $sub_menu_sequence[$key];
                                $submenu->publish_submenu = isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0;
                                $submenu->only_admin_submenu = isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0;
                                $submenu->updated_on = now();
                                $submenu->updated_by = Auth::id();
                                $submenu->save();
                            }
                        } else {
                            // Add new menu
                            /*Menu::create([
                                'menu_id' => $menu_id,
                                'sub_menu_title' => $sub_menu_title[$key],
                                'sub_menu_icon' => $sub_menu_icon[$key],
                                'sub_menu_route' => $sub_menu_route[$key],
                                'sub_menu_order' => $sub_menu_sequence[$key],
                                'publish_submenu' => isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0,
                                'only_admin_submenu' => isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0,
                                'created_on' => now(),
                                'created_by' => 'Admin',
                            ]);*/
        
                            $submenu = new Submenu();
                            $submenu->menu_id = $menu_id;
                            $submenu->sub_menu_title = $sub_menu_title[$key];
                            $submenu->sub_menu_icon = $sub_menu_icon[$key];
                            $submenu->sub_menu_route = $sub_menu_route[$key];
                            $submenu->sub_menu_order = $sub_menu_sequence[$key];
                            $submenu->publish_submenu = isset($submenu_publish[$key]) ? $submenu_publish[$key] : 0;
                            $submenu->only_admin_submenu = isset($admin_submenu[$key]) ? $admin_submenu[$key] : 0;
                            $submenu->created_on = now();
                            $submenu->created_by = Auth::id();
                            $submenu->save();
                        }
                    }
                }
                
                // Redirect with a success message
                return redirect()->route('submenu.submenus')->with('info', 'Submenu(s) updated successfully!');
            }
            $getMenuName = Menu::where('menu_id', $menu_id)->get();
            return view('admin.menus.addSubMenus', compact('submenuEdit', 'getMenuName','submenuEditCount','mode','menu_id'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('submenu.submenus')->with('error', 'Invalid Submenu ID');
        }
    }
    function DeleteSubMenu(Request $request){
        $ids = $request->input('sub_menu_ids');   
        foreach ($ids as $id) {
            try {
                $decryptedId = Crypt::decrypt($id);
                $submenu = Submenu::find($decryptedId);
                if ($submenu) {
                    $submenu->delete();
                }
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->route('submenu.submenus')->with('danger', 'Failed to delete some submenu(s) due to invalid data.');
            }
        } 
        return redirect()->route('submenu.submenus')->with('danger', 'Selected role(s) deleted successfully.');
    }
    function SelectedSubMenuRowDelete(Request $request){
        //$input = $request->all();                
        //dd($input);die;
        $submenuIds = $request->input('sub_menu_ids'); // commented on 26-09-2025 //
        //$submenuIds = $request->input('menu_ids');
        foreach ($submenuIds as $submenuId) {
            // Delete related submenus first
            //Submenu::where('menu_id', $submenuId)->delete();
            Submenu::where('sub_menu_id', $submenuId)->delete();
        }
        return response()->json(['message' => 'Submenu item(s) deleted successfully.']);
    }
    function getPermissions(Request $request){
        $clicked_menu = $request->input('clicked_menu');
        $clicked_submenu = $request->input('clicked_submenu');
        $userSession = session('userSession');
        $sess_role_id = $userSession['user']['role_id'];
        //$sess_role_id = session('userSession.role_id');

        \Log::info('clicked_menu: ' . $clicked_menu);
        \Log::info('clicked_submenu: ' . $clicked_submenu);
        \Log::info('sess_role_id: ' . $sess_role_id);

        // Fetch permissions for the session role
        $query = RolePermission::where('role_id', $sess_role_id)->where('menu_id', $clicked_menu);
        if ($clicked_submenu !== 'NULL') {
            $query->where('sub_menu_id', $clicked_submenu);
        }
        $permission = $query->first();
        \Log::info('SQL Query: ' . $query->toSql());
        \Log::info('Bindings: ', $query->getBindings());

        if ($permission) {
            \Log::info('Permission:', $permission->toArray());
            $can_add = $permission->can_add;
            $can_edit = $permission->can_edit;
            $can_delete = $permission->can_delete;
            $can_view = $permission->can_view;
        } else {
            \Log::info('No permission found.');
            $can_add = $can_edit = $can_delete = $can_view = false;
        }
        if ($request->ajax()) {
            return response()->json([
                //'roles' => $roles,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu
            ]);
        }
    }
}
