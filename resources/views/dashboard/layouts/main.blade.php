<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body>

    @include('dashboard.layouts.header')

    @include('dashboard.layouts.sidebar')

    <div class="mt-10 sm:ml-64">
            @yield('container')
     </div>


</body>

</html>