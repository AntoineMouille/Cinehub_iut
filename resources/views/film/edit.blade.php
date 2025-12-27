<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier - {{ $film->titre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden mb-20">

    <div class="bg-black text-white p-6">
        <h1 class="text-3xl font-bold">Modifier le film</h1>
        <p class="text-blue-100 mt-2">Film : {{ $film->titre }}</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-600 text-red-700 p-4 m-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('films.update', $film->id) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Titre</label>
            <input type="text" name="titre" value="{{ old('titre', $film->titre) }}" required class="w-full px-4 py-2 border rounded"/>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Date de sortie</label>
                <input type="date" name="date_sortie" value="{{ old('date_sortie', $film->date_sortie?->format('Y-m-d')) }}" required class="w-full px-4 py-2 border rounded"/>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Durée (min)</label>
                <input type="number" name="duree" value="{{ old('duree', $film->duree) }}" required class="w-full px-4 py-2 border rounded"/>
            </div>
        </div>

        <div class="mb-6 border p-4 rounded bg-gray-50">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Genres</label>
            <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto">
                @foreach($genres as $genre)
                    <label class="inline-flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-1 rounded">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                               @if($film->genres->contains($genre->id)) checked @endif
                               class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">{{ $genre->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mb-6 border p-4 rounded bg-gray-50">
            <label class="block text-lg font-semibold text-gray-800 mb-3">Casting</label>
            <p class="text-xs text-gray-500 mb-3">Pour supprimer un acteur, remettez le choix sur "Choisir un acteur...".</p>

            <div class="space-y-3">
                @foreach($film->acteurs as $index => $acteurFilm)
                    <div class="flex flex-col sm:flex-row gap-2 p-2 bg-white rounded border border-gray-200 shadow-sm">
                        <div class="flex-1">
                            <select name="acteurs[{{ $index }}][id]" class="w-full p-2 text-sm border rounded bg-blue-50">
                                <option value="">Choisir un acteur...</option>
                                @foreach($acteurs as $a)
                                    <option value="{{ $a->id }}" @if($a->id == $acteurFilm->id) selected @endif>
                                        {{ $a->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="acteurs[{{ $index }}][role]" value="{{ $acteurFilm->pivot->role }}" placeholder="Rôle" class="w-full p-2 text-sm border rounded">
                        </div>
                        <div class="w-24">
                            <input type="number" name="acteurs[{{ $index }}][note]" value="{{ $acteurFilm->pivot->note }}" placeholder="Note" min="0" max="5" step="0.1" class="w-full p-2 text-sm border rounded">
                        </div>
                    </div>
                @endforeach


                @php $startIndex = $film->acteurs->count(); @endphp
                @for ($i = 0; $i < 2; $i++)
                    <div class="flex flex-col sm:flex-row gap-2 p-2 bg-gray-50 rounded border border-gray-200 border-dashed">
                        <div class="flex-1">
                            <select name="acteurs[{{ $startIndex + $i }}][id]" class="w-full p-2 text-sm border rounded">
                                <option value="">Ajouter un acteur...</option>
                                @foreach($acteurs as $a)
                                    <option value="{{ $a->id }}">{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="acteurs[{{ $startIndex + $i }}][role]" placeholder="Nouveau rôle" class="w-full p-2 text-sm border rounded">
                        </div>
                        <div class="w-24">
                            <input type="number" name="acteurs[{{ $startIndex + $i }}][note]" placeholder="Note" min="0" max="5" step="0.1" class="w-full p-2 text-sm border rounded">
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="synopsis" rows="5" class="w-full px-4 py-2 border rounded">{{ old('synopsis', $film->synopsis) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Note (sur 5)</label>
            <input type="number" name="note" value="{{ old('note', $film->note) }}" min="0" max="5" step="0.1" class="w-full px-4 py-2 border rounded">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">URL de l'affiche</label>
            <input type="url" name="media" value="{{ old('media', $film->media) }}" class="w-full px-4 py-2 border rounded">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Mettre à jour</button>
            <a href="{{ route('layouts.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded hover:bg-gray-600 text-center">Annuler</a>
        </div>

    </form>
</div>

</body>
</html>
