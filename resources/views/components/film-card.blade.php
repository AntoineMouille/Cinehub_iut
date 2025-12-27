@props(['film'])

<div class="bg-(--color-back) border border-(--color-text) rounded-lg shadow-md overflow-hidden flex flex-col h-full">

    @php
        $poster = $film->medias->first(fn($m) => str_contains($m->type, 'image'));

        $url = null;
        if ($poster) {
            $url = str_starts_with($poster->url, 'http')
                   ? $poster->url
                   : asset('storage/' . $poster->url);
        }
    @endphp

    @if($url)
        <img src="{{ $url }}" alt="{{ $film->titre }}" class="w-full h-48 object-cover">
    @else
        <div class="h-48 w-full bg-gray-200 flex items-center justify-center">
            <span class="text-gray-400 text-5xl">🎬</span>
        </div>
    @endif

    <div class="p-5 flex flex-col flex-1">

        <h3 class="text-xl font-bold text-(--color-text) mb-3">{{ $film->titre }}</h3>

        <p class="text-(--color-text) text-sm mb-4 flex-1">
            {{ $film->synopsis }}
        </p>

        <div class="text-sm text-(--color-text) mb-4 space-y-1">
            <p>Sortie : {{ $film->date_sortie->format('d/m/Y') }}</p>
            <p>Durée : {{ $film->duree }} min</p>
            <p class="font-bold">Note : {{ $film->note }}/5</p>

            <p>
                <strong>Genre : </strong>
                @if($film->genres->isNotEmpty())
                    {{ $film->genres->pluck('name')->join(', ') }}
                @else
                    <span class="italic text-gray-500">Non défini</span>
                @endif
            </p>

            <p>
                <strong>Acteurs : </strong>
                @if($film->acteurs->isNotEmpty())
                    @foreach($film->acteurs as $acteur)
                        <a href="{{ route('acteurs.show', $acteur->id) }}" class="text-blue-600 hover:underline hover:text-blue-800 transition">
                            {{ $acteur->name }}
                        </a>{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                @else
                    <span class="italic text-gray-500">Non défini</span>
                @endif
            </p>
        </div>

        <div class="flex gap-2">
            @auth
                <a href="{{ route('films.show', $film->id) }}" class="flex-1 text-center bg-blue-600 text-white py-2.5 rounded hover:bg-blue-700 transition font-medium">Voir détails</a>
            @else
                <span class="flex-1 text-center text-gray-500 py-2.5 italic text-sm border border-gray-300 rounded bg-gray-50">Connectez-vous</span>
            @endauth

            @can('update', $film)
                <a href="{{ route('films.edit', $film->id) }}" class="flex-1 text-center bg-yellow-500 text-white py-2.5 rounded hover:bg-yellow-600 transition font-medium">Modifier</a>
            @endcan

            @can('delete', $film)
                <form method="POST" action="{{ route('films.destroy', $film->id ) }}" class="flex-1 h-full">
                    @method('DELETE')
                    @csrf
                    <button type="submit" onclick="return confirm('Es-tu sûr de vouloir supprimer ce film ?')" class="w-full h-full text-center bg-red-600 text-white py-2.5 rounded hover:bg-red-700 transition font-medium cursor-pointer">Supprimer</button>
                </form>
            @endcan
        </div>
    </div>
</div>
