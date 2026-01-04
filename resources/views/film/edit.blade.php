@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-(--color-back) border border-(--color-text) shadow-lg rounded-lg overflow-hidden mt-10 mb-20">

        <div class="bg-(--color-secondary) text-white p-6">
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
                <label class="block text-sm font-semibold text-(--color-text) mb-2">Titre</label>
                <input type="text" name="titre" value="{{ old('titre', $film->titre) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"/>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-(--color-text) mb-2">Date de sortie</label>
                    <input type="date" name="date_sortie" value="{{ old('date_sortie', $film->date_sortie?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"/>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-(--color-text) mb-2">Durée (min)</label>
                    <input type="number" name="duree" value="{{ old('duree', $film->duree) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"/>
                </div>
            </div>

            <div class="mb-6 border border-gray-300 p-4 rounded bg-white">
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

            <div class="mb-4">
                <label class="block text-sm font-semibold text-(--color-text) mb-2">Synopsis</label>
                <textarea name="synopsis" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900">{{ old('synopsis', $film->synopsis) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-(--color-text) mb-2">Note (/5)</label>
                <input type="number" name="note" step="0.1" min="0" max="5" value="{{ old('note', $film->note) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"/>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-(--color-text) mb-2">Lien media</label>
                <input type="url" name="url" value="{{ old('media') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"/>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('films.show', $film->id) }}" class="px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white rounded transition">
                    Mettre à jour les infos
                </button>
            </div>
        </form>

        <hr class="mx-6 border-gray-700">

        <div class="p-6">
            <h2 class="text-xl font-bold mb-4 text-(--color-text)">Gestion des Médias</h2>

            <div class="space-y-3 mb-8">
                @forelse($film->medias as $media)
                    <div class="flex items-center justify-between p-3 bg-white/5 border border-gray-700 rounded">
                        <div class="flex items-center space-x-3">
                            <span class="text-xs px-2 py-1 bg-gray-700 rounded text-gray-300">{{ explode('/', $media->type)[0] }}</span>
                            <span class="text-sm text-(--color-text) truncate max-w-xs">{{ $media->description ?: $media->url }}</span>
                        </div>
                        <form action="{{ route('medias.delete', $media->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce média ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold">Supprimer</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 italic">Aucun média associé.</p>
                @endforelse
            </div>

            <div class="bg-gray-800/50 p-4 rounded border border-dashed border-gray-600">
                <h3 class="text-md font-semibold mb-3 text-white">Ajouter un fichier</h3>
                <form action="{{ route('medias.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="film_id" value="{{ $film->id }}">

                    <div>
                        <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.mp4,.mp3,.mov,.avi,.pdf" required class="w-full text-sm  file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 ">
                    </div>


                    <button type="submit" class="w-full py-2 bg-green-600 hover:bg-green-700 text-white rounded font-bold transition">
                        Uploader le fichier
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
