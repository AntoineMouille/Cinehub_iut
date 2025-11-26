<!-- resources/views/auth/login.blade.php -->
<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-primary)">
<div class="min-h-screen flex flex-col">
    @include('components.header')
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white/90 backdrop-blur rounded-xl shadow-lg border border-gray-200 p-6">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div class="text-center">
                    <h1 class="text-2xl font-bold text-(--color-back)">Connexion</h1>
                    <p class="text-sm mt-2">
                        Pas encore inscrit ?
                        <a href="{{ route('register') }}" class="text-(--color-secondary) underline">Créer un compte</a>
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
                    <label for="email" class="block text-(--color-back)">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required autofocus>
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <label for="password" class="block text-(--color-back)">Mot de passe</label>
                        <a href="{{ route('password.request') }}" class="text-(--color-secondary) text-sm underline">Mot de passe oublié ?</a>
                    </div>
                    <input type="password" id="password" name="password"
                           class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" class="border-gray-300 rounded">
                    <label for="remember" class="text-(--color-back)">Rester connecté</label>
                </div>

                <button type="submit"
                        class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded w-full">
                    Se connecter
                </button>
            </form>
        </div>
    </main>
    @include('components.footer')
</div>
</body>
</html>
