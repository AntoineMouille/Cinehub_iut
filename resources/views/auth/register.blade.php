<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg p-6">
        <div class="p-4 sm:p-7">
            <div class="text-center">
                <h1 class="block text-2xl font-bold text-(--color-text)">Inscription</h1>
                <p class="mt-2 text-sm text-(--color-text)">
                    Déjà inscrit ?
                    <a class="text-(--color-secondary) hover:text-(--color-secondary-hover) underline"
                       href="{{ route('login') }}">
                        Connectez-vous
                    </a>
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-6">
                @csrf

                <div class="grid gap-y-4">
                    <!-- Nom -->
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="nom">Nom</label>
                        <input id="nom" name="nom" type="text" value="{{ old('nom') }}" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                        @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prenom -->
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="prenom">Prenom</label>
                        <input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                        @error('prenom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="email">Adresse mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="password">Mot de passe</label>
                        <input id="password" name="password" type="password" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                        @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmation -->
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="password_confirmation">Confirmer le mot de passe</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                    </div>

                    <button type="submit"
                            class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded w-full">
                        S'inscrire
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

@include('components.footer')
</body>
</html>
