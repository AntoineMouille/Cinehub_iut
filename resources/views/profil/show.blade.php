@extends('layouts.app')

@section('content')
@php
    $profile = $user ?? Auth::user();
    $statusStyles = [
        'validé' => 'background-color: #16a34a; color: white;', // green-600
        'en_attente' => 'background-color: #eab308; color: black;', // yellow-500
        'supprimé' => 'background-color: #dc2626; color: white;', // red-600
    ];
    $statusLabel = [
        'validé' => 'Validé',
        'en_attente' => 'En attente',
        'supprimé' => 'Rejeté/Supprimé',
    ];
@endphp

<div class="max-w-2xl mx-auto p-6 bg-(--color-back) border border-(--color-text) rounded-xl shadow-lg mt-10">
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

        <hr class="my-8 border-gray-300">

        <h2 class="text-xl font-semibold mb-4 text-(--color-text)">Mes commentaires</h2>

        @if($profile->commentaires->isEmpty())
            <p class="text-(--color-text) opacity-75">Vous n'avez posté aucun commentaire.</p>
        @else
            <div class="space-y-4">
                @foreach($profile->commentaires as $commentaire)
                    @php
                        $badgeStyle = $statusStyles[$commentaire->statut] ?? 'background-color: #f3f4f6; color: #1f2937;';
                        $badgeLabel = $statusLabel[$commentaire->statut] ?? ucfirst($commentaire->statut);
                    @endphp
                    <div class="p-4 border border-gray-300 rounded-lg shadow-sm bg-white/5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-lg text-(--color-text)">
                                    <a href="{{ route('films.show', $commentaire->film->id) }}" class="hover:underline">
                                        {{ $commentaire->film->titre }}
                                    </a>
                                </h3>
                                <div class="text-sm text-(--color-text) opacity-60 mb-2">
                                    Posté le {{ $commentaire->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full" style="{{ $badgeStyle }}">
                                    {{ $badgeLabel }}
                                </span>
                                <span class="font-bold text-yellow-500">★ {{ $commentaire->note }}/5</span>
                            </div>
                        </div>

                        <p class="text-(--color-text) mt-2">{{ $commentaire->content }}</p>

                        @if(in_array($commentaire->statut, ['en_attente', 'supprimé']))
                            <div class="mt-4 flex space-x-3 border-t border-gray-200 pt-3">
                                <button onclick="document.getElementById('edit-comment-{{ $commentaire->id }}').classList.toggle('hidden')"
                                        class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    Modifier
                                </button>

                                <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer définitivement ce commentaire ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                        Supprimer définitivement
                                    </button>
                                </form>
                            </div>

                            <div id="edit-comment-{{ $commentaire->id }}" class="hidden mt-4 p-4 bg-gray-50 rounded border border-gray-200 text-gray-800">
                                <form action="{{ route('commentaires.update', $commentaire) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700">Note</label>
                                        <input type="number" name="note" value="{{ $commentaire->note }}" min="0" max="5" step="0.5" class="w-full p-2 border border-gray-300 rounded" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700">Commentaire</label>
                                        <textarea name="content" rows="3" class="w-full p-2 border border-gray-300 rounded" required>{{ $commentaire->content }}</textarea>
                                    </div>

                                    <div class="flex justify-end space-x-2">
                                        <button type="button" onclick="document.getElementById('edit-comment-{{ $commentaire->id }}').classList.add('hidden')" class="px-3 py-1 text-gray-600 border border-gray-300 rounded hover:bg-gray-100">Annuler</button>
                                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    @else
        <p class="text-(--color-text)">Utilisateur non trouvé.</p>
    @endif
</div>
@endsection
