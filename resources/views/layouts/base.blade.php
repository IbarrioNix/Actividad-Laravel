<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}"> 
    <title>Proyecto Laravel</title>
</head>
<body class="d-flex flex-column min-vh-100">

    @include('layouts.partials.menu')

    @yield('content')
    
    @include('layouts.partials.footer')
    
</body>
</html>