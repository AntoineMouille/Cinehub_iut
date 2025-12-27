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

        @if($errors->has('email'))
            <div class="text-red-600 mb-4 text-center">{{ $errors->first('email') }}</div>
        @endif

        <div class="p-4 sm:p-7">
            <div class="text-center">
                <h1 class="block text-2xl font-bold text-(--color-text)">Mot de passe oublié</h1>
                <p class="mt-2 text-sm text-(--color-text)">
                    Réinitialise ton mot de passe
                </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="mt-6">
                @csrf
                <div class="grid gap-y-4">
                    <div>
                        <label class="mb-3 block text-sm font-medium text-(--color-text)" for="email">Adresse mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" />
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-center gap-4 mt-4">
                        <a href="{{ url("/") }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                            Annuler
                        </a>
                        <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition">
                            Envoyer
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</main>

@include('components.footer')
</body>
</html>
