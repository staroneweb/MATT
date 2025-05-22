<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;


use App\Models\Testcase;
use App\Models\Execution;
use App\Models\ExecutionComment;
use App\Models\ExecutionAttachment;
use App\Models\Testcase_category;
use App\Models\Testcase_priority;
use App\Models\Testcase_status;
use App\Models\TestcaseAttachment;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Testcase_comment;
use App\Models\TestcaseExpDate;

class ExecutionController extends Controller{
    function Executions(Request $request){
        $user = Auth::user();
        $role = $user->role->role_name;
        $clicked_menu = $request->input('clicked_menu');;
        $clicked_submenu = $request->input('clicked_submenu');
        $testcase_status = $request->input('testcase_status');
        $search = $request->input('execution_search_data');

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

        //$newTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['New', 'new'])->first();
        //$testcase_status_id = $newTcaseStatusQry->testcase_status_id;
        $executionCount = Execution::count();
        $testcaseStatus = Testcase_status::get();

        $ExecutionQuery = Testcase::query()->select([
            'executions.*',
            'testcases.test_case_id',
            'testcases.testcase_number',
            'testcases.test_case_title',
            'testcases.test_case_desc',
            'testcases.testcase_version',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'tcs.testcase_status as exe_tc_status',
            DB::raw('(SELECT COUNT(*) FROM executions WHERE executions.test_case_id = testcases.test_case_id) as execution_count'),
            DB::raw('(SELECT COUNT(*) FROM execution_attachments WHERE execution_attachments.execution_id = executions.execution_id) as execution_attachment_count'),
            DB::raw('(SELECT name FROM users WHERE users.user_id = executions.executed_by) as exe_createdby'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = executions.updated_by) as exe_updatedby'),       
        ])->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
        ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
        ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
        ->leftJoin('executions','executions.test_case_id','=','testcases.test_case_id')
        ->leftJoin('testcase_status as tcs','tcs.testcase_status_id','=','executions.testcase_status_id');

        //->where('testcases.testcase_status_id',$testcase_status_id);

        if ($search) {
            $ExecutionQuery->where(function ($query) use ($search) {
                $query->where('testcases.testcase_number', 'like', '%' . $search . '%')
                      ->orWhere('testcases.test_case_title', 'like', '%' . $search . '%')
                      ->orWhere('testcases.test_case_desc', 'like', '%' . $search . '%')
                      ->orWhere('projects.project_name', 'like', '%' . $search . '%')
                      ->orWhere('project_modules.module_name', 'like', '%' . $search . '%')
                      ->orWhere('testcase_categories.tc_category', 'like', '%' . $search . '%')
                      ->orWhere('testcase_priorities.tcase_priority', 'like', '%' . $search . '%')
                      ->orWhere('testcase_status.testcase_status', 'like', '%' . $search . '%');
    
            });
        }
        $ExecutionQuery->orderBy('testcases.test_case_id')->orderBy('testcases.testcase_number');
        $totalExecutions = $ExecutionQuery->count();
        $executions = $ExecutionQuery->paginate(10);

        if ($request->ajax()) {
            $executions->getCollection()->transform(function ($execution) {
                $execution->encrypted_id = Crypt::encrypt($execution->test_case_id);
                return $execution;
            });
    
            return response()->json([
                'totalExecutions' => $totalExecutions,
                'pagination' => (string) $executions->appends(['execution_search_data' => $request->execution_search_data,
                'search' => $search])->links(),
                'executions' => $executions,
                'clicked_menu' => $clicked_menu,
                'clicked_submenu' => $clicked_submenu,
                'can_add' => $can_add,
                'can_edit' => $can_edit,
                'can_delete' => $can_delete,
                'can_view' => $can_view
            ]);
        }
        return view('admin.executions.executions',compact('executions','totalExecutions','testcaseStatus','executionCount'));
    }
    function AddExecution($test_case_id,Request $request){
        if ($request->isMethod('post')) {
            //$input = $request->all();                
            //dd($input);die;

            $validator = Validator::make($request->all(), [
                'testcase_post_condition' => 'required',
                'testcase_actual_result' => 'required',
                'execution_status' => 'required',
                'editordata' => 'required',
                'file.*' => 'nullable|file|mimes:jpg,jpeg,png',
            ],
            [
                'testcase_post_condition.required' => 'Post condition is required.',
                'testcase_actual_result.required' => 'Actual result is required.',
                'execution_status.required' => 'Execution status is required',
                'editordata.required' => 'Steps and data is required.',
                'file.*.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $fetchTestcase = Testcase::findOrFail($test_case_id);
            $testcase_status_id = $fetchTestcase->testcase_status_id;

            $fetchTestcase->testcase_steps_and_data = $request->editordata;
            $fetchTestcase->testcase_post_condition = $request->testcase_post_condition;
            $fetchTestcase->testcase_actual_result = $request->testcase_actual_result;
            $fetchTestcase->updated_on = now();
            $fetchTestcase->updated_by = Auth::id();
            $fetchTestcase->save();

            $execution = new Execution();
            $execution->test_case_id = $test_case_id;
            $execution->testcase_status_id  = $testcase_status_id;
            $execution->execution_status = $request->execution_status;
            $execution->executed_by = Auth::id();
            $execution->execution_time = Carbon::now()->format('H:i:s');
            $execution->created_by = Auth::id();
            $execution->created_on = now();
            $execution->save();

            $lastInsertedId = $execution->execution_id;
            if ($request->filled('execution_comment')) {                
                $execution_comments = new ExecutionComment();
                $execution_comments->execution_id = $lastInsertedId;
                $execution_comments->test_case_id = $test_case_id;
                $execution_comments->execution_comment = $request->execution_comment;
                $execution_comments->comment_by = Auth::id();
                $execution_comments->comment_datetime = now();
                $execution_comments->created_by = Auth::id();
                $execution_comments->created_on = now();
                $execution_comments->save();
            }

            $uploadedPaths = [];
            if ($request->hasFile('file')) {
                $executionAttachmentDir = public_path('images/execution_attachments/');
                if (!File::exists($executionAttachmentDir)) {
                    Log::info('Creating directory: ' . $executionAttachmentDir);
                    File::makeDirectory($executionAttachmentDir, 0755, true);
                }
                try {
                    foreach ($request->file('file') as $file) {
                        if ($file->isValid()) { // Add validation check
                            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                            $filePath = $executionAttachmentDir . '/' . $imageName;
                            Log::info('Processing file: ' . $imageName);
                            
                            if ($file->move($executionAttachmentDir, $imageName)) {
                                Log::info('File moved successfully: ' . $imageName);
                                $relativePath = 'execution_attachments/' . $imageName;
                                $uploadedPaths[] = $relativePath;

                                // Store in testcase_attachments table
					            $execution_attachments = new ExecutionAttachment();
                                $execution_attachments->execution_id = $lastInsertedId; 
                                $execution_attachments->test_case_id = $test_case_id;
                                $execution_attachments->execution_attachment = 'execution_attachments/' . $imageName;
                                $execution_attachments->attached_by = Auth::id();
                                $execution_attachments->attached_on = now();
                                $execution_attachments->created_by = Auth::id();
                                $execution_attachments->created_on = now();
                                $execution_attachments->save();

                            }else{
                                Log::error('Failed to move file: ' . $imageName);
                            }
                        }else {
                            Log::error('Invalid file: ' . $file->getClientOriginalName());
                        }
                    }
                }catch (\Exception $e) {
                    Log::error('File upload error: ' . $e->getMessage());
                    return response()->json(['errors' => ['file' => 'Failed to move files: ' . $e->getMessage()]], 500);
                }

            }else{
                Log::error('No File uploaded ');
            }
            return redirect()->route('execution.executions')->with('success', 'Execution added successfully!');
        }
        $testcaseGet = Testcase::query()->with('creator', 'updater','tcase_commenter')->select([
            'testcases.*',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',    
            'testcase_comments.testcase_comment',
            'testcase_comments.comment_by as comment_by',
            'testcase_comments.comment_datetime as comment_datetime',  
            DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),     
        ])
        ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
        ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
        ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
        ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
        ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
        ->leftJoin('testcase_comments','testcase_comments.test_case_id','=','testcases.test_case_id')
        ->findOrFail($test_case_id);
        $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
        $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
        return view('admin.executions.addExecution',compact('testcaseGet','testcaseComments','testcaseExpDates'));
    }
    function ViewExecutionAttachment($execution_id,Request $request){
        $getExecAttachment = ExecutionAttachment::where('execution_id',$execution_id)->get();
        return response()->json(['execution_attchments'=>$getExecAttachment]);
    }
    function EditExecution($execution_id,$test_case_id,Request $request){
        try {
            $testcaseUpdate = Testcase::findOrFail($test_case_id);
            $execDataUpdate = Execution::findOrFail($execution_id);
            $executionEdit = Execution::query()->with(['exec_attachments','comments'])->select([
            'executions.execution_id',
            'executions.execution_time',
            'executions.execution_status',
            'executions.created_on as exe_create_dttm',
            'executions.updated_on as exe_update_dttm',
            'testcases.*',
            'projects.project_id',
            'projects.project_name',
            'project_modules.module_name',
            'testcase_categories.tc_category',
            'testcase_priorities.tcase_priority',
            'testcase_status.testcase_status',
            'execution_attachments.execution_attachment',
            'execution_comments.execution_comment',
            'execution_comments.comment_by as comment_by',
            'execution_comments.comment_datetime as comment_datetime',
            DB::raw('(SELECT COUNT(*) FROM testcase_attachments WHERE testcase_attachments.test_case_id = testcases.test_case_id) as attachments_count'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.created_by) as tc_createdby'),  
            DB::raw('(SELECT name FROM users WHERE users.user_id = testcases.updated_by) as tc_updatedby'),
            ])
            ->leftJoin('testcases','testcases.test_case_id','=','executions.test_case_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'testcases.project_id')
            ->leftJoin('project_modules', 'project_modules.project_module_id', '=', 'testcases.module_id')
            ->leftJoin('testcase_categories','testcase_categories.tc_category_id','=','testcases.testcase_category')
            ->leftJoin('testcase_priorities','testcase_priorities.tcase_pri_id','=','testcases.testcase_priority')
            ->leftJoin('testcase_status','testcase_status.testcase_status_id','=','testcases.testcase_status_id')
            ->leftJoin('execution_attachments','execution_attachments.execution_id','=','executions.execution_id')
            ->leftJoin('execution_comments','execution_comments.execution_id','=','executions.execution_id')
            ->where('executions.execution_id',$execution_id)->first();
            if ($request->isMethod('post')) {
                $input = $request->all();      
                if($request->execution_status=='Pass'){
                    $closedTcaseStatusQry = Testcase_status::whereIn('testcase_status', ['Closed', 'closed','CLOSED'])->first();
                    $closed_status_id = $closedTcaseStatusQry->testcase_status_id;
                    $testcase_status_id = $closed_status_id;
                }else{
                    $testcase_status_id = $executionEdit->testcase_status_id;
                }
                //echo "testcase_status_id ".$testcase_status_id;        
                //echo "<pre>";dd($input);echo "</pre>";
                $validator = Validator::make($request->all(), [
                    'testcase_post_condition' => 'required',
                    'testcase_actual_result' => 'required',
                    'execution_status' => 'required',
                    'editordata' => 'required',
                    'file.*' => 'nullable|file|mimes:jpg,jpeg,png',
                ],
                [
                    'testcase_post_condition.required' => 'Post condition is required.',
                    'testcase_actual_result.required' => 'Actual result is required.',
                    'execution_status.required' => 'Execution status is required',
                    'editordata.required' => 'Steps and data is required.',
                    'file.*.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
                ]);
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }

                $testcaseUpdate->testcase_post_condition = $request->testcase_post_condition;
                $testcaseUpdate->testcase_actual_result = $request->testcase_actual_result;
                $testcaseUpdate->testcase_steps_and_data = $request->editordata;
                $testcaseUpdate->updated_on = now();
                $testcaseUpdate->updated_by = Auth::id();
                $testcaseUpdate->save();

                $execDataUpdate->execution_id = $execution_id;  
                $execDataUpdate->test_case_id = $test_case_id; 
                $execDataUpdate->testcase_status_id = $testcase_status_id;
                $execDataUpdate->execution_status =  $request->execution_status;
                $execDataUpdate->updated_on = now();
                $execDataUpdate->updated_by = Auth::id();
                $execDataUpdate->save();
                //dd($execDataUpdate);

                if ($request->filled('execution_comment')) {
                    $execution_comments = new ExecutionComment();
                    $execution_comments->execution_id = $execution_id;  
                    $execution_comments->test_case_id = $test_case_id;          
                    $execution_comments->execution_comment = $request->execution_comment;
                    $execution_comments->comment_by = Auth::id();
                    $execution_comments->comment_datetime = now();
                    $execution_comments->created_by = Auth::id();
                    $execution_comments->created_on = now();
                    $execution_comments->save();
                }

                $uploadedPaths = [];
                if ($request->hasFile('file')) {
                    $executionAttachmentDir = public_path('images/execution_attachments/');
                    if (!File::exists($executionAttachmentDir)) {
                        Log::info('Creating directory: ' . $executionAttachmentDir);
                        File::makeDirectory($executionAttachmentDir, 0755, true);
                    }
                    try {
                        foreach ($request->file('file') as $file) {
                            if ($file->isValid()) { // Add validation check
                                $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                                
                                $filePath = $executionAttachmentDir . '/' . $imageName;
                                Log::info('Processing file: ' . $imageName);
                                // Move the file
                                if ($file->move($executionAttachmentDir, $imageName)) {
                                    Log::info('File moved successfully: ' . $imageName);
                                    $relativePath = 'execution_attachments/' . $imageName;
                                    $uploadedPaths[] = $relativePath;
                                    // Store in execution_attachments table
                                    $execution_attachments = new ExecutionAttachment();
                                    $execution_attachments->execution_id = $execution_id;  
                                    $execution_attachments->test_case_id = $test_case_id;                        
                                    $execution_attachments->execution_attachment = 'execution_attachments/' . $imageName;
                                    $execution_attachments->attached_by = Auth::id();
                                    $execution_attachments->attached_on = now();
                                    $execution_attachments->created_by = Auth::id();
                                    $execution_attachments->created_on = now();
                                    $execution_attachments->save();
                                } else {
                                    Log::error('Failed to move file: ' . $imageName);
                                }
                            } else {
                                Log::error('Invalid file: ' . $file->getClientOriginalName());
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('File upload error: ' . $e->getMessage());
                        return response()->json(['errors' => ['file' => 'Failed to move files: ' . $e->getMessage()]], 500);
                    }
                }
                return redirect()->route('execution.executions')->with('info', 'Execution updated successfully!');
            }
            $testcaseStatus = Testcase_status::get();
            $testcaseExpDates = TestcaseExpDate::where('test_case_id', $test_case_id)->with('datechanger')->get();
            $testcaseComments = Testcase::findOrFail($test_case_id)->comments()->with('commenter')->get();
            return view('admin.executions.editExecution',compact('executionEdit','testcaseStatus','testcaseExpDates','testcaseComments'));
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('execution.executions')->with('error', 'Invalid Execution ID');
        }
    }
    function DeleteExecutionAttachmentByID($execution_attachment_id,Request $request){
        try {
            $executionAttachment = ExecutionAttachment::findOrFail($execution_attachment_id);
            $exec_attachment = $executionAttachment->execution_attachment;
            $test_case_id = $executionAttachment->test_case_id;
            $execution_id = $executionAttachment->execution_id;
            if ($exec_attachment) {
                $file_path = public_path('images/' . $exec_attachment);
                if (file_exists($file_path)) {
                    unlink($file_path);
                } 
            }
            if ($executionAttachment) {
                $executionAttachment->delete();
            }
            return redirect()->route('execution.editExecution', ['execution_id' => $execution_id,'test_case_id' => $test_case_id])->with('success', 'Execution Attachment Deleted Successfully!');
        }catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('execution.editExecution', ['execution_id' => $execution_id,'test_case_id' => $test_case_id])->with('danger', 'Problem deleting execution attachment!');
        }   
    }
    function saveExecutionComment(Request $request){
        $execution_comment_id = $request->execution_comment_id;
	    $execution_commet = $request->execution_commet;
        try {
            $exec_comment = ExecutionComment::findOrFail($execution_comment_id);
            $exec_comment->execution_comment = $execution_commet;
            $exec_comment->updated_by = Auth::id();
            $exec_comment->updated_on = now();
            $exec_comment->save();

            $updatedData = ExecutionComment::find($execution_comment_id);
            $updated_on = $updatedData->updated_on;
            $explode = explode(" ",$updated_on);
            $updt_date = date("d-m-Y",strtotime($explode[0]));
            $updt_time = date("h:i A",strtotime($explode[1]));
            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Execution Comment updated successfully',
                'update_date' => $updt_date,
                'update_time' => $updt_time,
            ]);
        }catch(\Exception $e){
            // Return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update comment: ' . $e->getMessage(),
                'update_date'=>'',
                'update_time' => '',
            ], 500);
        }

    }
    function DeleteCExecomment(Request $request){
        $execution_comment_id = $request->execution_comment_id;
        try {
            $exec_cmnt = ExecutionComment::findOrFail($execution_comment_id);
            if ($exec_cmnt) {
                $exec_cmnt->delete();
            }
            return response()->json([
                'success' => true,
                'message' => 'Execution Comment deleted successfully',
            ]);
        }catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete comment: ' . $e->getMessage(),
            ], 500);
        }
    }
    function ViewExecution($execution_id,$test_case_id,Request $request){

    }
    function DeleteExecutions(Request $request){

    }
}
