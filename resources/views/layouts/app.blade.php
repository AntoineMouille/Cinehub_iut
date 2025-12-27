<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow">
    @yield('content')
</main>

@include('components.footer')
</body>
</html>
