<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>
<body>
<div class="min-h-screen flex flex-col">
        <header class="bg-gray-800 text-white p-4 flex items-center">
            <h1 class="text-2xl"><a href="{{ url("/") }}">Mon Application Laravel</a></h1>

            <button  class="ml-300 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <a href="{{ url("/profil") }}">profil</a> </button>


        </header>
        <main class="flex-grow p-4">
            @yield('content')
        </main>
        <footer class="bg-gray-800 text-white p-4 text-center">
            &copy; 2025 CinéHub
        </footer>
</div>
</body>
</html>
