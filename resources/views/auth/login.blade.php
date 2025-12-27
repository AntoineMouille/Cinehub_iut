<!-- resources/views/auth/login.blade.php -->
<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg p-6">
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div class="text-center">
                <h1 class="text-2xl font-bold text-(--color-text)">Connexion</h1>
                <p class="text-sm mt-2 text-(--color-text)">
                    Pas encore inscrit ?
                    <a href="{{ route('register') }}" class="text-(--color-secondary) hover:text-(--color-secondary-hover) underline">Créer un compte</a>
                </p>
            </div>

            @if ($errors->any())
                <div class="text-red-600 text-sm">
                    <ul class="list-disc ps-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="email" class="block text-sm font-medium text-(--color-text)">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required autofocus>
            </div>

            <div>
                <div class="flex justify-between items-center">
                    <label for="password" class="block text-sm font-medium text-(--color-text)">Mot de passe</label>
                    <a href="{{ route('password.request') }}" class="text-(--color-secondary) hover:text-(--color-secondary-hover) text-sm underline">Mot de passe oublié ?</a>
                </div>
                <input type="password" id="password" name="password"
                       class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" class="border-gray-300 rounded text-(--color-secondary) focus:ring-(--color-secondary)">
                <label for="remember" class="text-sm text-(--color-text)">Rester connecté</label>
            </div>

            <button type="submit"
                    class="w-full bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition duration-150">
                Se connecter
            </button>
        </form>
    </div>
</main>

@include('components.footer')
</body>
</html>
