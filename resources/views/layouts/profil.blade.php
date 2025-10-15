

<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>
<body>
<div class="min-h-screen flex flex-col">
    <header class="bg-gray-800 text-white p-4">
        <h1 class="text-2xl"><a href="{{ url("/") }}">Mon Application Laravel</a></h1>
    </header>
    <main class="flex-grow p-4">
       <form method="POST" >{{-- action="{{ route('profile.update') }}"--}}
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-gray-700">Nom</label>
                <input type="text" id="name" name="name"  class="w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input type="email" id="email" name="email" class="w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" id="password" name="password" class="w-full p-2 border border-gray-300 rounded">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700">Confirmer le nouveau mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full p-2 border border-gray-300 rounded">
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Mettre à jour le profil
            </button>

        </form>
    </main>
    <footer class="bg-gray-800 text-white p-4 text-center">
        &copy; 2024 Mon Application Laravel
    </footer>
</div>
</body>
</html>
