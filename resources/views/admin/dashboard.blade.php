@extends('admin.layouts.master')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid px-4 py-2">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0 fs-14">
      <li class="breadcrumb-item"><a href="#">Access</a>
      </li>
      <li class="breadcrumb-item active"><span>Dashboard</span>
      </li>
    </ol>
  </nav>
</div>
</header>
<div class="body flex-grow-1">
  @if ($role === 'Administrator' || $role === 'administrator' || $role === 'Admin' || $role === 'admin')
  <div class="container-lg px-2">  
    <div class="row g-4 mx-1">
      <div class="col-sm-6">
        <div class="row">          
          <div class="col-6 col-sm-4 mb-2">
            <div class="card bg-primary text-white bg-primary-border box-shadow">
              <div class="card-body text-center">
                <div class="primary-card-text small text-uppercase">
                  <div class="transparent-bg transparent-bg-purple"></div>
                  <div class="content fs-14">Roles</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $role_count }}</div>
                <i class="fa fa-sitemap fs-20"></i>
              </div>
            </div>
          </div>
          <!-- /.col-->         

          <div class="col-6 col-sm-4">
            <div class="card card-info text-white box-shadow">
              <div class="card-body text-center">
                <div class="info-card-text small text-uppercase">
                  <div class="transparent-bg transparent-bg-blue"></div>
                  <div class="content fs-14">Users</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $user_count }}</div>
                <i class="fa fa-users fs-20"></i>
              </div>
            </div>
          </div>
          <!-- /.col-->
          <div class="col-6 col-sm-4">
            <div class="card card-lime text-white box-shadow">
              <div class="card-body text-center">
                <div class="lime-color small text-uppercase">
                  <div class="transparent-bg transparent-bg-pgreen"></div>
                  <div class="content fs-14">Clients</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $client_count }}</div>
                <i class="fa fa-id-card fs-20"></i>
              </div>
            </div>
          </div>      <!-- /.col-->
        </div>

        <div class="row">
          <div class="col-6 col-sm-4 mb-2">
            <div class="card bg-teal-green text-white box-shadow">
              <div class="card-body text-center">
                <div class="tealgreen-card-text small text-uppercase">
                  <div class="transparent-bg transparent-bg-tg"></div>
                  <div class="content fs-14">Projects</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $project_count }}</div>
                <i class="fa fa-puzzle-piece fs-20"></i>
              </div>
            </div>
          </div>
          <!-- /.col-->
          <div class="col-6 col-sm-4">
            <div class="card darkblue-card text-white box-shadow">
              <div class="card-body text-center">
                <div class="text-black small text-uppercase">
                  <div class="transparent-bg transparent-bg-dblue"></div>
                  <div class="content fs-14">Testcases</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $testcase_count }}</div>
                <i class="fa fa-sliders fs-20"></i>
              </div>
            </div>
          </div>
          <!-- /.col-->
          <div class="col-6 col-sm-4">
            <div class="card bg-secondary text-white bg-secondary-border box-shadow">
              <div class="card-body text-center">
                <div class="text-body-secondary small text-uppercase">
                  <div class="transparent-bg transparent-bg-grey"></div>
                  <div class="content fs-14">Executions</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $execution_count }}</div>
                <i class="fa fa-hourglass-half fs-20"></i>
              </div>
            </div>
          </div>

          <div class="col-6 col-sm-4 mb-2">
            <div class="card card-warning text-white box-shadow">
              <div class="card-body text-center">
                <div class="warning-card-text small text-uppercase">
                  <div class="transparent-bg transparent-bg-orange"></div>
                  <div class="content fs-14">Defects</div>
                </div>
                <div class="fs-6 fw-semibold py-1">{{ $defect_count }}</div>
                <i class="fa fa-crosshairs fs-20"></i>
              </div>
            </div>
          </div>
        </div> 
      </div><!-- col-sm-6 -->

      <div class="col-sm-6">
        <div class="row">
          <div class="col-6 col-sm-6 mb-2">
            <div class="card box-shadow">
              <div class="card-header dark-header text-white fs-14">Project Management</div>
                <ul class="list-group fs-12">
                  <li class="list-group-item d-flex justify-content-between align-items-center dash-card-radius text-secondary">Project Modules<span class="badge bg-teal-green rounded-pill radius-4">{{ $project_module_count }}</span></li>
                </ul>
            </div>
          </div>

          <div class="col-6 col-sm-6 mb-2">
          <div class="card box-shadow">
              <div class="card-header dark-header text-white fs-14">Execution Management</div>
                <ul class="list-group fs-12">
                  <li class="list-group-item d-flex justify-content-between align-items-center dash-card-radius text-secondary">Executions<span class="badge bg-teal-green rounded-pill radius-4">{{ $execution_count }}</span></li>
                </ul>
            </div>            
          </div>
        </div><!-- row -->

        <div class="row">
          <div class="col-6 col-sm-6 mb-2">
            <div class="card box-shadow">
              <div class="card-header dark-header text-white fs-14">Testcase Management</div>
                <ul class="list-group fs-12">
                  <li class="list-group-item d-flex justify-content-between align-items-center dash-card-radius text-secondary">Testcase Categories<span class="badge bg-teal-green rounded-pill radius-4">{{ $testcase_category_count }}</span></li>
                  <li class="list-group-item d-flex justify-content-between align-items-center text-secondary">Testcase Priorities<span class="badge bg-teal-green rounded-pill radius-4">{{ $testcase_priority_count }}</span></li>
                  <li class="list-group-item d-flex justify-content-between align-items-center text-secondary">Testcase Status<span class="badge bg-teal-green rounded-pill radius-4">{{ $testcase_status_count }}</span></li>
                </ul>
            </div>
          </div>

          <div class="col-6 col-sm-6 mb-2">
            <div class="card box-shadow">
              <div class="card-header dark-header text-white fs-14">Defect Management</div>
                <ul class="list-group fs-12">
                  <li class="list-group-item d-flex justify-content-between align-items-center dash-card-radius text-secondary">Defect Priorities<span class="badge bg-teal-green rounded-pill radius-4">{{ $defect_priority_count }}</span></li>
                  <li class="list-group-item d-flex justify-content-between align-items-center text-secondary">Defect Severity<span class="badge bg-teal-green rounded-pill radius-4">{{ $defect_severity_count }}</span></li>
                  <li class="list-group-item d-flex justify-content-between align-items-center text-secondary">Defect Status<span class="badge bg-teal-green rounded-pill radius-4">{{ $defect_status_count }}</span></li>
                  <li class="list-group-item d-flex justify-content-between align-items-center text-secondary">Defect Type<span class="badge bg-teal-green rounded-pill radius-4">{{ $defect_type_count }}</span></li>
                </ul>
            </div>
          </div>
        </div><!-- row -->
        
      </div><!-- col-sm-6 -->

      
    </div><!-- row g-4 mx-1 -->  
  </div><!-- container-lg -->
  @else
    <div class="container-flauid px-2 min-vh-100">
      Lorem ipsum, dolor sit amet consectetur adipisicing elit. Suscipit consectetur libero repudiandae deleniti qui temporibus laboriosam beatae voluptate nulla perferendis quae, eveniet, maxime quasi, esse illo praesentium dolorum. Assumenda, recusandae!
    </div>
  @endif
@endsection