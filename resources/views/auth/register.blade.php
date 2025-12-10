<body class="bg-(--color-primary)">
@include('components.header')
<layout.guest>
    <div class="flex-grow flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white/90 backdrop-blur rounded-xl shadow-lg border border-gray-200 p-6">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-(--color-back) dark:text-white">Inscription</h1>
                    <p class="mt-2 text-sm text-(--color-back) dark:text-neutral-400">
                        Déjà inscrit ?
                        <a class="text-(--color-secondary) underline"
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
                            <label class="mb-3 dark:text-white" for="name">Nom</label>
                            <input id="nom" name="nom" type="text" value="{{ old('nom') }}" required
                                   class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" />
                            @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nom -->

                        <div>
                            <label class="mb-3 dark:text-white" for="name">Prenom</label>
                            <input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" required
                                   class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded0" />
                            @error('prenom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="mb-3 dark:text-white" for="email">Adresse mail</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" />
                            @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div>
                            <label class="mb-3 dark:text-white" for="password">Mot de passe</label>
                            <input id="password" name="password" type="password" required
                                   class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" />
                            @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirmation -->
                        <div>
                            <label class="mb-3 dark:text-white" for="password_confirmation">Confirmer le mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" />
                        </div>

                        <button type="submit"
                                class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded w-full">
                            S'inscrire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</layout.guest>
@include('components.footer')
