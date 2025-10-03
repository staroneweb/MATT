@extends('admin.layouts.master')
@section('title', 'MATT | Home')
@section('content')
@if ($role !== 'Administrator' && $role !== 'administrator' && $role !== 'Admin' && $role !== 'admin')
@include('user_views.usermenu')
@endif
</header>
<div class="body flex-grow-1">
  @if ($role !== 'Developer' && $role !== 'developer' && $role !== 'DEVELOPER')  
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
  @endif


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


    <div class="{{ ($role === 'Developer' || $role === 'developer' || $role === 'DEVELOPER') ? 'container-flauid mx-3' : 'container-flauid px-5 mx-3' }}">
      @if ($role == 'Tester' || $role == 'tester' || $role == 'TESTER')
      <div class="row">      
        <!--div class="col-4 col-sm-4 mb-2">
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
                    </span>                    
                    <div class="badge {{ $priority_badge }} float-end font-500 fs-10">
                      {{ $expDate->tcase_priority }}
                    </div>
                    <span class="float-end">Priority:  </span></li>
                  </li>
                @endforeach
              </ul>
          </div>
        </div-->
      </div><!-- row -->

      <div class="row g-4">
        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Project(s) assigned</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $assignedSessionUserProjects }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Testcase(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $testcaseCount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <!--div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Execution(s)</div>
              <div class="fs-6 fw-semibold pt-1 text-secondary fs-12">PASS | FAIL</div>
              <div class="fs-6 fw-semibold pt-1 pb-1 teal-green">0 | 0</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div--><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Execution(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $executionCount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Pass Execution(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $executionPassCount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div>


        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Fail Execution(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $executionFailCount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Defect(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $defectcount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div>


      </div><!-- row g-4 -->
      @endif

      @if ($role == 'Project Manager' || $role == 'Project manager' || $role == 'project manager' || $role == 'project Manager' || $role == 'PROJECT MANAGER')
      <div class="row g-4 mb-2">

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Client(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $client_count }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Project(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $project_count }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Testcase(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $testcase_count }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Execution(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $execution_count }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Defect(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $defect_count }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

        <div class="col-6 col-sm-4 col-xl-2">
          <div class="card box-shadow">
            <div class="card-body text-center">
              <div class="text-blue small text-uppercase fw-semibold fs-12">Closed Defect(s)</div>
              <div class="fs-6 fw-semibold py-3 teal-green">{{ $closedDefectsCount }}</div>
              <i class="fa fa-folder-open folder-color fs-20"></i>
            </div>
          </div>
        </div><!-- /.col-->

      </div><!-- row g-4 -->

      <div class="row g-4">
        <div class="col-3 col-sm-3 mb-2">
          <div class="card box-shadow {{ (count($getExpiredExecutionDate)!==0) ? 'scroll-card' : '' }}">
              <div class="card-header dark-header text-white fs-13 sticky_dark_header">
                <span class="mt-1">Expired Expected Execution Date<span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;">{{ $totalExpiredTestcases }}</span></span>
                <span class="badge lavendar_td rounded-pill radius-4 float-end fs-10 mt-1 text-dark" style="padding: 1% 2% 1% 2%;"></span>
              </div><!-- card-header dark-header -->

              <ul class="list-group fs-12">
                @php
                  $groupedData = [];
                  foreach ($getExpiredExecutionDate as $item) {                                
                      $testcaseNumber = $item->testcase_number;
                      if (!isset($groupedData[$testcaseNumber])) {
                          $groupedData[$testcaseNumber] = [
                              'test_case_id' => $item->test_case_id,
                              'expected_execution_date' => $item->expected_execution_date,
                              'tcase_priority' => $item->tcase_priority,
                              'names' => []
                          ];
                      }
                      $groupedData[$testcaseNumber]['names'][] = $item->name;
                  }
                @endphp

                @foreach ($groupedData as $testcaseNumber => $item)
                  @php
                      // Define badge class based on priority
                      $priority_badge = match ($item['tcase_priority']) {
                          'High' => 'red-badge',
                          'Medium' => 'orange-badge',
                          'Low' => 'green-badge',
                          default => 'bg-secondary'
                      };
                  @endphp
                  <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary p-3">
                    <span class="badge {{ $priority_badge }} float-start font-500 fs-10 me-1" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Testcase Priority : {{ $item['tcase_priority'] }}">
                      {{ strtoupper(substr($item['tcase_priority'], 0, 1)) }}
                    </span>
                    
                    <span>
                        <!--a class="dotted-underline testcase-model cursor-pointer" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Change Date" data-id="{{ $item['test_case_id'] }}" data-date="{{ $item['expected_execution_date'] }}">{{ $testcaseNumber }}</a-->                       
                        <a class="dotted-underline cursor-pointer fs-10">{{ $testcaseNumber }}</a>
                    </span>                               

                <!--    <span class="ms-1 badge bg-teal-green rounded-pill radius-4 fs-9">
                        {{ \Carbon\Carbon::parse($item['expected_execution_date'])->format('d-m-Y') }}
                    </span>
                -->

                    <!--span class="ms-2">{{ implode(', ', $item['names']) }}</span-->

                <!--    <div class="badge {{ $priority_badge }} float-end font-500 fs-10">
                        {{ $item['tcase_priority'] }}
                    </div>
                    <span class="float-end">Priority:  </span></li>
                -->

                <span class="ms-1 badge bg-teal-green rounded-pill radius-4 fs-9 float-end font-500">
                  {{ \Carbon\Carbon::parse($item['expected_execution_date'])->format('d-m-Y') }}
                </span>

                  </li>
                @endforeach
              </ul>
            </div><!-- card box-shadow -->
        </div><!-- col-4 col-sm-4 -->


        <div class="col-9 col-sm-9 mb-2">
          <div class="card box-shadow {{ (count($getResolvedInprocessBugsIssue)!==0) ? 'scroll-card' : '' }}">
            <div class="card-header dark-header text-white fs-13 sticky_dark_header">
              <div class="row">
                <div class="col-4 col-sm-4 fs-14 text-white lh-2">In Progress & Closed Issue(s)</div>

                <div class="col-3 col-sm-3 fs-12">
                  <div class="input-group input_txt_border">
                    <div class="input-group-text fs-11 bg-gradiant text-white">From</div>
                    <input type="date" class="form-control fs-11" id="closed_inprogress_from_date" name="closed_inprogress_from_date" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}" onchange="ResProgDate()" />
                  </div>
                </div>

                <div class="col-3 col-sm-3 fs-12">
                    <div class="input-group input_txt_border">
                      <div class="input-group-text fs-11 bg-gradiant text-white">To</div>
                      <input type="date" class="form-control fs-11" id="closed_inprogress_to_date" name="closed_inprogress_to_date" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}" onchange="ResProgDate()" />
                    </div>
                </div>

                <div class="col-2 col-sm-2 lh-2">
                  <div class="text-end">
                    <div class="spinner-border spinner-border-sm defstatus-spinner def_spin text-white mx-4" role="status" style="display: none;">
                      <span class="visually-hidden">Loading...</span>
                    </div>

                    <span class="badge rounded-pill radius-4 badge-sm tg-badge fs-10 text-white getResolvedInprocessBugsIssue">{{ $getResolvedInprocessBugsIssue->count() }}</span>
                  </div>
                </div>
              </div>
            </div><!-- card-header dark-header -->
            
            <ul class="list-group fs-12" id="res_inprocess_data">
              @if(count($getResolvedInprocessBugsIssue)==0)
                <li class="list-group-item justify-content-between align-items-center dash-card-radius text-danger text-center">No Bug/Issue(s) Found.</li>
              @else
                @php
                  //echo "<pre>";print_r($getResolvedInprocessBugsIssue);echo "</pre>";
                @endphp
                @foreach ($getResolvedInprocessBugsIssue as $res_defs)
                  @php    
                    $i=1;                            
                    $severity_badge = match ($res_defs->defect_severity) {
                        'High' => 'red-badge',
                        'Medium' => 'orange-badge',
                        'Low' => 'green-badge',
                    };

                    $status_badge = match ($res_defs->defect_status) {
                        'In Progress' => 'text-warning',
                        'Closed' => 'text-danger',
                    };

                    $badge_priority = $res_defs->defect_priority === 'Critical' ? 'tg-bg-badge' : 'bg-gradiant';                 
                  @endphp

                  <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                    <div class="row">
                      <div class="col-2 col-sm-2">
                          @if(in_array(strtolower($res_defs->defect_type), ['bug']))
                              <i class="fa fa-bug me-1 text-danger fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $res_defs->defect_type }}"></i>
                          @else
                              <i class="fa fa-bookmark me-1 text-success fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $res_defs->defect_type }}"></i>
                          @endif

                          <input type="hidden" name="hidden_enc_defect_id" id="hidden_enc_defect_id_{{ $i }}" />
                          <input type="hidden" name="hidden_enc_execution_id" id="hidden_enc_execution_id_{{ $i }}" value="{{ Crypt::encrypt($res_defs->execution_id) }}" />
                          <a href="{{ route('defect.viewDefect', ['defect_id' => Crypt::encrypt($res_defs->defect_id), 'execution_id' => Crypt::encrypt($res_defs->execution_id)]) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect" target="_blank">
                            <span class="dotted-underline text-info">{{ $res_defs->defect_Code }}</span>
                          </a>
                          <!--span class="text-info">{{ $res_defs->defect_Code }}</span-->
                      </div>

                      <div class="col-4 col-sm-4">
                        <span class="text-dark"><span class="me-1">{{ $res_defs->defect_title }}</span><span class="badge {{ $severity_badge }} radius-4 fs-10 font-500"> {{ $res_defs->defect_severity }}</span></span>
                      </div>

                      <div class="col-1 col-sm-1">
                        <span class="badge {{ $badge_priority }} radius-4 fs-10 font-500">{{ $res_defs->defect_priority }}</span>
                      </div>

                      <div class="col-2 col-sm-2 text-center">
                        <span class="{{ $status_badge }} text-uppercase fs-11 font-600">{{ $res_defs->defect_status }}</span>
                      </div>

                      <div class="col-3 col-sm-3 text-start">
                        <!--span class="text-dark font-600">Assigned to : <span class="font-500 text-secondary">{{ $res_defs->working_developer }}</span></span-->
                        <span class=""><span class="text-dark font-600">Assigned to : </span>{{ $res_defs->working_developer }}</span></span>
                      </div>
                    </div>
                  </li>
                  @php $i++ @endphp
                @endforeach
              @endif
            </ul>

          </div>
        </div><!-- col-9 col-sm-9 -->

      </div><!-- row -->



      @endif

      @if ($role == 'Developer' || $role == 'developer' || $role == 'DEVELOPER')
        @php
          //echo "<pre>";print_r($defects);echo "</pre>";
        @endphp
        <!--div class="row">
          <div class="col-sm-6">
            @if(isset($userSession['project_id']) && $userSession['project_id'] != "All")
            <div class="text-start">
              <span class="text-secondary text-uppercase fs-12">
                <div class="alert-light bg-white box-shadow radius-4 ps-3" role="alert">Other Developer(s) : 
                  <div class="initials-container">

                  @php
                    $initialsWithColors = $assignedProjQuery->map(function ($user,$index) {
                        if (empty($user->name)) {
                            return null;
                        }
                        //$r = 150 + mt_rand(0, 80); // Red: 150–230
                        //$g = 150 + mt_rand(0, 80); // Green: 150–230
                        //$b = 150 + mt_rand(0, 80); // Blue: 150–230
                        //$color = sprintf('#%02X%02X%02X', $r, $g, $b);
                        $color = ($index % 2 === 0) ? '#0c2757' : '#059c7b';
                        return [
                            'initial' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)),
                            'color' => $color,
                            'name' => $user->name
                        ];
                    })->filter()->values();
                  @endphp

                  @foreach ($initialsWithColors as $index => $item)
                  <span class="initial-circle"
                      style="background-color: {{ $item['color'] }};"
                      data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $item['name'] }}">
                      {{ $item['initial'] }}
                  </span>
                  @endforeach
                  </div>            
                {{-- dd($assignedProjQuery) --}}
                </div>
              </span>
            </div>
            @endif
          </div-->

          <!--div class="col-sm-6">
              <div class="nav justify-content-end">
                <input type="hidden" name="hidden_execution_status"
                id="hidden_execution_status" value="card"/>
                <input type="hidden" name="hidden_category_list"
                id="hidden_category_list" value="list"/>             

                <span class="card white-bg box-shadow col-1 py-1 float-start mx-1 card_icon">
                  <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Card View" class="cursor-pointer text-center" onclick="fetchDefectsByCategory('card')">
                    <img src="{{ asset('images/icons/card.gif') }}" height="30" width="30" />
                  </a>
                </span>

                <span class="card white-bg box-shadow col-1 py-1 float-start mx-1 list_icon">
                  <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="List View" class="cursor-pointer text-center" onclick="fetchDefectsByCategory('list')">
                    <img src="{{ asset('images/icons/list.gif') }}" height="30" width="30" />
                  </a>
                </span>
              </div> 
          </div>
        </div-->

        <!--div class="row">
          <div class="col-sm-3 col-3"></div>
          <div class="col-sm-12 col-12 text-center">
            <div class="card mt-2 text-dark fs-12 box-shadow">
              <div class="card-body">
                <div class="text-center">
                  <div class="row row-cols-lg-auto align-items-center justify-content-center">
                    <div class="col-12">
                      <label class="visually-hidden" for="inlineFormInputGroupUsername">From</label>
                      <div class="input-group">
                      <div class="input-group-text fs-12 bg-gradiant text-white">From</div>
                      <input type="date" class="form-control fs-13" id="" name="" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}"/>
                      </div>
                    </div>

                    <div class="col-12">
                      <label class="visually-hidden" for="inlineFormInputGroupUsername">To</label>
                      <div class="input-group">
                      <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                      <input type="date" class="form-control fs-13" id="" name="" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}"/>
                      </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-sm bg-gradiant text-white fs-12" type="submit">Submit</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-3 col-3"></div>
        </div-->

        <div class="card">
          <div class="card-body box-shadow radius-4">
            <div class="row">
              <div class="col-sm-3 col-3">
                @if ($role == 'Developer' || $role == 'developer' || $role == 'DEVELOPER')
                    @if(isset($userSession['project_id']) && $userSession['project_id'] != "All")
                      <span class="text-secondary text-uppercase fs-12">
                        <div class="alert-light radius-4" role="alert">Other Developer(s) : 
                        <div class="initials-container">
                        @php
                          $initialsWithColors = $assignedProjQuery->map(function ($user,$index) {
                            if (empty($user->name)) {
                              return null;
                            }
                            //$r = 150 + mt_rand(0, 80); // Red: 150–230
                            //$g = 150 + mt_rand(0, 80); // Green: 150–230
                            //$b = 150 + mt_rand(0, 80); // Blue: 150–230
                            //$color = sprintf('#%02X%02X%02X', $r, $g, $b);
                            $color = ($index % 2 === 0) ? '#0c2757' : '#059c7b';
                            return [
                              'initial' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)),
                              'color' => $color,
                              'name' => $user->name,
                              'user_photo' => $user->user_photo
                            ];
                          })->filter()->values();
                        @endphp

                        @foreach ($initialsWithColors as $index => $item)
                        <!--span class="initial-circle"
                          style="background-color: {{ $item['color'] }};"
                          data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $item['name'] }}">
                          {{ $item['initial'] }}
                        </span-->                      
                        <span class="initial-circle"
                          data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $item['name'] }}">
                          <img class="avatar-img round-img" src="{{ asset('images/'.$item['user_photo']) }}">
                        </span>
                        
                        @endforeach
                        </div>            
                        {{-- dd($assignedProjQuery) --}}
                        </div>
                      </span>
                    @endif
                @endif
              </div>

              <div class="col-sm-6 col-6">
                <div class="text-center">
                  <div class="row row-cols-lg-auto align-items-center justify-content-center">
                    <div class="col-12">
                      <label class="visually-hidden" for="resolve_from_date">From</label>
                      <div class="input-group">
                      <div class="input-group-text fs-12 bg-gradiant text-white">From</div>
                      <input type="date" class="form-control fs-13" id="resolve_from_date" name="resolve_from_date" placeholder="From" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}"/>
                      </div>
                    </div>

                    <div class="col-12">
                      <label class="visually-hidden" for="resolve_to_date">To</label>
                      <div class="input-group">
                      <div class="input-group-text fs-12 bg-gradiant text-white">To</div>
                      <input type="date" class="form-control fs-13" id="resolve_to_date" name="resolve_to_date" placeholder="To" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}"/>
                      </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-sm bg-gradiant text-white fs-12" type="submit" onclick="getFilterData()">Submit</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-3 col-3">
                <div class="nav justify-content-end">
                  <input type="hidden" name="hidden_execution_status"
                  id="hidden_execution_status" value="card"/>
                  <input type="hidden" name="hidden_category_list"
                  id="hidden_category_list" value="list"/>       
                  <input type="hidden" name="hidden_viewmode"
                  id="hidden_viewmode" />         

                  <span class="card white-bg box-shadow col-2 py-1 float-start mx-1 card_icon">
                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Card View" class="cursor-pointer text-center" onclick="fetchDefectsByCategory('card');savemodeHidden('card')">
                      <img src="{{ asset('images/icons/card.gif') }}" height="30" width="30" />
                    </a>
                  </span>

                  <span class="card white-bg box-shadow col-2 py-1 float-start mx-1 list_icon">
                    <a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="List View" class="cursor-pointer text-center" onclick="fetchDefectsByCategory('list');savemodeHidden('list')">
                      <img src="{{ asset('images/icons/list.gif') }}" height="30" width="30" />
                    </a>
                  </span>
                </div>
              </div>

            </div>
          </div>
        </div>

        <div id="dev_defects_card">
          <div class="row mt-3" id="dev_defects_card">
            @php
              //echo "<pre>";print_r($defects);echo "</pre>";
            @endphp
            @foreach($dev_def_status as $def_status)
              <div class="col-3 col-sm-3">
                <div class="card card-grey-bg">              
                    <div class="card-header dark-header text-white fs-14">
                      {{ $def_status->defect_status }} 
                      <span class="badge bg-teal-green rounded-pill radius-4 float-end">
                        {{ isset($defects[$def_status->defect_status_id]) ? count($defects[$def_status->defect_status_id]) : 0 }}
                      </span>
                    </div>              
                    
                    @if(isset($defects[$def_status->defect_status_id]) && $defects[$def_status->defect_status_id]->isNotEmpty())
                      @php
                        $i=1;
                        $today = \Carbon\Carbon::now()->format('d-m-Y');                    
                      @endphp
                      
                      @foreach($defects[$def_status->defect_status_id] as $defect)
                        @php
                          $strikethrough = '';
                          $red_bg = ''; 
                          $resolveDate = \Carbon\Carbon::parse($defect->resolve_by_dt)->startOfDay(); // Keep as Carbon instance
                          $formattedResolveDate = $resolveDate->format('d-m-Y'); 
                          if ($resolveDate->lessThan($today)) {
                              $red_bg = 'light-danger';
                          } 
                          if($close_id == $def_status->defect_status_id) {
                            $strikethrough='linethrough';
                            $red_bg = '';
                          }
                        @endphp

                        {{-- $formattedResolveDate . "-----" . $today; --}}
                        <div class="col-xl-12 {{ ($i==1) ? 'pt-2':'pt-1' }} px-2">
                          <div class="card {{ ($i==count($defects)) ? 'mb-1' : 'mb-1' }} {{ $red_bg }}">
                          
                          <div class="card-body text-secondary box-shadow radius-4 {{ $strikethrough }}">
                            <h5 class="card-title fs-13 font-500 defect_desc_txt text-justify">{{ $defect->defect_desc }}</h5>
                            @php
                              $severity_badge = match ($defect->def_sev) {
                                  'High' => 'red-badge',
                                  'Medium' => 'orange-badge',
                                  'Low' => 'green-badge',
                              };
                            @endphp
                            <span class="badge {{ $severity_badge }} radius-4 fs-11 font-500 me-2 {{ $strikethrough }}">{{ $defect->def_sev }}</span>

                            @if($defect->resolve_by_dt!=='' && $defect->resolve_by_dt!==NULL && $defect->resolve_by_dt!==null)
                              <span class="fs-12 float-end teal-green font-600 {{ $strikethrough }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date"><i class="fa fa-calendar me-2"></i> : {{ \Carbon\Carbon::parse($defect->resolve_by_dt)->format('d-m-Y') }}</span>
                            @endif

                            <div class="row">
                              <div class="col-5 col-sm-5">
                                <div class="text-blue fs-12 mt-2">
                                  <span>
                                    @if($defect->def_type === 'Bug' || $defect->def_type === 'bug' || $defect->def_type === 'BUG')
                                      <i class="fa fa-bug me-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                                    @else
                                      <i class="fa fa-bookmark me-2 text-success" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                                    @endif
                                  </span>
                                  <span class="color-grey">{{ $defect->defect_Code }}</span>
                                </div>
                              </div>

                              <div class="col-7 col-sm-7">   
                                <div class="spinner-border spinner-border-sm defstatus-spinner" role="status">
                                  <span class="visually-hidden">Loading...</span>
                                </div>   
                                
                                
                                <!--select class="form-select-sm fs-10 ps-0" id="def_st" onchange="updateDefectStatus(this.value,{{ $defect->defect_id }})">
                                  <option selected="">Change Status</option>
                                  @foreach($defect_status as $def_st)
                                    @if($def_status->defect_status!=$def_st->defect_status)
                                      <option value="{{ $def_st->defect_status_id }}">           
                                        {{ $def_st->defect_status }}                                  
                                      </option>
                                    @endif
                                  @endforeach
                                </select-->     
                                
                                @if ($close_id===$def_status->defect_status_id)
                                  <!--span class="text-success fs-12 text-uppercase font-600">{{ $def_st->defect_status }}</span-->
                                @else
                                  <select class="form-select-sm fs-10 ps-0" id="def_st" onchange="updateDefectStatus(this.value,{{ $defect->defect_id }})">
                                  <option selected="">Change Status</option>
                                    @foreach($def_sta_without_closing as $def_st)
                                      @if($def_status->defect_status!=$def_st->defect_status)
                                        <option value="{{ $def_st->defect_status_id }}">           
                                          {{ $def_st->defect_status }}                                  
                                        </option>
                                      @endif
                                    @endforeach
                                  </select>
                                @endif
                                
                                

                                <!--span class="circle ms-1 float-end" style="background-color: {{ $randomColor = '#' . substr(md5(mt_rand()), 0, 6) }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignee : {{ $defect->assigner_name }}">
                                  {{ strtoupper(substr($defect->assigner_name, 0, 1)) }}
                                </span--> 
                                
                                <!--span class="circle ms-1 float-end avatar avatar-sm" style="" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignee : {{ $defect->assigner_name }}">
                                  <img class="avatar-img rounded" src="{{ asset('images/'.$defect->user_photo) }}">
                                </span-->

                                <div class="avatar avatar-md float-end" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignee : {{ $defect->assigner_name }}">
                                  <img class="avatar-img ms-3 black-border round-img" src="{{ asset('images/'.$defect->user_photo) }}" />
                                </div>
                                
                              </div>
                            </div>                        
                          </div><!-- card-body -->
                          </div>
                        </div>
                        @php
                          $i++;
                        @endphp
                      @endforeach
                    @else
                      <div class="text-secondary fs-12 px-3 py-2 white-bg radius-5 box-shadow">No data found.</div>
                    @endif           
                </div>
              </div>
            @endforeach
          </div><!-- row ends #dev_defects_card -->
        </div>

        <div class="row mt-3 display-none" id="dev_defects_list">
          <div class="col-md-12">
            <div class="card box-shadow mb-2">
              @php
                $j=1;
                $today = \Carbon\Carbon::now()->format('d-m-Y'); 
              @endphp
              @foreach($defects->flatten() as $defect)
              @php
                $strikethrough = '';
                $red_bg = ''; // Initialize $red_bg
                $resolveDate = \Carbon\Carbon::parse($defect->resolve_by_dt)->startOfDay(); // Keep as Carbon instance
                $formattedResolveDate = $resolveDate->format('d-m-Y'); // Formatted for display
                if ($resolveDate->lessThan($today)) {
                  $red_bg = 'light-danger';
                } 
                if($close_id == $defect->defect_status) {
                  $strikethrough='linethrough';
                  $red_bg = '';
                } 
              @endphp
                <div class="{{ ($j==count($defects)) ? 'dashed-border-bottom' : '' }} p-1 {{ $red_bg }} top-radius ">                
                  <div class="row mt-1 ">
                  <!--div class="col-1 col-sm-1 text-center fs-12">
                    {{--    @if(in_array(strtolower($defect->def_type), ['bug']))
                          <i class="fa fa-bug me-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                      @else
                          <i class="fa fa-bookmark me-2 text-success" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                      @endif --}}
                  </div-->             
                  <div class="col-1 col-sm-1 text-left fs-12 ms-3 me-3">
                    @if(in_array(strtolower($defect->def_type), ['bug']))
                      <i class="fa fa-bug me-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                    @else
                      <i class="fa fa-bookmark me-2 text-success" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->def_type }}"></i>
                    @endif

                    @php
                      $severity_badge = match ($defect->def_sev) {
                        'High' => 'red-badge',
                        'Medium' => 'orange-badge',
                        'Low' => 'green-badge',
                      };
                    @endphp
                    <span class="badge {{ $severity_badge }} radius-4 fs-10 font-500 {{ $strikethrough }}">{{ $defect->def_sev }}</span>                 

                  </div>
                  <div class="col-1 col-sm-1 text-left fs-12 text-info {{ $strikethrough }}">{{ $defect->defect_Code }}</div>
                  <div class="col-6 col-sm-6 fs-12 text-justify {{ $strikethrough }}">{{ $defect->defect_desc }}</div>

                  <div class="col-1 col-sm-1 fs-12">
                    <!--select class="form-select-sm fs-10 ps-2" id="def_st" onchange="updateDefectStatus(this.value,{{ $defect->defect_id }})">
                      <option selected="">Change Status</option>
                      @foreach($defect_status as $def_st)                    
                        <option value="{{ $def_st->defect_status_id }}" {{ ($def_st->defect_status_id == $defect->defect_status) ? 'selected':'' }}>           
                        {{ $def_st->defect_status }}                                  
                        </option>                    
                      @endforeach
                    </select-->
                    
                    @if ($close_id===$def_st->defect_status_id)
                      <span class="text-success fs-12 text-uppercase font-600">{{ $def_st->defect_status }}</span>
                    @else
                        <select class="form-select-sm fs-10 ps-2" id="def_st" onchange="updateDefectStatus(this.value,{{ $defect->defect_id }})">
                        <option selected="">Change Status</option>
                        @foreach($def_sta_without_closing as $def_st)                    
                          <option value="{{ $def_st->defect_status_id }}" {{ ($def_st->defect_status_id == $defect->defect_status) ? 'selected':'' }}>           
                          {{ $def_st->defect_status }}                                  
                          </option>                    
                        @endforeach
                      </select>
                    @endif
                    
                    

                  </div>
                  
                  <div class="col-1 col-sm-1 fs-12">
                  @if($defect->resolve_by_dt!=='' && $defect->resolve_by_dt!==NULL && $defect->resolve_by_dt!==null)
                      <span class="fs-12 float-end teal-green font-600 {{ $strikethrough }}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date"><i class="fa fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($defect->resolve_by_dt)->format('d-m-Y') }}</span>
                  @endif
                  </div>

                  <div class="col-1 col-sm-1 fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="{{ $defect->assigner_name }}">        
                    <span class="text-secondary fs-10">Assignee :</span>          
                    <!--span class="circle ms-1" style="background-color: {{ $randomColor = '#' . substr(md5(mt_rand()), 0, 6) }}" >
                      {{ strtoupper(substr($defect->assigner_name, 0, 1)) }}
                    </span-->
                    <span class="circle ms-1 float-end">
                      <img class="avatar-img ms-3 black-border round-img" src="{{ asset('images/'.$defect->user_photo) }}" />
                    </span>
                    <!--span class="text-end">{{ $defect->assigner_name }}</span-->
                  </div>

                  </div>



                </div>
                @php
                  $j++;
                @endphp
              @endforeach
              @if($defects->flatten()->isEmpty())
                  <div class="row">
                      <div class="col-12 fs-12 text-danger">
                          No defects found.
                      </div>
                  </div>
              @endif         
            </div><!-- card box-shadow mb-2 -->        
          </div><!-- col-md-12 -->
        </div><!-- row #dev_defects_list -->                  
      </div>
      @endif
  </div><!-- container-flauid -->
</div><!-- body flex -->

<!--
<div class="modal fade" id="viewExpiredTcaseModal" tabindex="-1" aria-labelledby="viewExpiredTcaseLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content position-relative">
            
            <div class="loader-overlay display-none" id="modalLoader">
                <div class="loader-content">
                    <span class="spinner-border load-border spinner-border-sm text-dark" role="status" aria-hidden="true"></span>
                    <span class="ms-2 text-dark fs-12">Loading data...</span>
                </div>
            </div>
            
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
-->
@endsection