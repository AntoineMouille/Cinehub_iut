<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg p-6">

        @if(session('status'))
            <div class="text-green-600 mb-4 text-center">{{ session('status') }}</div>
        @endif

        <div class="p-4 sm:p-7">
            <h1 class="text-xl font-semibold mb-4 text-center text-(--color-text)">Réinitialiser le mot de passe</h1>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                {{-- Token caché --}}
                <input type="hidden" name="token" value="{{ old('token', $request->token ?? $request->route('token')) }}">

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block mb-1 text-sm font-medium text-(--color-text)">Adresse mail</label>
                    <input id="email" name="email" type="email" required
                           value="{{ old('email', $request->email ?? '') }}"
                           class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                    @error('email')
                    <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="mb-4">
                    <label for="password" class="block mb-1 text-sm font-medium text-(--color-text)">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password" required
                           class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                    @error('password')
                    <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirmation --}}
                <div class="mb-6">
                    <label for="password_confirmation" class="block mb-1 text-sm font-medium text-(--color-text)">Confirmer le mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                    @error('password_confirmation')
                    <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition">
                    Réinitialiser le mot de passe
                </button>
            </form>
        </div>
    </div>
</main>

@include('components.footer')
</body>
</html>
