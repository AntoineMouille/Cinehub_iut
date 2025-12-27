<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-primary)">
<div class="min-h-screen flex flex-col">
    @include('components.header')
    <main class="flex-grow p-4 max-w-2xl mx-auto">
        @php($profile = $user ?? Auth::user())

        <form method="POST" action="{{ route('profil.update', $profile->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nom" class="block text-(--color-back)">Nom</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom', $profile->nom) }}" class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="prenom" class="block text-(--color-back)">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $profile->prenom) }}" class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-(--color-back)">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-red-600">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-end">
                <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
                    Enregistrer
                </button>
            </div>
        </form>
    </main>
    @include('components.footer')
</div>
</body>
</html>
