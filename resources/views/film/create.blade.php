@extends('layouts.app')

@section('title', 'Ajouter un film')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="bg-gray-800 rounded-lg shadow-xl p-8">
            <h1 class="text-4xl font-bold mb-8 text-center">🎬 Ajouter un Nouveau Film</h1>

            <!-- Affichage des erreurs -->
            @if($errors->any())
                <div class="bg-red-500 text-white px-6 py-4 rounded-lg mb-6">
                    <p class="font-bold mb-2">❌ Erreurs de validation :</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('films.store') }}" method="POST">
                @csrf

                <!-- Titre -->
                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="title">
                        Titre du film *
                    </label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           placeholder="Ex: Inception, Interstellar..."
                           class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                           required>
                </div>

                <!-- URL de l'affiche -->
                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="media">
                        URL de l'affiche
                    </label>
                    <input type="url"
                           name="media"
                           id="media"
                           value="{{ old('media') }}"
                           placeholder="https://exemple.com/affiche.jpg"
                           class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white">
                    <p class="text-gray-400 text-sm mt-1">💡 Conseil: Utilisez une URL d'image valide (JPG, PNG, WEBP)</p>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="body">
                        Description / Synopsis *
                    </label>
                    <textarea name="body"
                              id="body"
                              rows="8"
                              placeholder="Décrivez le film, son histoire, ses acteurs..."
                              class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                              required>{{ old('body') }}</textarea>
                </div>

                <!-- Boutons -->
                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-red-600 text-white px-8 py-4 rounded-lg hover:bg-red-700 transition font-bold text-lg">
                        📤 Ajouter le Film
                    </button>
                    <a href="{{ route('films.index') }}"
                       class="flex-1 text-center bg-gray-700 text-white px-8 py-4 rounded-lg hover:bg-gray-600 transition font-bold text-lg">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
