@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Create Employee</h1>

<form action="{{ route('employees.store') }}" method="POST">
    @include('employees.form')
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
