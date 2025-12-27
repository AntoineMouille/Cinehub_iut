@include('components.head')
<header class="bg-[#100f0b] bg-opacity-80 text-[#f1f1f1] p-4 flex items-center justify-between">

    <div class="flex items-center gap-8">
        <h1 class="text-3xl"><a href="{{ url("/") }}">CinéHub</a></h1>
        <div class="mt-2 flex gap-6 text-md items-center">
            <p><a href="{{ url("/") }}" class="hover:text-gray-300 transition">Accueil</a></p>
            <p><a href="{{ url("/presentation") }}" class="hover:text-gray-300 transition">Presentation</a></p>
            <p><a href="{{ url("/contact") }}" class="hover:text-gray-300 transition">Contact</a></p>

            {{-- Lien Admin intégré ici, mis à jour vers la route préfixée --}}
            @auth
                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'gestionnaire')
                    <div class="flex gap-4">
                        @if(Auth::user()->role === 'admin')
                        <p>
                            {{-- Modification ici : route('admin.users.index') --}}
                            <a href="{{ route('admin.users.index') }}" class="text-red-400 hover:text-red-300 font-bold flex items-center gap-1 transition">
                                <i class="fas fa-users-cog"></i> Utilisateurs
                            </a>
                        </p>
                        @endif
                        <p>
                            <a href="{{ route('admin.commentaires.index') }}" class="text-orange-400 hover:text-orange-300 font-bold flex items-center gap-1 transition">
                                <i class="fas fa-comments"></i> Modération
                            </a>
                        </p>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button id="theme-toggle" class="p-2 rounded-full hover:bg-gray-700 transition focus:outline-none" aria-label="Changer le thème">
            <i class="fas fa-sun text-yellow-400 hidden" id="theme-toggle-light-icon"></i>
            <i class="fas fa-moon text-gray-300 hidden" id="theme-toggle-dark-icon"></i>
        </button>
    </div>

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
                <span>ↆ {{ Auth::user()->nom }}</span>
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
