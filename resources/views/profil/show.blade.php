<!doctype html>
<html lang="fr">
@include('components.head')
<body>
@include('components.header')

<main class="max-w-2xl mx-auto p-6">
    @php($profile = $user ?? Auth::user())

    <h1 class="text-2xl font-semibold mb-4">Profil</h1>

    @if($profile)
        <button
            class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
            <a href="{{ url('/edit-profile') }}">Modifier le profil</a>
        </button>
        <div class="space-y-3">
            <div>
                <span class="font-medium">Nom : </span>
                <span>{{ $profile->nom }}</span>
            </div>

            <div>
                <span class="font-medium">Prénom : </span>
                <span>{{ $profile->prenom}}</span>
            </div>

            <div>
                <span class="font-medium">Email : </span>
                <span>{{ $profile->email }}</span>
            </div>
        </div>
    @else
        <p>Utilisateur non trouvé.</p>
    @endif
</main>
@include('components.footer')
</body>
</html>
