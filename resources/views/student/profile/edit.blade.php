@extends('student.layout')

@section('title', 'My Profile')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">My Profile</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">My Profile</li>
        </ol>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user-edit me-1"></i>
                        Personal Information
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('student.profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="user_name" class="form-label">Account name</label>
                                <input id="user_name" name="user_name" type="text" class="form-control @error('user_name') is-invalid @enderror" value="{{ old('user_name', $user->name) }}" required>
                                @error('user_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="student_id" class="form-label">Student ID</label>
                                <input id="student_id" name="student_id" type="text" class="form-control @error('student_id') is-invalid @enderror" value="{{ old('student_id', $student->student_id) }}">
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="student_name" class="form-label">First name</label>
                                <input id="student_name" name="student_name" type="text" class="form-control @error('student_name') is-invalid @enderror" value="{{ old('student_name', $student->name) }}" required>
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="middlename" class="form-label">Middle name</label>
                                <input id="middlename" name="middlename" type="text" class="form-control @error('middlename') is-invalid @enderror" value="{{ old('middlename', $student->middlename) }}">
                                @error('middlename')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last name</label>
                                <input id="lastname" name="lastname" type="text" class="form-control @error('lastname') is-invalid @enderror" value="{{ old('lastname', $student->lastname) }}" required>
                                @error('lastname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">Not assigned</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->department_id }}" @selected(old('department_id', $student->department_id) === $department->department_id)>
                                            {{ $department->college }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-id-card me-1"></i>
                        My Card
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ $avatarUrl }}" alt="Avatar for {{ $displayName }}" class="rounded-circle mb-3" width="120" height="120">
                        <h5 class="card-title">{{ $displayName }}</h5>
                        <p class="card-text text-muted mb-0">Student ID: {{ $student->student_id ?? 'Not assigned' }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-key me-1"></i>
                        Change Password
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('student.profile.password') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current password</label>
                                <input id="current_password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">New password</label>
                                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm new password</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
