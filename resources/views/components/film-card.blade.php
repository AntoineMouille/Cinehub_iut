@props(['film'])

{{-- Ce composant attend de recevoir une variable nommée $film --}}
<div class="border rounded-lg shadow-md p-4 bg-white">

    @if($film->media) {{-- Si url pas vide --}}
        <a href="{{ route('films.show', $film->id) }}"> {{-- Lien ajouté autour de l'image pour la rendre cliquable --}}
            <img src="{{ $film->media }}" {{-- Affiche l'image --}}
                 alt="Affiche de {{ $film->titre }}"
                class="w-full h-auto" {{-- Un peu de style --}}
            >
        </a>
    @else
        <div class="h-48 w-full bg-gray-100 flex items-center justify-center"> {{--Un fond gris si il n'y a pas d'affiche--}}
            <span class="text-gray-400 text-sm">Pas d'affiche</span>
        </div>
    @endif

    <div class="p-4">
        <h3 class="text-xl font-bold mb-2">{{ $film->titre }}</h3>

        <div class="text-sm text-gray-600 mb-3">
            <p>Sortie le : {{ $film->date_sortie->format('d/m/Y') }}</p>
            <p>Durée : {{ $film->duree }} minutes</p>
        </div>

        <div class="mb-3">
            <span class="inline-block bg-yellow-400 text-white px-2 py-1 rounded-full text-xs font-semibold">
                Note : {{ $film->note }} / 5
            </span>
        </div>

        <p class="text-gray-700 text-sm">
        {{ $film->synopsis }}
        </p>
    </div>
</div>
