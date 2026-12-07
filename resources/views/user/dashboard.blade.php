<div>
    <!-- Very little is needed to make a happy life. - Marcus Aurelius -->
</div>
<!DOCTYPE html>
<html lang="en">

@include('partials.header')
<title>My Dashboard</title>

<body class="hold-transition">
<div class="container mt-5">

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card card-primary card-outline">
    <div class="card-header">
      <h3 class="card-title">My Profile</h3>
    </div>
    <div class="card-body">
      @if ($student)
        <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
        <p><strong>Name:</strong> {{ $student->name }} {{ $student->middlename }} {{ $student->lastname }}</p>
        <p><strong>Department:</strong> {{ $student->department->college ?? '-' }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
      @else
        <p>No student record is linked to this account yet.</p>
      @endif
    </div>
    <div class="card-footer">
      @if ($student)
        <a href="{{ route('student.profile.edit') }}" class="btn btn-primary">Edit My Profile</a>
      @endif
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger">Logout</button>
      </form>
    </div>
  </div>

</div>
</body>
</html>