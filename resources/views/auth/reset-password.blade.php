<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <h1 class="text-xl font-semibold mb-4">Réinitialiser le mot de passe</h1>

    @if(session('status'))
        <div class="text-green-600 mb-4">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="text-red-600 mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Token caché --}}
    <input type="hidden" name="token" value="{{ old('token', $request->token ?? $request->route('token')) }}">

    {{-- Email --}}
    <div class="mb-4">
        <label for="email" class="block mb-1">Adresse mail</label>
        <input id="email" name="email" type="email" required
               value="{{ old('email', $request->email ?? '') }}"
               class="block w-full px-3 py-2 border rounded" />
        @error('email')
        <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Mot de passe --}}
    <div class="mb-4">
        <label for="password" class="block mb-1">Nouveau mot de passe</label>
        <input id="password" name="password" type="password" required
               class="block w-full px-3 py-2 border rounded" />
        @error('password')
        <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Confirmation --}}
    <div class="mb-6">
        <label for="password_confirmation" class="block mb-1">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required
               class="block w-full px-3 py-2 border rounded" />
        @error('password_confirmation')
        <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">
        Réinitialiser mon mot de passe
    </button>
</form>
