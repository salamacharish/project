@include('partials.header')
@include('partials.sidebar')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Department Management</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Departments</li>
            </ol>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div><i class="fas fa-table me-1"></i> Departments List</div>
                    <a href="{{ route('departments.create') }}" class="btn btn-sm btn-primary">Add New Department</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>College</th>
                                <th>Students</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                                <tr>
                                    <td>{{ $department->department_id }}</td>
                                    <td>{{ $department->college }}</td>
                                    <td><span class="badge bg-info">{{ $department->students_count }}</span></td>
                                    <td>
                                        <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-info text-white">View</a>
                                        <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this department?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No departments found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $departments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </main>
    @include('partials.footer')
</div>

@include('partials.scripts')