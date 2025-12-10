@include('components.header')
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 shadow-xl rounded-lg border border-gray-200 overflow-hidden">

    {{-- En-tête coloré identique à Film --}}
    <div class="bg-[var(--color-back,theme('colors.blue.600'))] p-6">
        {{-- Note: J'ai mis un fallback bleu si votre variable --color-back n'est pas chargée --}}
        <h1 class="text-3xl font-extrabold text-white text-center">Création utilisateur</h1>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="p-8 bg-white flex flex-col space-y-5">
        @csrf

        {{-- Nom --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Rôle --}}
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
            <select name="role" id="role"
                    class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50">
                <option value="user">Utilisateur</option>
                <option value="gestionnaire">Gestionnaire</option>
                <option value="admin">Administrateur</option>
            </select>
            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Mot de passe --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <input type="password" name="password" id="password" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Confirmation --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        {{-- Boutons --}}
        <div class="flex justify-between space-x-4 mt-2 pt-4">
            <a href="{{ route('users.index') }}"
               class="flex-1 text-center py-2 border border-gray-300 rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-100 transition duration-150">
                Annuler
            </a>

            <button type="submit"
                    class="flex-1 py-2 px-4 border border-transparent rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-150">
                Valider
            </button>
        </div>
    </form>
</div>

</body>
@include('components.footer')
