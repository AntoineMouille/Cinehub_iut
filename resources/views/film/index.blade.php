@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($films as $film)
            <x-film-card :film="$film"/>
        @empty
            <p class="col-span-full text-center text-gray-500 text-xl">
                Aucun film trouvé
            </p>
        @endforelse
    </div>
@endsection

