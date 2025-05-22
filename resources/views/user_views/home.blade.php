@extends('admin.layouts.master')
@section('title', 'MATT | Home')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@endif
</header>
<div class="body flex-grow-1">  
    <div class="container-flauid px-5 mx-3">
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-2 user_breadcrumbs">                
            <div class="card-body pb-2 pt-2 px-3">   
                <div class="row">
                  <nav aria-label="breadcrumb">
                      <ol class="breadcrumb my-0 fs-13">
                          <li class="breadcrumb-item active"><a href="#" class="text-decoration-none text-blue">Home</a></li>
                      </ol>
                  </nav>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!--div class="container-flauid px-5 mx-3">
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4 white-bg box-shadow">                
            <div class="card-body">   
                <div class="row">
                  @foreach($getExpiredExecutionDate as $expDate)
                  {{ $expDate->testcase_number }}
                  @endforeach
                </div>
            </div>
          </div>
        </div>
      </div>
    </div-->


    <div class="container-flauid px-5 mx-3">
      <div class="row">
        <div class="col-4 col-sm-4 mb-2">
          <div class="card box-shadow">
            <div class="card-header dark-header text-white fs-13"><span class="mt-1">Expired Expected Execution Date</span><span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;">{{ $totalExpiredTestcases }}</span></div>
              <ul class="list-group fs-12">
                @foreach($getExpiredExecutionDate as $expDate)
                  @php
                    $priority_badge = match ($expDate->tcase_priority) {
                        'High' => 'red-badge',
                        'Medium' => 'orange-badge',
                        'Low' => 'green-badge',
                    };
                  @endphp
                  <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                    <span>
                      <span><a class="dotted-underline testcase-model cursor-pointer" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Change Date" data-id="{{ $expDate->test_case_id }}" data-date="{{ $expDate->expected_execution_date }}">{{ $expDate->testcase_number }}</a></span>
                      <span class="ms-1 badge bg-teal-green rounded-pill radius-4 fs-9">
                        {{ \Carbon\Carbon::parse($expDate->expected_execution_date)->format('d-m-Y') }}
                      </span>                      
                      <!--br/-->
                      <!--span class="fs-12">
                        <a class="dotted-underline" href="{{ route('testcase.changeDate', ['test_case_id' => $expDate->test_case_id, 'expected_execution_date' => $expDate->expected_execution_date]) }}">Change Date</a>
                      </span-->
                    </span>                    
                    <div class="badge {{ $priority_badge }} float-end font-500 fs-10">
                      {{ $expDate->tcase_priority }}
                    </div>
                    <span class="float-end">Priority:  </span></li>
                  </li>
                @endforeach
              </ul>
          </div>
        </div>
      </div>
    </div>
</div>

<div class="modal fade" id="viewExpiredTcaseModal" tabindex="-1" aria-labelledby="viewExpiredTcaseLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content position-relative">
            <!-- Loader Overlay -->
            <div class="loader-overlay display-none" id="modalLoader">
                <div class="loader-content">
                    <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                    <span class="ms-2 text-dark fs-12">Loading data...</span>
                </div>
            </div>
            <!-- Loader Overlay ends -->
            <div class="modal-header bg-secondary text-white p-2">
                <h5 class="modal-title fs-14" id="viewExpiredTcaseLabel">Change Expected Execution Date</h5>
                <button type="button" class="btn-close fs-12 text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('testcase.changeExpExecutionDate') }}" id="changeTestCaseExeDateForm">
            @csrf
              <div class="modal-body">          
                <div class="exp_date_data"></div>                          
              </div>
              <div class="modal-footer"> 
                  <div id="loader" class="spinner_loader display-none text-start">
                    <span class="spinner float-start col-3"></span>
                    <span class="col-9 ms-2 fs-14 align-top">Saving...</span>
                  </div>
                  <button class="btn btn-dark text-white fs-14 savebtn" type="submit" name="save" value="Save">Save</button> 
                  <button class="btn btn-sm btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>
              </div>
            </form>
        </div>
    </div>
</div>

@endsection