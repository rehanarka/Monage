<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')

    <title>@yield('title', 'Monage')</title>
    @stack('styles')
</head>

<body class="min-h-screen bg-slate-100 font-poppins">

    @include('partials.header')

    <main class="pt-18">
        @yield('content')
    </main>

</body>
</html>
