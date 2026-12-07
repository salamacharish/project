<!-- resources/views/admin/management/show.blade.php -->
@include('partials.header')
@include('partials.sidebar')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">User Details</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">User Management</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user me-1"></i>
                    User Profile
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 20%">ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @else
                                    <span class="badge bg-secondary">Student</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Registered At</th>
                            <td>{{ $user->created_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Back to List</a>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning mt-3">Edit User</a>
                </div>
            </div>

            <!-- STUDENT RECORD (linked through student.user_id) -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-graduate me-1"></i>
                    Student Record
                </div>
                <div class="card-body">
                    @if($user->student)
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th style="width: 20%">Student ID</th>
                                <td>{{ $user->student->student_id }}</td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td>{{ $user->student->name }} {{ $user->student->middlename }} {{ $user->student->lastname }}</td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td>
                                    @if($user->student->department)
                                        <a href="{{ route('departments.show', $user->student->department) }}">
                                            {{ $user->student->department->department_id }} - {{ $user->student->department->college }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                        <a href="{{ route('students.edit', $user->student) }}" class="btn btn-sm btn-warning mt-3">Edit Student</a>
                    @else
                        @if($user->role === 'student')
                            <a href="{{ route('students.create', ['user_id' => $user->id]) }}" class="btn btn-sm btn-primary mt-3">Create Student Record</a>
                        @else
                            <p class="mb-0">This account has no student record.</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </main>
    @include('partials.footer')
</div>

@include('partials.scripts')