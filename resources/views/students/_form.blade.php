@php $isEdit = isset($student); @endphp

@if($isEdit)
    <label>User Account</label>
    <p>
        <strong>Name:</strong> {{ $student->user->name }}<br>
        <strong>Email:</strong> {{ $student->user->email }}
    </p>
@elseif($users->isEmpty())
    <p class="error">
        No student accounts without a profile.
        <a href="{{ route('users.create') }}">Create a user with the Student role first</a>
    </p>
@else
    <label for="user_id">User Account</label>
    <select id="user_id" name="user_id" required>
        <option value="">-- Select user account --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                @selected((string) old('user_id', $preselectedUserId ?? '') === (string) $user->id)>
                {{ $user->name }} - {{ $user->email }}
            </option>
        @endforeach
    </select>
    @error('user_id') <div class="error">{{ $message }}</div> @enderror
@endif

@if($isEdit || $users->isNotEmpty())
    <label for="student_id">Student ID</label>
    <input id="student_id" type="text" name="student_id" value="{{ old('student_id', $student->student_id ?? '') }}" required>
    @error('student_id') <div class="error">{{ $message }}</div> @enderror

    <label for="name">First Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $student->name ?? '') }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="middlename">Middle name</label>
    <input id="middlename" type="text" name="middlename" value="{{ old('middlename', $student->middlename ?? '') }}">
    @error('middlename') <div class="error">{{ $message }}</div> @enderror

    <label for="lastname">Last name</label>
    <input id="lastname" type="text" name="lastname" value="{{ old('lastname', $student->lastname ?? '') }}" required>
    @error('lastname') <div class="error">{{ $message }}</div> @enderror

    <label for="department_id">Department</label>
    <select id="department_id" name="department_id" required>
        <option value="">-- Select --</option>
        @foreach($departments as $department)
            <option value="{{ $department->department_id }}"
                @selected((string) old('department_id', $student->department_id ?? '') === (string) $department->department_id)>
                {{ $department->department_id }} - {{ $department->college }}
            </option>
        @endforeach
    </select>
    @error('department_id') <div class="error">{{ $message }}</div> @enderror
@endif