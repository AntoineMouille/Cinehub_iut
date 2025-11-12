<!doctype html>
<html>
@include('head')
<body class="bg-(--color-primary)">
<div class="min-h-screen flex flex-col">
        @include('header')
        <main class="flex-grow p-4">

            @yield('content')
        </main>
        @include('footer')
</div>
</body>
</html>
