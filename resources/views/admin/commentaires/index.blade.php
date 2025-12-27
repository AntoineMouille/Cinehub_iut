@extends('layouts.app')

@section('title', 'Modération des commentaires')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-(--color-text)">Commentaires en attente</h1>

        <div class="bg-(--color-back) border border-(--color-text) rounded-lg shadow-md overflow-hidden">
            @if($commentaires->isEmpty())
                <div class="p-6 text-center text-(--color-text)">
                    Aucun commentaire en attente de validation.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                                Auteur
                            </th>
                            <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                                Film
                            </th>
                            <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                                Note
                            </th>
                            <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                                Contenu
                            </th>
                            <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-center text-xs font-semibold text-white uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($commentaires as $commentaire)
                            <tr>
                                <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-(--color-text)">
                                    <p class="whitespace-no-wrap font-bold">{{ $commentaire->user->nom }} {{ $commentaire->user->prenom }}</p>
                                    <p class="text-xs opacity-75">{{ $commentaire->created_at->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-(--color-text)">
                                    <p class="whitespace-no-wrap">{{ $commentaire->film->titre }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-(--color-text)">
                                    <span class="font-bold text-yellow-600">{{ $commentaire->note }}/5</span>
                                </td>
                                <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-(--color-text)">
                                    <p class="min-w-[200px]">{{ Str::limit($commentaire->content, 100) }}</p>
                                </td>
                                <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-center">
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.commentaires.valider', $commentaire) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 rounded text-xs transition">
                                                Valider
                                            </button>
                                        </form>

                                        <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment rejeter ce commentaire ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs transition">
                                                Rejeter
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

