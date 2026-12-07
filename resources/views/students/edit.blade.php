@extends('students.layout')

@section('content')
    <h1>Edit student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('students._form')

        <p style="margin-top:1.2rem">
            <button class="btn">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-gray">Cancel</a>
        </p>
    </form>
@endsection