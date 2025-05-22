<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ExecutionController;
use App\Http\Controllers\MenusController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RolePermissions;
use App\Http\Controllers\ProjectModuleController;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\DefectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectAssignmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*Route::get('/', function () {
    return view('authentication.login');
})->name('login')->middleware('guest');*/


// Define a fallback route


// Define the Under Construction route outside the middleware group
/*Route::get('/under-development', function () {
    return view('admin.under-development');
})->name('under-development');

// Define a fallback route
Route::get('/fallback', function () {
    return redirect()->route('under-development');
})->name('fallback');*/

Route::middleware(['guest','PreventBackHistory'])->group(function () {
    Route::get('/', function () {
        return view('authentication.login');
    })->name('login');

    Route::post('admin/authenticate', [LoginController::class, 'Authenticate'])->name('admin.authenticate');
});

Route::middleware(['auth.user','check.route.exists','PreventBackHistory'])->group(function () {

    Route::get('/under-development', function () {
        return view('admin.under-development');
    })->name('under-development'); 

    Route::get('/fallback', function () {
        return redirect()->route('under-development');
    })->name('fallback');

    //Route::post('admin/authenticate',[LoginController::class,'Authenticate'])->name('admin.authenticate');
          
    Route::get('/logout',[LoginController::class,'Logout'])->name('logout');
    Route::get('/dashboard',[DashboardController::class,'Dashboard'])->name('dashboard');
    Route::get('/home',[HomeController::class,'index'])->name('home');
    Route::post('admin/localStorageUpdate',[LoginController::class,'UpdateLocalData'])->name('admin.localStorageUpdate'); // commented bcz know idea from where and when it is called //

    // ROLE ROUTES //
    //Route::get('role/roles',[RoleController::class,'Roles'])->name('role.roles');
    //Route::post('role/roles', [RoleController::class, 'Roles'])->name('role.roles');
    Route::match(['get', 'post'], 'role/roles', [RoleController::class, 'Roles'])->name('role.roles');
    Route::match(['get', 'post'], 'role/addRole', [RoleController::class, 'AddRole'])->name('role.addRole');
    Route::match(['get', 'post'], 'role/editRole/{role_id}',[RoleController::class,'EditRole'])->name('role.editRole');
    Route::post('role/deleteRole',[RoleController::class,'DeleteRole'])->name('role.deleteRole');

    // USER ROUTES //
    //Route::get('user/users',[UserController::class,'Users'])->name('user.users');
    Route::match(['get', 'post'], 'user/users',[UserController::class,'Users'])->name('user.users');
    Route::match(['get', 'post'], 'user/addUser', [UserController::class, 'AddUser'])->name('user.addUser');
    Route::match(['get', 'post'], 'user/editUser/{user_id}',[UserController::class,'EditUser'])->name('user.editUser');
    Route::match(['get', 'post'], 'user/viewUser/{user_id}',[UserController::class,'ViewUser'])->name('user.viewUser');
    Route::post('user/deleteUser',[UserController::class,'DeleteUser'])->name('user.deleteUser');
    Route::post('user/notificationSign', [UserController::class,'NotificationSign'])->name('user.notificationSign');
    Route::post('user/seenNotification', [UserController::class,'SeenNotification'])->name('user.seenNotification');
    //Route::get('admin/SendUserEmail/{user_id}',[UserController::class,'SendUserEmail'])->name('admin.SendUserEmail');

    // CLIENT ROUTES //
    //Route::get('client/clients',[ClientController::class,'Clients'])->name('client.clients');
    Route::match(['get', 'post'], 'client/clients',[ClientController::class,'Clients'])->name('client.clients');
    Route::match(['get', 'post'], 'client/addClient', [ClientController::class, 'AddClient'])->name('client.addClient');
    Route::match(['get', 'post'], 'client/editClient/{client_id}',[ClientController::class,'EditClient'])->name('client.editClient');
    Route::match(['get', 'post'], 'client/viewClient/{client_id}',[ClientController::class,'ViewClient'])->name('client.viewClient');
    Route::post('client/deleteClient',[ClientController::class,'DeleteClient'])->name('client.deleteClient');

    // MENULABEL ROUTES //
    //Route::get('menulabel/menulabels',[MenusController::class,'MenuLabels'])->name('menulabel.menulabels');
    Route::match(['get', 'post'], 'menulabel/menulabels',[MenusController::class,'MenuLabels'])->name('menulabel.menulabels');
    Route::match(['get', 'post'], 'menulabel/addMenuLabel', [MenusController::class, 'AddMenuLabel'])->name('menulabel.addMenuLabel');
    //Route::get('/menu-label/{menu_label_id}', [MenusController::class, 'getMenuLabel'])->name('menu-label.get');
    Route::match(['get', 'post'], 'menulabel/editMenuLabel/{menu_label_id}', [MenusController::class, 'EditMenuLabel'])->name('menulabel.editMenuLabel');
    Route::post('menulabel/deleteMenuLabel',[MenusController::class,'DeleteMenuLabel'])->name('menulabel.deleteMenuLabel');

    // MENU ROUTES //
    //Route::get('menu/menus',[MenusController::class,'Menus'])->name('menu.menus');
    Route::match(['get', 'post'], 'menu/menus',[MenusController::class,'Menus'])->name('menu.menus');
    Route::match(['get', 'post'], 'menu/addMenu/{menu_label_id}', [MenusController::class, 'AddMenu'])->name('menu.addMenu');
    Route::match(['get', 'post'], 'menu/editMenu/{menu_label_id}', [MenusController::class, 'EditMenu'])->name('menu.editMenu');
    Route::post('menu/deleteMenu',[MenusController::class,'DeleteMenu'])->name('menu.deleteMenu');
    Route::post('menu/deleteSelectedMenuRow', [MenusController::class, 'SelectedMenuRowDelete'])->name('menu.deleteSelectedMenuRow');
    //Route::get('menu/master_config',[MenusController::class,'MasterConfig'])->name('menu.master_config');
    Route::match(['get', 'post'],'menu/master_config',[MenusController::class,'MasterConfig'])->name('menu.master_config');
    //Route::post('menus/clickedMenu',[MenusController::class,'ClickedMenu'])->name('menu.clickedMenu');
    Route::post('menu/storesessionStorageData',[MenusController::class,'getPermissions'])->name('menu.storesessionStorageData');
    //Route::post('menu/check-permission', [MenusController::class, 'checkPermission'])->name('menu.check-permission');
    
    // SUBMENU ROUTES //
    Route::get('submenu/submenus',[MenusController::class,'Submenus'])->name('submenu.submenus');
    Route::match(['get', 'post'], 'submenu/addSubMenu/{menu_id}', [MenusController::class, 'AddSubMenu'])->name('submenu.addSubMenu');
    Route::match(['get', 'post'], 'submenu/editSubMenu/{menu_id}', [MenusController::class, 'EditSubMenu'])->name('submenu.editSubMenu');
    Route::post('submenu/deleteSubMenu',[MenusController::class,'DeleteSubMenu'])->name('submenu.deleteSubMenu');
    Route::post('submenu/deleteSelectedSubMenuRow', [MenusController::class, 'SelectedSubMenuRowDelete'])->name('submenu.deleteSelectedSubMenuRow');

    // ROLES & PERMISSIONS ROUTES //
    //Route::get('permission/permissions',[RolePermissions::class,'RolePermissions'])->name('permission.permissions');
    Route::match(['get', 'post'],'permission/permissions',[RolePermissions::class,'RolePermissions'])->name('permission.permissions');
    Route::match(['get', 'post'],'permission/role_permission/{role_id}',[RolePermissions::class,'Permissions'])->name('permission.role_permission');
    Route::match(['get', 'post'],'permission/change_permission/{role_id}',[RolePermissions::class,'ChangePermissions'])->name('permission.change_permission');

    // PROJECT MANAGEMENT ROUTES //
    // PROJECT ROUTES //
    //Route::get('project/projects', [ProjectController::class, 'Projects'])->name('project.projects');
    Route::match(['get', 'post'], 'project/projects', [ProjectController::class, 'Projects'])->name('project.projects');
    Route::match(['get', 'post'], 'project/addProject', [ProjectController::class,'AddProject'])->name('project.addProject');
    Route::match(['get', 'post'], 'project/editProject/{project_id}', [ProjectController::class,'EditProject'])->name('project.editProject');
    Route::match(['get', 'post'], 'project/viewProject/{project_id}',[ProjectController::class,'ViewProject'])->name('project.viewProject');
    Route::post('project/deleteProject', [ProjectController::class,'DeleteProject'])->name('project.deleteProject');
    //Route::get('assignProject',[ProjectController::class,'AssignProject'])->name('assignProject');
    
    Route::post('projects/getModules', [ProjectModuleController::class,'getProjectModules'])->name('projects.getModules');
    Route::post('projects/getModulesassigned', [ProjectModuleController::class,'getModulesassigned'])->name('projects.getModulesassigned');
    Route::post('roles/getDevelopers', [RoleController::class,'GetDevelopers'])->name('roles.getDevelopers');
    Route::post('roles/getTesters', [RoleController::class,'GetTesters'])->name('roles.getTesters');

    //Route::post('roles/getProjDevelopers', [RoleController::class,'GetProjectDevelopers'])->name('roles.getProjDevelopers');
    //Route::post('roles/getProjTesters', [RoleController::class,'GetProjectTesters'])->name('roles.getProjTesters');
    Route::post('roles/getProjUsers',[RoleController::class,'GetProjectUsers'])->name('roles.getProjUsers');;
    Route::match(['get', 'post'], 'projects/assignProject', [ProjectAssignmentController::class,'ListAssignedProject'])->name('projects.assignProject');
    Route::match(['get', 'post'], 'projects/assignProjectToUser', [ProjectAssignmentController::class,'AssigneProject'])->name('projects.assignProjectToUser');
    //Route::match(['get', 'post'], 'projects/assignProject',[ProjectAssignmentController::class,'AssignProject'])->name('projects.assignProject');
    Route::post('projects/DelProjAssigned', [ProjectAssignmentController::class,'DeleteAssignedProject'])->name('projects.DelProjAssigned');
    Route::post('roels/getassignedUsers',[ProjectAssignmentController::class,'GetassignedUsers'])->name('roles.getassignedUsers');
    Route::post('project/deleteAssignedUser', [ProjectAssignmentController::class,'DelAssignedUsers'])->name('project.deleteAssignedUser');
    Route::post('project/changeProjectUser', [ProjectAssignmentController::class,'ChangedAssignedUsers'])->name('project.changeProjectUser');
    Route::match(['get','post'], 'projects/ProjectAssign/{user_id}/{role_id}', [ProjectAssignmentController::class, 'Project_Assign'])->name('projects.ProjectAssign');
    Route::match(['get', 'post'], 'projects/ViewProjectAssign/{user_id}/{role_id}',[ProjectController::class,'ViewProjectAssign'])->name('projects.ViewProjectAssign');
    

    // PROJECT MODULE ROUTES //
    //Route::get('project_module/project_modules', [ProjectModuleController::class, 'Project_modules'])->name('project_module.project_modules');
    Route::match(['get', 'post'], 'project_module/project_modules', [ProjectModuleController::class, 'Project_modules'])->name('project_module.project_modules');
    Route::match(['get', 'post'], 'project_module/addProjectModule', [ProjectModuleController::class,'AddProjectModule'])->name('project_module.addProjectModule');
    Route::match(['get', 'post'], 'project_module/editProjectModule/{project_module_id}', [ProjectModuleController::class,'EditProjectModule'])->name('project_module.editProjectModule');
    Route::post('project_module/deleteProjectModule', [ProjectModuleController::class,'DeleteProjectModule'])->name('project_module.deleteProjectModule');


    // TEST CASE MANAGEMENT ROUTES //
    // category //
    //Route::get('testcase/testcase_category', [TestCaseController::class, 'Testcase_categories'])->name('testcase.testcase_category'); 
    Route::match(['get', 'post'], 'testcase/testcase_category', [TestCaseController::class, 'Testcase_categories'])->name('testcase.testcase_category');    
    Route::match(['get', 'post'], 'testcase/addTcaseCategory', [TestCaseController::class,'AddTcaseCategory'])->name('testcase.addTcaseCategory');
    Route::match(['get', 'post'], 'testcase/editTcaseCategory/{tc_category_id}', [TestCaseController::class,'EditTcaseCategory'])->name('testcase.editTcaseCategory');
    Route::post('testcase/deleteTcaseCategory', [TestCaseController::class,'TcaseCategoryDelete'])->name('testcase.deleteTcaseCategory');
    
    // priority //
    //Route::get('testcase/testcase_priority', [TestCaseController::class, 'Testcase_priorities'])->name('testcase.testcase_priority');
    Route::match(['get', 'post'], 'testcase/testcase_priority', [TestCaseController::class, 'Testcase_priorities'])->name('testcase.testcase_priority');
    Route::match(['get', 'post'], 'testcase/addTcasePriority', [TestCaseController::class,'AddTcasePriority'])->name('testcase.addTcasePriority');
    Route::match(['get', 'post'], 'testcase/editTcasePriority/{tcase_pri_id}', [TestCaseController::class,'EditTcasePriority'])->name('testcase.editTcasePriority');
    Route::post('testcase/deleteTcasePriority', [TestCaseController::class,'TcasePriorityDelete'])->name('testcase.deleteTcasePriority');

    // testcases //
    Route::match(['get', 'post'], 'testcase/testcases', [TestCaseController::class, 'Testcases'])->name('testcase.testcases');
    Route::match(['get', 'post'], 'testcase/addTestcase', [TestCaseController::class,'AddTestcase'])->name('testcase.addTestcase');
    Route::match(['get', 'post'], 'testcase/editTestcase/{test_case_id}', [TestCaseController::class,'EditTestcase'])->name('testcase.editTestcase');
    Route::match(['get', 'post'], 'testcase/viewTestcase/{test_case_id}', [TestCaseController::class,'ViewTestcase'])->name('testcase.viewTestcase');
    Route::match(['get', 'post'], 'testcase/viewTestcaseAttachment/{test_case_id}', [TestCaseController::class,'ViewTestcaseAttachment'])->name('testcase.viewTestcaseAttachment');
    Route::post('testcases/DelTestcases', [TestCaseController::class,'TestcaseDelete'])->name('testcases.DelTestcases');
    Route::match(['get', 'post'], 'testcase/deleteAttachmentId/{testcase_attachment_id}', [TestCaseController::class,'DeleteTestcaseAttachmentByID'])->name('testcase.deleteAttachmentId');
    Route::match(['get', 'post'], 'testcase/saveComment', [TestcaseController::class, 'saveTCaseComment'])->name('testcase.saveComment');
    Route::post('testcase/deletecomment', [TestcaseController::class, 'DeleteComment'])->name('testcase.deletecomment');
    Route::post('testcase/changeDate/{test_case_id}/{expected_execution_date}',[TestCaseController::class, 'ChangeDate'])->name('testcase.changeDate');
    Route::post('testcase/changeExpExecutionDate',[TestCaseController::class, 'UpdateExpExeDate'])->name('testcase.changeExpExecutionDate');

    // EXECUTION MANAGEMENT ROUTES //
    Route::match(['get', 'post'], 'execution/executions', [ExecutionController::class, 'Executions'])->name('execution.executions');
    Route::match(['get', 'post'], 'execution/addExecution/{test_case_id}',[ExecutionController::class, 'AddExecution'])->name('execution.addExecution');
    Route::match(['get', 'post'], 'execution/editExecution/{execution_id}/{test_case_id}',[ExecutionController::class, 'EditExecution'])->name('execution.editExecution');
    Route::post('execution/DelExecutions',[ExecutionController::class,'DeleteExecutions'])->name('execution.DelExecutions');
    Route::match(['get', 'post'], 'execution/viewExecutionAttachment/{execution_id}', [ExecutionController::class,'ViewExecutionAttachment'])->name('execution.viewExecutionAttachment');
    Route::match(['get', 'post'], 'execution/deleteExecAttachmentId/{execution_attachment_id}', [ExecutionController::class,'DeleteExecutionAttachmentByID'])->name('execution.deleteExecAttachmentId');
    Route::match(['get', 'post'], 'execution/saveExecutionComment', [ExecutionController::class, 'saveExecutionComment'])->name('execution.saveExecutionComment');
    Route::post('execution/deleteexecutioncomment', [ExecutionController::class, 'DeleteCExecomment'])->name('execution.deleteexecutioncomment');
    Route::match(['get', 'post'], 'execution/viewExecution/{execution_id}/{test_case_id}', [ExecutionController::class,'ViewExecution'])->name('execution.viewExecution');
    
    // status //
    //Route::get('execution/execution_status', [ExecutionController::class, 'Execution_status'])->name('execution.execution_status');
/*    Route::match(['get', 'post'], 'execution/execution_status', [ExecutionController::class, 'Execution_status'])->name('execution.execution_status');
    Route::match(['get', 'post'], 'execution/addExeStatus', [ExecutionController::class,'AddExecutionStatus'])->name('execution.addExeStatus');
    Route::match(['get', 'post'], 'execution/editExeStatus/{exe_status_id}', [ExecutionController::class,'EditExecutionStatus'])->name('execution.editExeStatus');
    Route::post('execution/deleteExeStatus', [ExecutionController::class,'ExecutionStatusDelete'])->name('execution.deleteExeStatus');
*/

    Route::match(['get', 'post'], 'testcase/testcase_status', [TestCaseController::class, 'Testcase_status'])->name('testcase.testcase_status');
    Route::match(['get', 'post'], 'testcase/addTestcaseStatus', [TestCaseController::class,'AddTestcaseStatus'])->name('testcase.addTestcaseStatus');
    Route::match(['get', 'post'], 'testcase/editTestcaseStatus/{testcase_status_id}', [TestCaseController::class,'EditTestcaseStatus'])->name('testcase.editTestcaseStatus');
    Route::post('testcase/deleteTestcaseStatus', [TestCaseController::class,'TestcaseStatusDelete'])->name('testcase.deleteTestcaseStatus');

    // DEFECT MANAGEMENT ROUTES //
    // priority //
    //Route::get('defect/defect_priority', [DefectController::class, 'Defect_priorities'])->name('defect.defect_priority');
    Route::match(['get', 'post'], 'defect/defect_priority', [DefectController::class, 'Defect_priorities'])->name('defect.defect_priority');
    Route::match(['get', 'post'], 'defect/addDefectPriority', [DefectController::class,'AddDefectPriority'])->name('defect.addDefectPriority');
    Route::match(['get', 'post'], 'defect/editDefectPriority/{defect_pri_id}', [DefectController::class,'EditDefectPriority'])->name('defect.editDefectPriority');
    Route::post('defect/deleteDefectPriority', [DefectController::class,'DefectPriorityDelete'])->name('defect.deleteDefectPriority');
    
    // severity //
    //Route::get('defect/defect_severity', [DefectController::class, 'Defect_severities'])->name('defect.defect_severity');
    Route::match(['get', 'post'], 'defect/defect_severity', [DefectController::class, 'Defect_severities'])->name('defect.defect_severity');
    Route::match(['get', 'post'], 'defect/addDefectSeverity', [DefectController::class,'AddDefectSeverity'])->name('defect.addDefectSeverity');
    Route::match(['get', 'post'], 'defect/editDefectSeverity/{defect_sev_id}', [DefectController::class,'EditDefectSeverity'])->name('defect.editDefectSeverity');
    Route::post('defect/deleteDefectSeverity', [DefectController::class,'DefectSeverityDelete'])->name('defect.deleteDefectSeverity');

    // status //
    //Route::get('defect/defect_status', [DefectController::class, 'Defect_status'])->name('defect.defect_status');
    Route::match(['get', 'post'], 'defect/defect_status', [DefectController::class, 'Defect_status'])->name('defect.defect_status');
    Route::match(['get', 'post'], 'defect/addDefectStatus', [DefectController::class,'AddDefectStatus'])->name('defect.addDefectStatus');
    Route::match(['get', 'post'], 'defect/editDefectStatus/{defect_status_id}', [DefectController::class,'EditDefectStatus'])->name('defect.editDefectStatus');
    Route::post('defect/deleteDefectStatus', [DefectController::class,'DefectStatusDelete'])->name('defect.deleteDefectStatus');

    // type //
    Route::match(['get', 'post'], 'defect/defect_type', [DefectController::class, 'Defect_type'])->name('defect.defect_type');
    Route::match(['get', 'post'], 'defect/addDefectType', [DefectController::class,'AddDefectType'])->name('defect.addDefectType');
    Route::match(['get', 'post'], 'defect/editDefectType/{defect_type_id}', [DefectController::class,'EditDefectType'])->name('defect.editDefectType');
    Route::post('defect/deleteDefectType', [DefectController::class,'DefectTypeDelete'])->name('defect.deleteDefectType');
    
    
    Route::post('admin/updateSession',[LoginController::class,'UpdateSession'])->name('admin.update.session');
    Route::get('/getSessionData', [LoginController::class, 'getSessionData'])->name('getSessionData');

    Route::get('/notifications', [UserController::class, 'projectAssignmentNotifications'])->name('notifications');

}); 
