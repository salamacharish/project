@include('partials.header')
@include('partials.sidebar')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Student Management</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Students</li>
            </ol>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-table me-1"></i>
                        Students List
                    </div>
                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-primary">Add New Student</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>

                                <th>Email</th>
                                <th>Department</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->name }} {{ $student->middlename }} {{ $student->lastname }}</td>
                                    <td>{{ $student->user->email }}</td>
                                    <td>{{ $student->department->college ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No students found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $students->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </main>
    @include('partials.footer')
</div>

@include('partials.scripts')