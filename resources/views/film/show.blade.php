<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $film->titre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">

    @if($film->medias->isNotEmpty())
        @php $Media = $film->medias->first(); @endphp

        <img src="{{ $Media->url }}"
             alt="{{ $Media->description ?? 'Affiche du film' }}"
             class="w-full h-64 object-cover">
    @else
        <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500">
            Pas d'image disponible
        </div>
    @endif

    <div class="p-6">
        <h1 class="text-3xl font-bold mb-2">{{ $film->titre }}</h1>

        <div class="text-sm text-gray-600 mb-4">
            <span>Sortie : {{ $film->date_sortie->format('d/m/Y') }}</span> |
            <span>Durée : {{ $film->duree }} min</span> |
            <span class="text-yellow-600 font-bold">Note : {{ $film->note }}/5</span>
        </div>

        <h2 class="text-xl font-semibold mb-2">Synopsis</h2>
        <p class="text-gray-700 mb-6">
            {{ $film->synopsis }}
        </p>

        <a href="{{ route('layouts.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"> {{-- Lien vers la liste des films --}}
            Retour à la liste
        </a>
    </div>
</div>

</body>
</html>
