<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow p-4 flex justify-center">
    <div class="w-full max-w-2xl bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-(--color-text)">Mon Profil</h1>

        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-(--color-text) mb-1">Nom</label>
                <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->nom) }}"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-(--color-text) mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-(--color-text) mb-1">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" id="password" name="password"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent">
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-(--color-text) mb-1">Confirmer le nouveau mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent">
            </div>

            <button type="submit" class="w-full bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition">
                Mettre à jour le profil
            </button>

        </form>
    </div>
</main>

@include('components.footer')
</body>
</html>
