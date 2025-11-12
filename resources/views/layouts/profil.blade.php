

<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-primary)">
<div class="min-h-screen flex flex-col">
    @include('components.header')
    <main class="flex-grow p-4">
       <form method="POST" >{{-- action="{{ route('profile.update') }}"--}}
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-(--color-back)">Nom</label>
                <input type="text" id="name" name="name"  class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-(--color-back)">Email</label>
                <input type="email" id="email" name="email" class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-(--color-back)">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" id="password" name="password" class="hover:bg-(--color-text)  w-full p-2 border border-gray-300 rounded">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-(--color-back)">Confirmer le nouveau mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded">
            </div>

            <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
                Mettre à jour le profil
            </button>

        </form>
    </main>
    @include('components.footer')
</div>
</body>
</html>
