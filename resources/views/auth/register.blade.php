<!-- resources/views/auth/register.blade.php -->
<layout.guest>
    <div class="mx-auto max-w-xl">
        <div class="mt-7 bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Inscription</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Déjà inscrit ?
                        <a class="text-blue-600 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium dark:text-blue-500"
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
                                   class="block w-full rounded-md border-gray-200 px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nom -->

                        <div>
                            <label class="mb-3 dark:text-white" for="name">Prenom</label>
                            <input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" required
                                   class="block w-full rounded-md border-gray-200 px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            @error('prenom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="mb-3 dark:text-white" for="email">Adresse mail</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   class="block w-full rounded-md border-gray-200 px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div>
                            <label class="mb-3 dark:text-white" for="password">Mot de passe</label>
                            <input id="password" name="password" type="password" required
                                   class="block w-full rounded-md border-gray-200 px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirmation -->
                        <div>
                            <label class="mb-3 dark:text-white" for="password_confirmation">Confirmer le mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   class="block w-full rounded-md border-gray-200 px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 mt-2 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden">
                            S'inscrire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</layout.guest>
