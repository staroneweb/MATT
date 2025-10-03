@extends('admin.layouts.master')
@section('title', 'Add Testcase')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@else
<div class="container-fluid px-4 py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0 fs-14">
            <li class="breadcrumb-item"><a href="#">Masters</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.master_config') }}">Master Config</a>
            <li class="breadcrumb-item"><span>Testcase Management</span></li>
            <li class="breadcrumb-item"><a href="{{ route('testcase.testcases') }}">Testcases</a></li>
            <li class="breadcrumb-item active"><span>Add Testcase</span></li>
        </ol>
    </nav>
</div>
@endif
</header>
<div class="body flex-grow-1"> 
    @if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
    <div class="container-flauid px-5 mx-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-2 user_breadcrumbs">                
                    <div class="card-body pb-2 pt-2 px-3">   
                        <div class="row">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb my-0 fs-13">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Testcase Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('testcase.testcases') }}" class="text-decoration-none text-dark">Testcases</a></li>
                                    <li class="breadcrumb-item active"><span class="text-secondary">Add Testcase</span></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'container-flauid px-5 mx-3' : 'container-lg px-3' }}">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4 white-bg {{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'box-shadow' : '' }}">                
                    <div class="card-body">
                        <form method="POST" action="{{ route('testcase.addTestcase') }}" id="addTestCaseForm" enctype="multipart/form-data">
                        @csrf
                            <div class="row"> 
                                <div class="col-md-6">   
                                    <div class="row">                                                  
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="project_id">Project<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                @if ($role !== 'Tester' || $role !== 'tester' || $role !== 'TESTER')
                                                    <select class="form-select fs-14" name="project_id" onchange="getModules(this.value)">
                                                        <option value="">Select Project</option>
                                                        @foreach ($globalProjects as $project)
                                                            <option value="{{ $project->project_id }}" {{ (isset($userSession['project_id']) && $userSession['project_id'] == $project->project_id) ? 'selected' : '' }}>{{ $project->project_name }}</option>
                                                        @endforeach
                                                    </select>
                                                @else 
                                                    <select class="form-select fs-14" name="project_id" onchange="getModules(this.value)">
                                                        <option value="">Select Project</option>
                                                        @foreach($activeProjects as $activeProject)
                                                            <option value="{{ $activeProject->project_id }}">{{ $activeProject->project_name }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                                
                                                <span class="text-danger fs-12" id="ProjectNameError">@error('project_id'){{$message}}@enderror</span>
                                                
                                                <div id="form_loader" class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'form_loader2_user' : 'form_loader2' }}" style="display: none;"></div>
                                                
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="module_id">Project Module<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <select class="form-select fs-14" name="module_id" id="project_module_id">
                                                    <option value="">Select Project Module</option>                                           
                                                </select>
                                                <span class="text-danger fs-12" id="ProjectModuleError">@error('module_id'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="test_case_title">Title<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control fs-14" id="test_case_title" name="test_case_title" />
                                                <span class="text-danger fs-12" id="TestCaseTitleError">@error('test_case_title'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="test_case_desc">Description</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control fs-14" id="test_case_desc" name="test_case_desc" rows="5"  autocomplete="off" spellcheck="false"></textarea>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_version">Version<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control fs-14" id="testcase_version" name="testcase_version" />
                                                <span class="text-danger fs-12" id="TestCaseVersionError">@error('testcase_version'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="expected_execution_date">Expected Execution Date<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="date" class="form-control fs-14" id="expected_execution_date" name="expected_execution_date" />
                                                <span class="text-danger fs-12" id="ExpectedExecutionDateError">@error('expected_execution_date'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">   
                                    <div class="row">                                     
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="project_id">Category<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <select class="form-select fs-14" name="testcase_category">
                                                    <option value="">Select Category</option>
                                                    @foreach($testcaseCategories as $category)
                                                        <option value="{{ $category->tc_category_id }}">{{ $category->tc_category }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12" id="TcaseCategoryError">@error('testcase_category'){{$message}}@enderror</span>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="project_id">Priority<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <select class="form-select fs-14" name="testcase_priority">
                                                    <option value="">Select Priority</option>
                                                    @foreach($testcasePriprities as $priority)
                                                        <option value="{{ $priority->tcase_pri_id }}">{{ $priority->tcase_priority }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger fs-12" id="TcasePriorityError">@error('testcase_priority'){{$message}}@enderror</span>
                                            </div>
                                        </div>                                  

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_pre_condition">Pre-condition<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control fs-14" id="testcase_pre_condition" name="testcase_pre_condition" />
                                                <span class="text-danger fs-12" id="TestCasePreCondError">@error('testcase_pre_condition'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_expected_result">Expected Result<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control fs-14" id="testcase_expected_result" name="testcase_expected_result" />
                                                <span class="text-danger fs-12" id="TestCaseExpResError">@error('testcase_expected_result'){{$message}}@enderror</span>
                                            </div>
                                        </div>

                                        <!--div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_attachment">Upload Attachment(s) </label>
                                            <div class="col-sm-8">
                                                <input type="file" class="form-control fs-14" id="testcase_attachment" name="testcase_attachment" />
                                            </div>                                            
                                        </div-->

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="dropzone">Upload Attachment(s)</label>
                                            <div class="col-sm-8">
                                                <div class="dropzone" id="my-dropzone"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="testcase_comment">Comments</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control fs-14" id="testcase_comment" name="testcase_comment" />
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div id="loader" class="spinner_loader display-none text-start">
                                        <span class="spinner float-start col-3"></span>
                                        <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                                    </div>
                                    <div class="text-end">
                                        <button class="btn btn-dark text-white fs-14 savebtn"  type="submit" name="save" value="save">                                
                                            <span class="nav-icon">
                                                <i class="icon-md cil-save"></i>
                                            </span>Save
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>                                     
                    </div>                        
                </div>
            </div>
        </div><!-- /.col-->
    </div><!-- /.row-->

</div>
@endsection