@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8" style="max-width: 800px;">
        <div class="bg-white rounded-lg shadow-lg p-8" style="background-color: white;">
            <h1 class="text-3xl font-bold mb-2 text-center" style="color: #333;">
                ✏️ Modifier le Film
            </h1>
            <p class="text-center mb-8" style="color: #666;">{{ $film->title }}</p>

            @if($errors->any())
                <div style="background-color: #fee; border-left: 4px solid #f00; padding: 15px; margin-bottom: 20px; color: #c00;">
                    <p style="font-weight: bold; margin-bottom: 10px;">❌ Erreurs :</p>
                    <ul style="list-style: disc; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('films.update', $film->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;">Titre *</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $film->title) }}"
                           required
                           style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333;">
                </div>

                @if($film->media)
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;">Affiche actuelle</label>
                        <img src="{{ $film->media }}" alt="{{ $film->title }}" style="width: 200px; border-radius: 8px;">
                    </div>
                @endif

                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;">URL de l'affiche</label>
                    <input type="url"
                           name="media"
                           value="{{ old('media', $film->media) }}"
                           placeholder="https://exemple.com/affiche.jpg"
                           style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;">Description *</label>
                    <textarea name="body"
                              rows="8"
                              required
                              style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333; resize: vertical;">{{ old('body', $film->body) }}</textarea>
                </div>

                <div style="display: flex; gap: 15px;">
                    <button type="submit"
                            style="flex: 1; background-color: #dc2626; color: white; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 18px; border: none; cursor: pointer;">
                        💾 Mettre à jour
                    </button>
                    <a href="{{ route('films.show', $film->id) }}"
                       style="flex: 1; background-color: #6b7280; color: white; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 18px; text-align: center; text-decoration: none; display: block;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
