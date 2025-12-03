@include('components.head')
<header class="bg-(--color-back) bg-opacity-80 text-white p-4 flex items-center justify-between">

    <div class="flex items-center gap-8">
        <h1 class="text-3xl"><a href="{{ url("/") }}">CinéHub</a></h1>
        <div class="mt-2 flex gap-6 text-md">
            <p ><a href="{{ url("/") }}">Accueil</a></p>
            <p ><a href="{{ url("/presentation") }}">Presentation</a></p>
            <p><a href="{{ url("/contact") }}">Contact</a></p>
            <button
                class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
                <a href="{{ url('/create') }}">nouveau film</a>
            </button>
        </div>
    </div>

    <div class="flex items-center gap-4">



    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @guest()
        <nav class="flex items-right gap-4">
            <a href="{{route('register')}}" class="px-3 py-2 rounded-md bg-(--color-secondary) hover:bg-(--color-secondary-hover)"><i class="fas fa-id-card"></i>
                Incription</a>
            <a href="{{route('login')}}" class="px-3 py-2 rounded-md bg-(--color-secondary) hover:bg-(--color-secondary-hover)"><i class="fas fa-right-to-bracket"></i>
                Connexion</a>
        </nav>
    @endguest
    @auth()
        <div class="relative">
            <a href="#user-menu" class="flex items-center gap-2 focus:outline-none">
                <span>{{ Auth::user()->prenom }}</span>
                <i class="fa-solid fa-caret-down"></i>
            </a>
            <div id="user-menu" class="absolute right-0 mt-2 w-48 bg-(--color-back) border border-gray-200 rounded-md shadow-lg z-30">
                <a href="{{ url("/profil") }}" class="block px-4 py-2 hover:bg-gray-100 text-back">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-back"><i
                            class="fas fa-right-from-bracket"></i> Déconnexion
                    </button>
                </form>
            </div>
            <a href="#" class="menu-overlay" aria-hidden="true"></a>
        </div>
    @endauth
</header>
