@extends('student.layout')

@section('title', 'Student Dashboard')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Student Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>

        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small">My Profile</div>
                            <div class="h5 mb-0">{{ $student ? auth()->user()->name : 'Profile unavailable' }}</div>
                        </div>
                        <i class="fas fa-user fa-2x"></i>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        @if ($student)
                            <a class="small text-white stretched-link" href="{{ route('student.profile.edit') }}">View profile</a>
                        @else
                            <span class="small text-white-50">Contact an administrator</span>
                        @endif
                        <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-warning text-dark h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small">Student ID</div>
                            <div class="h5 mb-0">{{ $student?->student_id ?? 'Not assigned' }}</div>
                        </div>
                        <i class="fas fa-id-card fa-2x"></i>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <span class="small text-dark">Your student identifier</span>
                        <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-success text-white h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small">Department</div>
                            <div class="h5 mb-0">{{ $student?->department?->college ?? 'Not assigned' }}</div>
                        </div>
                        <i class="fas fa-building fa-2x"></i>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <span class="small text-white">Academic department</span>
                        <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small">Contact Info</div>
                            <div class="h6 mb-0">{{ auth()->user()->email }}</div>
                        </div>
                        <i class="fas fa-envelope fa-2x"></i>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        @if ($student)
                            <a class="small text-white stretched-link" href="{{ route('student.profile.edit') }}">Manage account</a>
                        @else
                            <span class="small text-white">Account email</span>
                        @endif
                        <i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-area me-1"></i>
                Welcome
            </div>
            <div class="card-body">
                Welcome, {{ auth()->user()->name }}. Use this dashboard to review your student details and manage your profile.
            </div>
        </div>
    </div>
@endsection
