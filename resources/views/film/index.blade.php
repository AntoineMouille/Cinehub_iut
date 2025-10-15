<h1 class="text-4xl font-bold text-center mb-8">Liste de Films</h1>

<div class="mb-8 max-w-lg mx-auto">
    <form action="{{ route('film.index') }}" method="GET" class="flex items-center">
        <label for="search" class="sr-only">Recherche</label>
        <input
            type="text"
            name="search"
            id="search"
            placeholder="Recherche du titre de film"
            value="{{ $search ?? '' }}"
            class="w-full rounded-l-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        <button
            type="submit"
            class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-r-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Recherche
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse ($films as $film)
        <x-film-card :film="$film" />
    @empty
        <p class="col-span-full text-center text-gray-500 text-xl">
            Aucun film trouvé
        </p>
    @endforelse
</div>

