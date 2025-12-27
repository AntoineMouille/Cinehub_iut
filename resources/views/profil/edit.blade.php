@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg mt-10">
    <h1 class="text-2xl font-semibold mb-6 text-(--color-text) text-center">Modifier le profil</h1>

    @php($profile = $user ?? Auth::user())

    <form method="POST" action="{{ route('profil.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nom" class="block text-sm font-medium text-(--color-text) mb-1">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $profile->nom) }}"
                   class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
        </div>

        <div class="mb-4">
            <label for="prenom" class="block text-sm font-medium text-(--color-text) mb-1">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $profile->prenom) }}"
                   class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-(--color-text) mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}"
                   class="w-full p-2 border border-gray-300 rounded bg-white text-gray-900 focus:ring-2 focus:ring-(--color-secondary) focus:border-transparent" required>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex justify-end gap-4">
            <a href="{{ route('profil.show') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                Annuler
            </a>
            <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
