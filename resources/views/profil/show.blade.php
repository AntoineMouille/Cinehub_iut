@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg mt-10">
    @php($profile = $user ?? Auth::user())

    <h1 class="text-2xl font-semibold mb-6 text-(--color-text) text-center">Profil</h1>

    @if($profile)
        <div class="space-y-4 text-(--color-text)">
            <div class="flex justify-between border-b border-gray-300 pb-2">
                <span class="font-medium">Nom :</span>
                <span>{{ $profile->nom }}</span>
            </div>

            <div class="flex justify-between border-b border-gray-300 pb-2">
                <span class="font-medium">Prénom :</span>
                <span>{{ $profile->prenom}}</span>
            </div>

            <div class="flex justify-between border-b border-gray-300 pb-2">
                <span class="font-medium">Email :</span>
                <span>{{ $profile->email }}</span>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('profil.edit') }}" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded transition inline-block">
                Modifier le profil
            </a>
        </div>
    @else
        <p class="text-(--color-text)">Utilisateur non trouvé.</p>
    @endif
</div>
@endsection
