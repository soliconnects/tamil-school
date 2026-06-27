@extends('layouts.app')


@section('content')


<div class="card">


<div class="card-header">

<h3>
Dashboard
</h3>


</div>


<div class="card-body">


Welcome,

{{ auth()->user()->name }}


</div>


</div>


@endsection