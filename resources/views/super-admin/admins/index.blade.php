@extends('layouts.app')


@section('content')

<div class="card">

<div class="card-header">

<h3>
Admin List
</h3>

<a href="{{ route('super-admin.admins.create') }}"
class="btn btn-primary float-right">

Add Admin

</a>

</div>


<div class="card-body">


<table class="table table-bordered">


<tr>

<th>Code</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>

</tr>


@foreach($admins as $admin)

<tr>

<td>
{{ $admin->employee_id }}
</td>


<td>
{{ $admin->first_name }}
{{ $admin->last_name }}
</td>


<td>
{{ $admin->user->email }}
</td>


<td>

@if($admin->status)

<span class="badge badge-success">
Active
</span>

@else

<span class="badge badge-danger">
Inactive
</span>

@endif

</td>


</tr>

@endforeach


</table>


{{ $admins->links() }}


</div>


</div>


@endsection