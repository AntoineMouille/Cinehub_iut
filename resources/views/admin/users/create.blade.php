@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 shadow-xl rounded-lg border border-(--color-text) overflow-hidden">

    <div class="bg-(--color-secondary) p-6">
        <h1 class="text-3xl font-extrabold text-white text-center">Création utilisateur</h1>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="p-8 bg-(--color-back) flex flex-col space-y-5">
        @csrf

        <div>
            <label for="nom" class="block text-sm font-medium text-(--color-text) mb-1">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
            @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="prenom" class="block text-sm font-medium text-(--color-text) mb-1">Prénom</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
            @error('prenom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-(--color-text) mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-(--color-text) mb-1">Rôle</label>
            <select name="role" id="role"
                    class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900">
                <option value="user">Utilisateur</option>
                <option value="gestionnaire">Gestionnaire</option>
                <option value="admin">Administrateur</option>
            </select>
            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-(--color-text) mb-1">Mot de passe</label>
            <input type="password" name="password" id="password" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-(--color-text) mb-1">Confirmer mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"/>
        </div>

        <div class="flex justify-between space-x-4 mt-2 pt-4">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Annuler</a>
            <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">Créer</button>
        </div>
    </form>
</div>
@endsection
