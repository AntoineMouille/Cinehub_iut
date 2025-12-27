<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Acteur - {{ $acteur->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">

    <div class="bg-[#100F0B] p-6 text-white flex items-center space-x-4">
        <div class="w-16 h-16 rounded-full bg-white text-[#100F0B] flex items-center justify-center text-2xl font-bold">
            {{ substr($acteur->name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-3xl font-bold">{{ $acteur->name }}</h1>
            <p class="text-gray-300">Filmographie</p>
        </div>
    </div>

    <div class="p-6">
        @if($acteur->biographie)
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-2 text-gray-800">Biographie</h2>
                <p class="text-gray-700">{{ $acteur->biographie }}</p>
            </div>
        @endif

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Films joués</h2>

        @if($acteur->films->isNotEmpty())
            <div class="space-y-4">
                @foreach($acteur->films as $film)
                    <div class="flex items-start justify-between border-b border-gray-100 pb-4 last:border-0">
                        <div>
                            <h3 class="font-bold text-lg text-[#100F0B] hover:underline">
                                <a href="{{ route('films.show', $film->id) }}">{{ $film->titre }}</a>
                            </h3>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Rôle :</span> {{ $film->pivot->role ?? 'Non défini' }}
                            </p>
                            @if($film->date_sortie)
                                <p class="text-xs text-gray-500 mt-1">Sortie : {{ $film->date_sortie->format('Y') }}</p>
                            @endif
                        </div>

                        @if($film->pivot->note)
                            <div class="text-right">
                                <span class="block text-xs text-gray-400 uppercase">Performance</span>
                                <span class="text-yellow-600 font-bold">{{ $film->pivot->note }}/5</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic">Cet acteur n'a joué dans aucun film enregistré.</p>
        @endif

        <div class="mt-8">
            <a href="{{ route('layouts.index') }}" class="text-[#100F0B] hover:underline">
                &larr; Retour à la liste des films
            </a>
        </div>
    </div>
</div>

</body>
</html>
