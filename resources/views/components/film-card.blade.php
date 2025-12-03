@props(['film'])

{{-- Carte de film - hauteur uniforme --}}
<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full">

    {{-- Image (hauteur fixe) --}}
    @if($film->media)
        <img src="{{ $film->media }}"
             alt="{{ $film->titre }}"
             class="w-full h-48 object-cover">
    @else
        <div class="h-48 w-full bg-gray-200 flex items-center justify-center">
            <span class="text-gray-400 text-5xl">🎬</span>
        </div>
    @endif

    {{-- Contenu --}}
    <div class="p-5 flex flex-col flex-1">

        {{-- Titre --}}
        <h3 class="text-xl font-bold text-gray-900 mb-3">
            {{ $film->titre }}
        </h3>

        {{-- Synopsis (occupe l'espace disponible) --}}
        <p class="text-gray-700 text-sm mb-4 flex-1">
            {{ $film->synopsis }}
        </p>

        {{-- Informations (en bas avant les boutons) --}}
        <div class="text-sm text-gray-900 mb-4 space-y-1">
            <p>Sortie : {{ $film->date_sortie->format('d/m/Y') }}</p>
            <p>Durée : {{ $film->duree }} min</p>
            <p class="font-bold">Note : {{ $film->note }}/5</p>
        </div>

        {{-- Boutons (toujours en bas) --}}


            <div class="flex gap-2">
                <a href="{{ route('films.show', $film->id) }}"
                   class="flex-1 text-center bg-blue-600 text-white py-2.5 rounded hover:bg-blue-700 transition font-medium">
                    Voir détails
                </a>
                <a href="{{ route('films.edit', $film->id) }}"
                   class="flex-1 text-center bg-yellow-500 text-white py-2.5 rounded hover:bg-yellow-600 transition font-medium">
                    Modifier
                </a>

                <form method="POST" action="{{ route('films.destroy', $film->id ) }}" class="flex-1 h-full">
                    @method('DELETE')
                    @csrf
                    <button type="submit" onclick="return confirm('Es-tu sûr de vouloir supprimer ce film ?')"
                            class="w-full h-full text-center bg-red-600 text-white py-2.5 rounded hover:bg-red-700 transition font-medium cursor-pointer">
                        Delete
                    </button>
                </form>
            </div>

    </div>
</div>
