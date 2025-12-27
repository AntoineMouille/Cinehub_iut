@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="bg-(--color-back) border border-(--color-text) rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                            Nom
                        </th>
                        <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                            Email
                        </th>
                        <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-left text-xs font-semibold text-white uppercase tracking-wider">
                            Rôle
                        </th>
                        <th class="px-5 py-3 border-b-2 border-(--color-text) bg-(--color-secondary) text-center text-xs font-semibold text-white uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm">
                                <div class="flex items-center">
                                    <div class="ml-3">
                                        {{-- CORRECTION ICI : Affichage du Nom et Prénom --}}
                                        <p class="text-(--color-text) whitespace-no-wrap font-bold">
                                            {{ $user->nom }} {{ $user->prenom }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm">
                                <p class="text-(--color-text) whitespace-no-wrap">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-(--color-text)">
                                <span aria-hidden class="absolute inset-0 {{ $user->role === 'admin' ? 'bg-red-200' : ($user->role === 'gestionnaire' ? 'bg-orange-200' : 'bg-green-200') }} opacity-50 rounded-full"></span>
                                <span class="relative">{{ ucfirst($user->role) }}</span>
                            </span>
                            </td>
                            <td class="px-5 py-5 border-b border-(--color-text) bg-(--color-back) text-sm text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-1 px-3 rounded text-xs transition">
                                        Modifier
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs transition">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination si nécessaire --}}
            @if(method_exists($users, 'links'))
                <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
