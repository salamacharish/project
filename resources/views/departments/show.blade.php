@include('partials.header')
@include('partials.sidebar')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">{{ $department->college }}</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
                <li class="breadcrumb-item active">{{ $department->department_id }}</li>
            </ol>

            <div class="card mb-4">
                <div class="card-body">
                    <p><strong>Code:</strong> {{ $department->department_id }}</p>
                    <p class="mb-0"><strong>Description:</strong> {{ $department->description ?? '-' }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user-graduate me-1"></i> Students in this department</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Student ID</th><th>Name</th><th>Email</th><th>Account</th></tr>
                        </thead>
                        <tbody>
                            @forelse($department->students as $student)
                                <tr>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->name }} {{ $student->lastname }}</td>
                                    <td>{{ $student->user->email }}</td>
                                    <td>
                                        @if($student->user->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No students yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    @include('partials.footer')
</div>

@include('partials.scripts')