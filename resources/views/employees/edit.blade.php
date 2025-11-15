@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Edit Employee</h1>

<form action="{{ route('employees.update', $employee) }}" method="POST">
    @csrf
    @method('PUT')
    @include('employees.form')
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
