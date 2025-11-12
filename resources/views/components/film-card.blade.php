@props(['film'])

<div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col">
    <!-- Image du film -->
    @if(isset($film->media) && $film->media)
        <img src="{{ $film->media }}"
             alt="{{ $film->titre ?? $film->title }}"
             class="w-full h-72 object-cover">
    @else
        <div class="w-full h-72 bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
            <span class="text-8xl">🎬</span>
        </div>
    @endif

    <!-- Contenu -->
    <div class="p-5 flex-1 flex flex-col">
        <!-- Titre -->
        <h3 class="text-2xl font-bold mb-2 text-gray-900">
            {{ $film->titre ?? $film->title }}
        </h3>

        <!-- Informations -->
        <div class="text-sm text-gray-600 mb-3 space-y-1">
            @if(isset($film->date_sortie))
                <p>📅 Sortie le : {{ $film->date_sortie->format('d/m/Y') }}</p>
            @elseif(isset($film->created_at))
                <p>📅 Ajouté le : {{ $film->created_at->format('d/m/Y') }}</p>
            @endif

            @if(isset($film->duree))
                <p>⏱️ Durée : {{ $film->duree }} minutes</p>
            @endif
        </div>

        <!-- Note -->
        @if(isset($film->note))
            <div class="mb-3">
                <span class="inline-block bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-bold shadow">
                    ⭐ Note : {{ $film->note }} / 5
                </span>
            </div>
        @endif

        <!-- Synopsis / Description -->
        <p class="text-gray-700 text-sm mb-4 flex-1 line-clamp-3">
            {{ Str::limit($film->synopsis ?? $film->body ?? 'Aucune description', 150) }}
        </p>

        <!-- Séparateur -->
        <div class="border-t border-gray-200 my-4"></div>

        <!-- Actions -->
        <div class="grid grid-cols-3 gap-2">
            <a href="{{ route('films.show', $film->id) }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2.5 rounded-lg font-semibold text-sm transition shadow-md hover:shadow-lg">
                👁️ Voir
            </a>

            <a href="{{ route('films.edit', $film->id) }}"
               class="bg-amber-500 hover:bg-amber-600 text-white text-center py-2.5 rounded-lg font-semibold text-sm transition shadow-md hover:shadow-lg">
                ✏️ Éditer
            </a>

            <form action="{{ route('films.destroy', $film->id) }}"
                  method="POST"
                  onsubmit="return confirm('⚠️ Supprimer ce film ?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-semibold text-sm transition shadow-md hover:shadow-lg">
                    🗑️
                </button>
            </form>
        </div>
    </div>
</div>
