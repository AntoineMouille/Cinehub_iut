@extends('layouts.app')

@section('title', $film->title)

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Messages -->
        @if(session('success'))
            <div class="bg-green-500 text-white px-6 py-4 rounded-lg mb-6 flex items-center max-w-4xl mx-auto">
                <span class="text-2xl mr-3">✅</span>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="max-w-6xl mx-auto">
            <a href="{{ route('films.index') }}" class="text-red-400 hover:text-red-300 mb-6 inline-block text-lg">
                ← Retour au catalogue
            </a>

            <div class="bg-gray-800 rounded-lg shadow-2xl overflow-hidden">
                <div class="md:flex">
                    <!-- Affiche -->
                    <div class="md:w-1/3">
                        @if($film->media)
                            <img src="{{ $film->media }}"
                                 alt="{{ $film->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-96 bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center">
                                <span class="text-9xl">🎬</span>
                            </div>
                        @endif
                    </div>

                    <!-- Contenu -->
                    <div class="md:w-2/3 p-8">
                        <h1 class="text-5xl font-bold mb-6">{{ $film->title }}</h1>

                        <div class="mb-6 text-gray-400">
                            <p>📅 {{ $film->formatted_date }}</p>
                            @if($film->created_at != $film->updated_at)
                                <p class="text-sm">✏️ Modifié le {{ $film->updated_at->format('d M Y à H:i') }}</p>
                            @endif
                        </div>

                        <div class="mb-8">
                            <h2 class="text-2xl font-bold mb-4">📖 Synopsis</h2>
                            <p class="text-gray-300 leading-relaxed text-lg whitespace-pre-line">{{ $film->body }}</p>
                        </div>

                        <!-- Actions -->
                        <div class="border-t border-gray-700 pt-6 flex gap-4">
                            <a href="{{ route('films.edit', $film->id) }}"
                               class="bg-yellow-500 text-white px-8 py-3 rounded-lg hover:bg-yellow-600 transition font-bold">
                                ✏️ Modifier
                            </a>

                            <form action="{{ route('films.destroy', $film->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce film ?\n\nCette action est irréversible !');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-bold">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
