@include('components.header')
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 shadow-xl rounded-lg border border-gray-200 overflow-hidden">

    <div class="bg-[var(--color-back,theme('colors.blue.600'))] p-6">
        <h1 class="text-3xl font-extrabold text-white text-center">Modifier : {{ $user->name }}</h1>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-8 bg-white flex flex-col space-y-5">
        @csrf
        @method('PUT')

        {{-- Nom --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        {{-- Rôle --}}
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
            <select name="role"
                    class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50">
                <option value="user" {{ $user->role == 'users' ? 'selected' : '' }}>Utilisateur</option>
                <option value="gestionnaire" {{ $user->role == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
        </div>

        <hr class="border-gray-200 my-2">

        <div>
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Changer le mot de passe (Optionnel)</h3>
        </div>

        {{-- Nouveau MDP --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laisser vide pour conserver l'actuel"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        {{-- Confirmation --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer nouveau mot de passe</label>
            <input type="password" name="password_confirmation"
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
                Mettre à jour
            </button>
        </div>
    </form>
</div>

</body>
@include('components.footer')
