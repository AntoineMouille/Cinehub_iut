@include('components.head')
<header class="bg-(--color-back) bg-opacity-80 text-white p-4 flex items-center justify-between">
    <div class="flex items-center gap-8 ">
        <h1 class="text-3xl"><a href="{{ url("/") }}">CinéHub</a></h1>
        <div class="mt-2 flex gap-6">
            <p class="text-md"><a href="{{ url("/presentation") }}">Presentation</a></p>
            <p class="text-md"><a href="{{ url("/contact") }}">Contact</a></p>
        </div>
    </div>
    <button
        class="mx-md bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded">
        <a href="{{ url("/profil") }}">profil</a></button>


</header>
