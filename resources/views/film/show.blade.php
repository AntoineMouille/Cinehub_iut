<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $film->titre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">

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
        <h1 class="text-3xl font-bold mb-2">{{ $film->titre }}</h1>

        <div class="text-sm text-gray-600 mb-4 flex flex-wrap gap-2 items-center">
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

        <h2 class="text-xl font-semibold mb-2">Synopsis</h2>
        <p class="text-gray-700 mb-8 border-b pb-6">
            {{ $film->synopsis }}
        </p>

        <h2 class="text-xl font-semibold mb-4">Casting</h2>

        @if($film->acteurs->isNotEmpty())
            <div class="grid grid-cols-1 gap-3 mb-8">
                @foreach($film->acteurs as $acteur)
                    <x-actor-card :acteur="$acteur" :pivot="$acteur->pivot" />
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic mb-8">Aucun acteur renseigné pour ce film.</p>
        @endif

        <a href="{{ route('layouts.index') }}" class="inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
            Retour à la liste
        </a>
    </div>
</div>

</body>
</html>
