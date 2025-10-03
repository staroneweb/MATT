@extends('admin.layouts.master')
@section('title', 'Edit Testcase')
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
            <li class="breadcrumb-item active"><span>Edit Testcase</span></li>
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
                                    <li class="breadcrumb-item active"><span class="text-secondary">Edit Testcase</span></li>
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
                    <div class="card-header bg-dark text-white">
                        <div class="row">
                            <div class="col-sm-6">
                                <span class="col-sm-4">Testcase Number</span>
                                <span class="col-sm-6"><span class="small ms-1 teal-green"> - {{ $testcaseEdit->testcase_number }}</span></span>
                                <span class="col-sm-2"><span class="fs-12 ms-2">[ Version : {{ $testcaseEdit->testcase_version }} ]</span></span>
                            </div> 
                        </div>
                    </div>

                    <div class="card-body p-2">
                        <form method="POST" action="{{ route('testcase.editTestcase',['test_case_id'=>Crypt::encrypt($testcaseEdit->test_case_id)]) }}" id="editTestCaseForm" enctype="multipart/form-data">
                        @csrf
                            <div class="row"> 
                                <div class="col-md-6">                                                   
                                    <div class="row mb-3">
                                        <label class="col-sm-4 col-form-label fs-14" for="project_id">Project<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <span class="mod_name text-white radius-4 fs-12">{{ $testcaseEdit->project_name }}</span>
                                            <input type="hidden" name="project_id" id="project_id" value="{{ $testcaseEdit->project_id }}"/>
                                            <!--select class="form-select fs-14" name="project_id" onchange="getModules(this.value)">
                                                <option value="">Select Project</option>
                                                @foreach($activeProjects as $activeProject)
                                                    <option value="{{ $activeProject->project_id }}" {{ $activeProject->project_id == $testcaseEdit->project_id ? 'selected' : '' }}>{{ $activeProject->project_name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger fs-12" id="ProjectNameError">@error('project_id'){{$message}}@enderror</span>
                                            
                                            <div id="form_loader" class="{{ ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 'form_loader2_user' : 'form_loader2' }}" style="display: none;"></div-->
                                            
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="module_id">Project Module<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <span class="mod_name text-white radius-4 fs-12">{{ $testcaseEdit->module_name }}</span>
                                            <input type="hidden" name="module_id" id="project_module_id" value="{{ $testcaseEdit->module_id }}"/>
                                            <label class="col-sm-4 col-form-label fs-14"></label>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="test_case_title">Title<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control fs-14" id="test_case_title" name="test_case_title" value="{{ $testcaseEdit->test_case_title }}" />
                                            <span class="text-danger fs-12" id="TestCaseTitleError">@error('test_case_title'){{$message}}@enderror</span>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="test_case_desc">Description</label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control fs-14" id="test_case_desc" name="test_case_desc" rows="5"  autocomplete="off" spellcheck="false">{{ $testcaseEdit->test_case_desc }}</textarea>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="testcase_version">Version<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control fs-14" id="testcase_version" name="testcase_version" value="{{ $testcaseEdit->testcase_version }}"/>
                                            <span class="text-danger fs-12" id="TestCaseVersionError">@error('testcase_version'){{$message}}@enderror</span>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                            <label class="col-sm-4 col-form-label fs-14" for="expected_execution_date">Expected Execution Date<span class="text-danger fs-14">*</span></label>
                                            <div class="col-sm-8">
                                                <input type="date" class="form-control fs-14" id="expected_execution_date" name="expected_execution_date" value="{{ $testcaseEdit->expected_execution_date }}" />
                                                <span class="text-danger fs-12" id="ExpectedExecutionDateError">@error('expected_execution_date'){{$message}}@enderror</span>
                                            </div>
                                        </div>
                                </div>

                                <div class="col-md-6">                        
                                    <div class="row mb-3">
                                        <label class="col-sm-4 col-form-label fs-14" for="project_id">Category<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <select class="form-select fs-14" name="testcase_category">
                                                <option value="">Select Category</option>
                                                @foreach($testcaseCategories as $category)
                                                    <option value="{{ $category->tc_category_id }}" {{ $category->tc_category_id == $testcaseEdit->testcase_category ? 'selected' : '' }}>{{ $category->tc_category }}</option>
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
                                                    <option value="{{ $priority->tcase_pri_id }}" {{ $priority->tcase_pri_id == $testcaseEdit->testcase_priority  ? 'selected' : '' }}>{{ $priority->tcase_priority }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger fs-12" id="TcasePriorityError">@error('testcase_priority'){{$message}}@enderror</span>
                                        </div>
                                    </div>                              

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="testcase_pre_condition">Pre-condition<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control fs-14" id="testcase_pre_condition" name="testcase_pre_condition" value="{{ $testcaseEdit->testcase_pre_condition }}" />
                                            <span class="text-danger fs-12" id="TestCasePreCondError">@error('testcase_pre_condition'){{$message}}@enderror</span>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fs-14" for="testcase_expected_result">Expected Result<span class="text-danger fs-14">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control fs-14" id="testcase_expected_result" name="testcase_expected_result" value="{{ $testcaseEdit->testcase_expected_result }}"/>
                                            <span class="text-danger fs-12" id="TestCaseExpResError">@error('testcase_expected_result'){{$message}}@enderror</span>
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

                                @if ($testcaseEdit->comments->isNotEmpty())
                                    <div class="row">
                                        <div class="col-sm-12 dashed-border-top dashed-border-bottom">
                                            <div class="mb-3 row">
                                                <label class="col-sm-2 col-form-label fs-14" >Comment(s)</label>    
                                                <div class="row">  
                                                    <div class="col-sm-12">
                                                        <ol class="list-group list-group-numbered fs-12">
                                                            @php
                                                                $i=1;
                                                            @endphp 
                                                            @foreach ($testcaseEdit->comments as $comment)
                                                                <li class="custom-list-item">&nbsp;
                                                                    <span class="me-1">{{ $i }}.</span>
                                                                        @php
                                                                            $i++; 
                                                                        @endphp
                                                                    <sup><i class="fa fa-quote-left"></i></sup>
                                                                    <span class="text-secondary fs-12 text-uppercase" id="old_comment_{{ $comment->tc_comment_id }}">{{ $comment->testcase_comment }}</span>
                                                                    <sup><i class="fa fa-quote-right"></i></sup>
                                                                    @if($comment->comment_by == Auth::id())
                                                                        <span class="text-info ms-4 cursor-pointer" onclick="showCommentEditMode({{ $comment->tc_comment_id }},'E')"  data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Change Comment"><i class="fa fa-pencil"></i></span>

                                                                        <span class="text-info ms-2 cursor-pointer" onclick="CommentDelete({{ $comment->tc_comment_id }})"  data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Delete Comment"><i class="fa fa-trash text-danger fs-12"></i></span>

                                                                        <div id="form_loader" class="spinner-border spinner-border-sm ms-4 form_loader_{{ $comment->tc_comment_id }}" role="status" style="display: none;"></div>
                                                                        
                                                                        <br/>
                                                                        
                                                                        <div class="row">
                                                                            <div class="col-sm-6 text-success comment_response_{{ $comment->tc_comment_id }}"></div>
                                                                        </div>

                                                                        <div class="display-none comment_txtbox_{{ $comment->tc_comment_id }}" id="comment_txtbox_{{ $comment->tc_comment_id }}">
                                                                            <div class="row">
                                                                                <div class="col-sm-5 mt-2">
                                                                                    <input type="text" name="testcase_commet" id="testcase_commet_{{ $comment->tc_comment_id }}" value="{{ $comment->testcase_comment }}" class="form-control form-control-sm" />    
                                                                                </div>
                                                                                <div class="col-sm-1 mt-2">
                                                                                    <button type="button" class="btn btn-secondary btn-sm fs-12" onclick="saveComment({{ $comment->tc_comment_id }})">Save</button>
                                                                                </div>
                                                                                <div class="col-sm-1 mt-2">
                                                                                    <button type="button" class="btn btn-dark btn-sm fs-12" onclick="showCommentEditMode({{ $comment->tc_comment_id }},'C')">Cancel</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                    <div class="text-end">
                                                                        <span class="text-secondary fs-12 fst-italic">- commented by {{ $comment->commenter->name }} on {{ \Carbon\Carbon::parse($comment->comment_datetime)->format('d-m-Y H:i A') }}</span>
                                                                    </div>
                                                                    @if($comment->updated_by!=NULL or $comment->updated_by!='')
                                                                        <div class="text-end">
                                                                            <span class="text-secondary fs-12 fst-italic">- comment updated by {{ $comment->comment_updater->name }} on <span id="updt_cmnt_dt_{{ $comment->tc_comment_id }}">{{ \Carbon\Carbon::parse($comment->updated_on)->format('d-m-Y H:i A') }}</span></span>
                                                                        </div>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ol>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row dashed-border-top dashed-border-bottom">
                                        <label class="col-sm-2 col-form-label fs-14" >Comment(s)</label> 
                                        <div class="col-sm-12 mb-3">
                                            <span class="text-danger fs-12">No comments available.</span>
                                        </div>
                                    </div>                                                
                                @endif

                                @if ($testcaseEdit->attachments->isNotEmpty())
                                    <div class="row">
                                        <div class="col-sm-12 dashed-border-bottom">
                                            <div class="mb-3 row">
                                                <label class="col-sm-2 col-form-label fs-14" for="dropzone">Attachment(s)</label>    
                                                <div class="row row-cols-md-3 g-2">               
                                                    @foreach ($testcaseEdit->attachments as $attachment)
                                                    <div class="col"> 
                                                        <div class="card">
                                                            <input type="hidden" name="hidden_attachments[]" id="hidden_attachments" value="{{ asset('images/'.$attachment->testcase_attachment) }}" />
                                                            @php
                                                                $width = ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin') ? 350 : 310;
                                                            @endphp
                                                            <img src="{{ asset('images/'.$attachment->testcase_attachment) }}" height="180" width="{{ $width }}"
                                                             class="card-img-top"/>
                                                            <!--div class="card-body">
                                                                <h6 class="card-title text-muted">{{ basename($attachment->testcase_attachment);
                                                                }}</h6>
                                                            </div-->
                                                            <div class="card-footer card_footer">
                                                                <div class="row">
                                                                    <div class="col-9">
                                                                        <small class="text-body-secondary fs-12">
                                                                            {{ basename($attachment->testcase_attachment);
                                                                            }}
                                                                        </small>
                                                                    </div>
                                                                    <div class="col-3 text-end">
                                                                        <a href="{{ route('testcase.deleteAttachmentId',['testcase_attachment_id'=>Crypt::encrypt($attachment->testcase_attachment_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Delete Attachment"><i class="fa fa-trash text-danger fs-12"></i></a>                          
                                                                    </div>
                                                                </div>                           
                                                            </div>
                                                        </div>                                   
                                                        <!--div class="col-sm-4">
                                                            <img src="{{ asset('images/'.$attachment->testcase_attachment) }}" height="100" width="150" />
                                                        </div-->  
                                                    </div>
                                                    @endforeach                                            
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <span class="text-danger fs-12">No attachments available.</span>
                                        </div>
                                    </div>                                
                                @endif

                                <div class="row dashed-border-bottom">
                                    <label class="col-sm-3 col-form-label fs-14 mb-3 mt-3" for="dropzone">Upload Attachment(s)</label>   
                                    <div class="col-sm-9 mb-3 mt-3">
                                        <div class="dropzone" id="my-dropzone"></div>
                                    </div>
                                </div>                            
                                
                                <div class="row mt-2">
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
                            
                        </form>                                     
                    </div>                        
                </div>
            </div><!-- col-md-12 -->
        </div><!-- /.row-->
    </div><!-- /.container-flauid -->
</div><!-- body flex-grow-1 -->
@endsection