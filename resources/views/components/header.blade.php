@include('components.head')
<header class="bg-(--color-back) bg-opacity-80 text-white p-4 flex items-center justify-between">

    <div class="flex items-center gap-8">
        <h1 class="text-3xl"><a href="{{ url("/") }}">CinéHub</a></h1>
        <div class="mt-2 flex gap-6 text-md">
            <p ><a href="{{ url("/") }}">accueil</a></p>
            <p ><a href="{{ url("/presentation") }}">presentation</a></p>
            <p><a href="{{ url("/contact") }}">contact</a></p>
        </div>
    </div>

    <div class="flex items-center gap-4">

        <button
            class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
            <a href="{{ url('/create') }}">nouveau film</a>
        </button>

        <button
            class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
            <a href="{{ url("/profil") }}">profil</a>
        </button>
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
</header>
