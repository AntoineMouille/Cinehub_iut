@include('components.header')
<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto">

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-700 p-4 rounded mb-6">
            <p class="font-semibold">✅ {{ session('success') }}</p>
        </div>
    @endif

    {{-- Grille de cartes --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($films as $film)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">

                {{-- Affiche --}}
                @if($film->media)
                    <img src="{{ $film->media }}" class="w-full h-64 object-cover" alt="{{ $film->titre }}">
                @else
                    <div class="w-full h-64 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500 text-4xl">🎬</span>
                    </div>
                @endif

                <div class="p-6">
                    <h5 class="text-xl font-bold mb-2">{{ $film->titre }}</h5>
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($film->synopsis, 100) }}</p>

                    <div class="text-sm text-gray-600 mb-4">
                        <span>Sortie : {{ $film->date_sortie->format('d/m/Y') }}</span><br>
                        <span>Durée : {{ $film->duree }} min</span><br>
                        <span class="text-yellow-600 font-bold">Note : {{ $film->note }}/5</span>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="flex gap-2">
                        <a href="{{ route('films.show', $film->id) }}"
                           class="flex-1 text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Voir détails
                        </a>
                        <a href="{{ route('films.edit', $film->id) }}"
                           class="flex-1 text-center bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                            Modifier
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-xl">Aucun film trouvé.</p>
            </div>
        @endforelse
    </div>

</div>

</body>
@include('components.footer')
