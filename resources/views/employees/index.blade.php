@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Employees</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">Create Employee</a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">Filter by Company</label>
        <select id="companyFilter" class="form-select">
            <option value="">All Companies</option>
            @foreach($companies as $company)
                <option value="{{ $company->name }}">{{ $company->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<table class="table table-bordered" id="employeesTable">
    <thead>
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Company</th>
        <th>Manager</th>
        <th>Country</th>
        <th>State</th>
        <th>City</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->first_name }}</td>
            <td>{{ $employee->last_name }}</td>
            <td>{{ $employee->email }}</td>
            <td>{{ $employee->phone }}</td>
            <td>{{ optional($employee->company)->name }}</td>
            <td>{{ optional($employee->manager)->first_name }} {{ optional($employee->manager)->last_name }}</td>
            <td>{{ $employee->country }}</td>
            <td>{{ $employee->state }}</td>
            <td>{{ $employee->city }}</td>
            <td>
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        var table = $('#employeesTable').DataTable();

        $('#companyFilter').on('change', function () {
            var value = $(this).val();
            table.column(5).search(value).draw();
        });
    });
</script>
@endpush
