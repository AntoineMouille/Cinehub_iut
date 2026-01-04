@include('components.head')

<div class="max-w-xl mx-auto mt-10 mb-20 shadow-xl rounded-lg border border-gray-200 overflow-hidden bg-white">

    <div class="bg-(--color-back) p-6">
        <h1 class="text-3xl font-extrabold text-white text-center">Création de film</h1>
    </div>
    <form method="POST" class="p-8 flex flex-col space-y-5" action="{{ route('films.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">Titre du film</label>
            <input type="text" name="titre" id="titre" required class="w-full p-2 border border-gray-300 rounded"/>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="date_sortie" class="block text-sm font-medium text-gray-700 mb-1">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie" required class="w-full p-2 border border-gray-300 rounded"/>
            </div>
            <div>
                <label for="duree" class="block text-sm font-medium text-gray-700 mb-1">Durée (min)</label>
                <input type="number" name="duree" id="duree" required class="w-full p-2 border border-gray-300 rounded"/>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Genres</label>
            <div class="grid grid-cols-2 gap-2 p-3 border border-gray-300 rounded bg-gray-50 max-h-32 overflow-y-auto">
                @foreach($genres as $genre)
                    <label class="inline-flex items-center space-x-2 cursor-pointer hover:bg-gray-100 p-1 rounded">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="rounded text-blue-600 border-gray-300">
                        <span class="text-sm text-gray-700">{{ $genre->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="border-t pt-4">
            <label class="block text-lg font-semibold text-gray-800 mb-3">Casting (5 choix max)</label>
            <div class="space-y-3">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex flex-col sm:flex-row gap-2 p-2 bg-gray-50 rounded border border-gray-200">
                        <div class="flex-1">
                            <select name="acteurs[{{$i}}][id]" class="w-full p-2 text-sm border rounded">
                                <option value="">Choisir un acteur...</option>
                                @foreach($acteurs as $acteur)
                                    <option value="{{ $acteur->id }}">{{ $acteur->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="acteurs[{{$i}}][role]" placeholder="Rôle" class="w-full p-2 text-sm border rounded">
                        </div>
                        <div class="w-24">
                            <input type="number" name="acteurs[{{$i}}][note]" placeholder="Note" min="0" max="5" step="0.1" class="w-full p-2 text-sm border rounded">
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div>
            <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Note Film (/5)</label>
            <input type="number" name="note" id="note" required min="0" max="5" step="0.1" class="w-full p-2 border border-gray-300 rounded"/>
        </div>

        <div>
            <label for="synopsis" class="block text-sm font-medium text-gray-700 mb-1">Synopsis</label>
            <textarea name="synopsis" id="synopsis" rows="4" class="w-full p-2 border border-gray-300 rounded"></textarea>
        </div>

        <hr class="border-gray-200 my-2">

        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
            <h3 class="text-md font-bold text-blue-800 mb-3">Ajouter un média (Affiche, Vidéo...)</h3>

            <div class="mb-3">
                <label for="file" class="block text-sm font-semibold text-gray-700 mb-2">Choisir un fichier local</label>
                <input type="file" name="file" id="file"
                       accept=".jpg,.jpeg,.png,.gif,.mp4,.mp3,.mov,.avi,.pdf"
                       class="block w-full text-sm text-gray-500
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-md file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-600 file:text-white
                              hover:file:bg-blue-700 cursor-pointer
                              bg-white rounded border border-gray-300 shadow-sm" />
            </div>

            <div>
                <label for="media" class="block text-sm font-medium text-gray-700 mb-1">OU URL externe (YouTube, Image web...)</label>
                <input type="url" name="media_url" id="media" class="w-full p-2 border border-gray-300 rounded bg-white" placeholder="https://..."/>
            </div>
        </div>

        <div class="flex justify-between space-x-4 pt-4">
            <a href="{{ url('/') }}" class="flex-1 text-center py-2 border border-gray-300 rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-100 transition duration-150">Annuler</a>
            <button type="submit" class="flex-1 py-2 bg-blue-600 text-white rounded-md shadow-sm hover:bg-blue-700 transition duration-150">Valider</button>
        </div>
    </form>
</div>
