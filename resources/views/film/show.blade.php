@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-(--color-back) border border-(--color-text) shadow-lg rounded-lg overflow-hidden mt-10">

        {{-- En-tête / Affiche principale (Premier média image trouvé) --}}
        @php
            $poster = $film->medias->first(fn($m) => str_contains($m->type, 'image'));
            $urlHeader = $poster ? (str_starts_with($poster->url, 'http') ? $poster->url : asset('storage/' . $poster->url)) : null;
        @endphp

        @if($urlHeader)
            <img src="{{ $urlHeader }}" alt="Affiche" class="w-full h-64 object-cover">
        @elseif($film->media)
            <img src="{{ $film->media }}" alt="Affiche" class="w-full h-64 object-cover">
        @endif

        <div class="p-6">
            <h1 class="text-3xl font-bold mb-2 text-(--color-text)">{{ $film->titre }}</h1>

            <div class="text-sm text-(--color-text) mb-4 flex flex-wrap gap-2 items-center">
                <span>Sortie : {{ $film->date_sortie->format('d/m/Y') }}</span> |
                <span>Durée : {{ $film->duree }} min</span> |
                <span class="text-yellow-600 font-bold">Note : {{ $film->note }}/5</span>
            </div>

            @if($film->genres->isNotEmpty())
                <div class="mb-6">
                    @foreach($film->genres as $genre)
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">
                    {{ $genre->name }}
                </span>
                    @endforeach
                </div>
            @endif

            <h2 class="text-xl font-semibold mb-2 text-(--color-text)">Synopsis</h2>
            <p class="text-(--color-text) mb-8 border-b border-gray-700 pb-6">
                {{ $film->synopsis }}
            </p>

            {{-- SECTION MÉDIAS DÉTAILLÉS --}}
            <h2 class="text-xl font-semibold mb-4 text-(--color-text)">Galerie & Documents</h2>
            <div class="space-y-6 mb-8">
                @forelse($film->medias as $media)
                    @php
                        $url = str_starts_with($media->url, 'http') ? $media->url : asset('storage/' . $media->url);
                    @endphp

                    <div class="border border-gray-700 p-2 rounded bg-gray-900/50">
                        @if(str_contains($media->type, 'image'))
                            <img src="{{ $url }}" alt="{{ $media->description }}" class="w-full h-auto rounded shadow-md">
                        @elseif(str_contains($media->type, 'video'))
                            <video controls class="w-full rounded shadow-md">
                                <source src="{{ $url }}" type="{{ $media->type }}">
                                Votre navigateur ne supporte pas la lecture de vidéos.
                            </video>
                        @elseif(str_contains($media->type, 'pdf'))
                            <div class="flex items-center p-4 bg-white/10 rounded border border-white/20">
                                <span class="mr-3 text-red-500 font-bold">PDF</span>
                                <a href="{{ $url }}" target="_blank" class="text-blue-400 hover:underline">
                                    {{ $media->description ?: 'Consulter le document' }}
                                </a>
                            </div>
                        @endif
                        @if($media->description)
                            <p class="text-xs text-gray-400 mt-2 italic text-center">{{ $media->description }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-(--color-text) italic">Aucun média supplémentaire disponible.</p>
                @endforelse
            </div>

            <h2 class="text-xl font-semibold mb-4 text-(--color-text)">Casting</h2>
            @if($film->acteurs->isNotEmpty())
                <div class="grid grid-cols-1 gap-3 mb-8">
                    @foreach($film->acteurs as $acteur)
                        <x-actor-card :acteur="$acteur" :pivot="$acteur->pivot" />
                    @endforeach
                </div>
            @else
                <p class="text-(--color-text) italic mb-8">Aucun acteur renseigné pour ce film.</p>
            @endif

            <h2 class="text-xl font-semibold mb-4 text-(--color-text)">Commentaires</h2>
            <div class="mb-8">
                @php
                    $commentairesValides = $film->commentaires()->where('statut', 'validé')->latest()->get();
                @endphp

                @forelse($commentairesValides as $commentaire)
                    <x-commentaire-card :commentaire="$commentaire" />
                @empty
                    <p class="text-(--color-text) italic">Aucun commentaire pour le moment.</p>
                @endforelse
            </div>

            @auth
                <div class="bg-(--color-back) border border-(--color-text) p-6 rounded-lg">
                    <h3 class="text-lg font-bold mb-4 text-(--color-text)">Laisser un commentaire</h3>
                    <form action="{{ route('commentaires.store', $film->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="note" class="block text-sm font-medium text-(--color-text) mb-1">Note (/5)</label>
                            <input type="number" name="note" id="note" min="0" max="5" step="0.5" required
                                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900">
                        </div>
                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-(--color-text) mb-1">Votre avis</label>
                            <textarea name="content" id="content" rows="3" required
                                      class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-900"></textarea>
                        </div>
                        <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition">
                            Envoyer
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-gray-100 p-4 rounded text-center border border-gray-300">
                    <p class="text-gray-700">Vous devez être connecté pour laisser un commentaire.</p>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-bold">Se connecter</a>
                </div>
            @endauth

            <div class="mt-8 flex gap-4">
                <a href="{{ url("/") }}" class="inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
@endsection
