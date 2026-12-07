@extends('students.layout')

@section('content')
    <h1>Add student</h1>

    @if($users->isEmpty())
        @include('students._form')
    @else
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            @include('students._form')

            <p style="margin-top:1.2rem">
                <button class="btn">Save</button>
                <a href="{{ route('students.index') }}" class="btn btn-gray">Cancel</a>
            </p>
        </form>
    @endif
@endsection