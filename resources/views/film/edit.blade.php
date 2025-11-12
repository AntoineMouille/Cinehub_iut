@extends('layouts.app')

@section('title', 'Modifier - ' . $film->title)

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="bg-gray-800 rounded-lg shadow-xl p-8">
            <h1 class="text-4xl font-bold mb-2 text-center">✏️ Modifier le Film</h1>
            <p class="text-gray-400 text-center mb-8">{{ $film->title }}</p>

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

            <form action="{{ route('films.update', $film->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="title">Titre du film *</label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $film->title) }}"
                           class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                           required>
                </div>

                @if($film->media)
                    <div class="mb-4">
                        <label class="block text-gray-300 font-bold mb-2">Affiche actuelle</label>
                        <img src="{{ $film->media }}" alt="{{ $film->title }}" class="w-48 rounded-lg shadow-lg">
                    </div>
                @endif

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="media">URL de l'affiche</label>
                    <input type="url"
                           name="media"
                           id="media"
                           value="{{ old('media', $film->media) }}"
                           placeholder="https://exemple.com/affiche.jpg"
                           class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2" for="body">Description *</label>
                    <textarea name="body"
                              id="body"
                              rows="8"
                              class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                              required>{{ old('body', $film->body) }}</textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-red-600 text-white px-8 py-4 rounded-lg hover:bg-red-700 transition font-bold text-lg">
                        💾 Mettre à jour
                    </button>
                    <a href="{{ route('films.show', $film->id) }}"
                       class="flex-1 text-center bg-gray-700 text-white px-8 py-4 rounded-lg hover:bg-gray-600 transition font-bold text-lg">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
