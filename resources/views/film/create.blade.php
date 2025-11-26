@include('components.head')

<div class="max-w-xl mx-auto mt-10 shadow-xl rounded-lg border border-gray-200 overflow-hidden">

    <div class="bg-(--color-back) p-6">
        <h1 class="text-3xl font-extrabold text-white text-center">Création de film</h1>
    </div>

    <form method="POST" class="p-8 bg-white flex flex-col space-y-5" action="{{ route("films.store") }}">
        @csrf


        <div>
            <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">Titre du film</label>
            <input type="text" name="titre" id="titre" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        <div>
            <label for="date_sortie" class="block text-sm font-medium text-gray-700 mb-1">Date de sortie</label>
            <input type="date" name="date_sortie" id="date_sortie" required
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        <div>
            <label for="duree" class="block text-sm font-medium text-gray-700 mb-1">Durée (en min)</label>
            <input type="number" name="duree" id="duree" required
                   placeholder="Ex: 120"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        <div>
            <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Note (/5)</label>
            <input type="number" name="note" id="note" required
                   min="0" max="20" step="0.1"
                   placeholder="Ex: 3.5"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="synopsis" id="synopsis" rows="5"
                      class="w-full h-32 p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"
            ></textarea>
        </div>

        <div>
            <label for="media" class="block text-sm font-medium text-gray-700 mb-1">lien de l'image</label>
            <input type="url" name="media" id="note" required
                   min="0" max="500" step="0.1"
                   placeholder="Ex: https://lien.image.fr"
                   class="w-full p-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 hover:bg-gray-50"/>
        </div>

        <div class="flex justify-between space-x-4 mt-2 pt-4">

            <a href="{{ url('/') }}"
               class="flex-1 text-center py-2 border border-gray-300 rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-100 transition duration-150">
                Annuler
            </a>

            <button type="submit"
                    class="flex-1 py-2 px-4 border border-transparent rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-150">

                Valider
            </button>
        </div>

    </form>
</div>
