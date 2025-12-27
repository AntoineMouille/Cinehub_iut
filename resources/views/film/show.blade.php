@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-(--color-back) border border-(--color-text) shadow-lg rounded-lg overflow-hidden mt-10">

    @php
        $poster = $film->medias->first(fn($m) => str_contains($m->type, 'image'));
        $url = $poster ? (str_starts_with($poster->url, 'http') ? $poster->url : asset('storage/' . $poster->url)) : null;
    @endphp

    @if($url)
        <img src="{{ $url }}" alt="Affiche" class="w-full h-64 object-cover">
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

        {{-- Liste des commentaires validés --}}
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

        {{-- Formulaire d'ajout de commentaire --}}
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

        <div class="mt-8">
            <a href="{{ route('layouts.index') }}" class="inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                Retour à la liste
            </a>
        </div>
    </div>
</div>
@endsection
