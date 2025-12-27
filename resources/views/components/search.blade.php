<div class="bg-(--color-back) py-4 shadow-md mb-8 transition-colors duration-300">

    <div class="flex max-w-4xl mx-auto px-4 gap-4 items-center">

        <form action="{{ route('layouts.index') }}" method="GET" class="flex-1 flex">
            <label for="search" class="sr-only">Recherche</label>

            <input
                type="text"
                name="search"
                id="search"
                placeholder="Recherche du titre de film"
                value="{{ $search ?? '' }}"
                class="w-full rounded-l-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 text-gray-900 bg-white"
            >

            <button
                type="submit"
                class="px-4 bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white rounded-r-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 flex items-center justify-center"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>

        <a href="{{ url('/create') }}" class="whitespace-nowrap bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded shadow">
            Nouveau film
        </a>

    </div>

</div>
