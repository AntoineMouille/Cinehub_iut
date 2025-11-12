@include('header')
<div class="bg-gray-100 py-4 shadow-md mb-8">
    <div class="max-w-4xl mx-auto px-4">
        <form action="{{ route('film.index') }}" method="GET" class="flex items-center">
            <label for="search" class="sr-only">Recherche</label>
            <input
                type="text"
                name="search"
                id="search"
                placeholder="Recherche du titre de film"
                value="{{ $search ?? '' }}"
                class="w-full rounded-l-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
            >
            <button
                type="submit"
                class="px-4 py-2 bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-semibold rounded-r-md  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Rechercher
            </button>
        </form>
    </div>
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

@include('footer')
