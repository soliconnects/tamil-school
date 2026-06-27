<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    Tamil School ERP
</title>


<link rel="stylesheet"
href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">


<link rel="stylesheet"
href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">


</head>


<body class="hold-transition sidebar-mini">


<div class="wrapper">


@include('layouts.navbar')


@include('layouts.sidebar')


<div class="content-wrapper">


<section class="content p-3">


@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif


@if(session('credentials'))

<div class="alert alert-warning">

<h5>Admin Created</h5>

Email:
{{ session('credentials')['email'] }}

<br>

Password:
{{ session('credentials')['password'] }}

</div>

@endif


@yield('content')


</section>


</div>


</div>


<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>


</body>

</html>