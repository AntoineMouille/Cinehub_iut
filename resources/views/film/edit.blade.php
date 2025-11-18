<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier - {{ $film->titre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">

    {{-- En-tête --}}
    <div class="bg-black text-white p-6">
        <h1 class="text-3xl font-bold">✏️ Modifier le film</h1>
        <p class="text-blue-100 mt-2">Film : {{ $film->titre }}</p>
    </div>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-600 text-red-700 p-4 m-6">
            <p class="font-bold mb-2">⚠️ Erreurs de validation :</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ route('films.update', $film->id) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        {{-- Titre --}}
        <div class="mb-4">
            <label for="titre" class="block text-sm font-semibold text-gray-700 mb-2">
                Titre <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="titre"
                   id="titre"
                   value="{{ old('titre', $film->titre) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Ex: Inception">
        </div>

        {{-- Synopsis --}}
        <div class="mb-4">
            <label for="synopsis" class="block text-sm font-semibold text-gray-700 mb-2">
                Description
            </label>
            <textarea name="synopsis"
                      id="synopsis"
                      rows="5"
                      class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Synopsis du film...">{{ old('synopsis', $film->synopsis) }}</textarea>
        </div>

        {{-- Date de sortie --}}
        <div class="mb-4">
            <label for="date_sortie" class="block text-sm font-semibold text-gray-700 mb-2">
                Date de sortie <span class="text-red-500">*</span>
            </label>
            <input type="date"
                   name="date_sortie"
                   id="date_sortie"
                   value="{{ old('date_sortie', $film->date_sortie?->format('Y-m-d')) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Grille 2 colonnes : Durée et Genre --}}
        <div class="grid grid-cols-2 gap-4 mb-4">

            {{-- Durée --}}
            <div>
                <label for="duree" class="block text-sm font-semibold text-gray-700 mb-2">
                    Durée (minutes) <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       name="duree"
                       id="duree"
                       value="{{ old('duree', $film->duree) }}"
                       required
                       min="1"
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Ex: 148">
            </div>

            {{-- Genre --}}
            <div>
                <label for="genre" class="block text-sm font-semibold text-gray-700 mb-2">
                    Genre <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="genre"
                       id="genre"
                       value="{{ old('genre', $film->genre) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Ex: Science-Fiction">
            </div>

        </div>

        {{-- Réalisateur --}}
        <div class="mb-4">
            <label for="realisateur" class="block text-sm font-semibold text-gray-700 mb-2">
                Réalisateur <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="realisateur"
                   id="realisateur"
                   value="{{ old('realisateur', $film->realisateur) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Ex: Christopher Nolan">
        </div>

        {{-- URL de l'affiche (media) --}}
        <div class="mb-4">
            <label for="media" class="block text-sm font-semibold text-gray-700 mb-2">
                URL de l'affiche
            </label>
            <input type="url"
                   name="media"
                   id="media"
                   value="{{ old('media', $film->media) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="https://picsum.photos/seed/quod/640/480">
            <p class="text-xs text-gray-500 mt-1">URL vers l'affiche du film</p>
        </div>

        {{-- Note --}}
        <div class="mb-6">
            <label for="note" class="block text-sm font-semibold text-gray-700 mb-2">
                Note (sur 10)
            </label>
            <input type="number"
                   name="note"
                   id="note"
                   value="{{ old('note', $film->note) }}"
                   min="0"
                   max="10"
                   step="0.1"
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Ex: 8.5">
        </div>

        {{-- Boutons d'action --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
                Mettre à jour
            </button>
            <a href="{{ route('layouts.index') }}"
               class="bg-gray-500 text-white px-6 py-3 rounded hover:bg-gray-600">
                Annuler
            </a>
        </div>

    </form>
</div>

</body>

</html>
