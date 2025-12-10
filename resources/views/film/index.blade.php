@include('components.header')
<body class="bg-gray-100">

@include('components.search')

<div class="max-w-7xl mx-auto px-4 py-10">

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-700 p-4 rounded-lg mb-6 shadow">
            <p class="font-semibold"> {{ session('success') }}</p>
        </div>
    @endif

    {{-- Bouton d'ajout : Visible uniquement pour Gestionnaire/Admin --}}
    @can('create', App\Models\Film::class)
        <div class="mb-6 flex justify-end">
            <a href="{{ route('films.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                + Ajouter un film
            </a>
        </div>
    @endcan

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($films as $film)
            {{-- La logique de sécurité pour modifier/supprimer est gérée DANS le composant ci-dessous --}}
            <x-film-card :film="$film" />
        @empty
            <div class="col-span-full text-center py-16">
                <p class="text-gray-500 text-2xl">Aucun film trouvé.</p>
                @if($search)
                    <p class="text-gray-400 mt-2">Aucun résultat pour "{{ $search }}"</p>
                    <a href="{{ route('layouts.index') }}" class="text-blue-600 hover:underline mt-4 inline-block">
                        Réinitialiser la recherche
                    </a>
                @endif
            </div>
        @endforelse
    </div>

</div>

</body>
@include('components.footer')
