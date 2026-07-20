<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect Management System</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body>

<nav class="navbar navbar-dark bg-primary navbar-expand-lg">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            EduConnect Management System
        </a>

        <div class="text-white">

            {{ Auth::user()->name }}

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>
