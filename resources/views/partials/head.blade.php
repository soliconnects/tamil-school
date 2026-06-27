<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>@yield('title', config('app.name'))</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

<!-- Font Awesome -->
<link rel="stylesheet"
      href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

<!-- AdminLTE -->
<link rel="stylesheet"
      href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">