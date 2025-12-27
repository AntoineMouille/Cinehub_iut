@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 shadow-xl rounded-lg border border-(--color-text) overflow-hidden">

    <div class="bg-(--color-secondary) p-6">
        <h1 class="text-3xl font-extrabold text-white text-center">Modifier : {{ $user->nom }} {{ $user->prenom }}</h1>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-8 bg-(--color-back) flex flex-col space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="nom" class="block text-sm font-medium text-(--color-text) mb-1">Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $user->nom) }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div>
            <label for="prenom" class="block text-sm font-medium text-(--color-text) mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-(--color-text) mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-(--color-text) mb-1">Rôle</label>
            <select name="role"
                    class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900">
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Utilisateur</option>
                <option value="gestionnaire" {{ $user->role == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
        </div>

        <hr class="border-gray-200 my-2">

        <div>
            <h3 class="text-sm font-bold text-(--color-text) uppercase tracking-wide mb-3">Changer le mot de passe (Optionnel)</h3>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-(--color-text) mb-1">Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laisser vide pour conserver l'actuel"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-(--color-text) mb-1">Confirmer nouveau mot de passe</label>
            <input type="password" name="password_confirmation"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div class="flex justify-between space-x-4 mt-2 pt-4">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Annuler</a>
            <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
