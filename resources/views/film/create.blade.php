@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8" style="max-width: 800px;">
        <div class="bg-white rounded-lg shadow-lg p-8" style="background-color: white;">
            <h1 class="text-3xl font-bold mb-8 text-center" style="color: #333;">
                🎬 Ajouter un Nouveau Film
            </h1>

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

            <form action="{{ route('films.store') }}" method="POST">
                @csrf

                <!-- Titre -->
                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;" for="title">
                        Titre du film *
                    </label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           placeholder="Ex: Inception, Interstellar..."
                           required
                           style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333;">
                </div>

                <!-- URL de l'affiche -->
                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;" for="media">
                        URL de l'affiche
                    </label>
                    <input type="url"
                           name="media"
                           id="media"
                           value="{{ old('media') }}"
                           placeholder="https://exemple.com/affiche.jpg"
                           style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333;">
                    <p style="color: #666; font-size: 14px; margin-top: 5px;">💡 Utilisez une URL d'image valide</p>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #333; font-weight: bold; margin-bottom: 8px;" for="body">
                        Description / Synopsis *
                    </label>
                    <textarea name="body"
                              id="body"
                              rows="8"
                              required
                              placeholder="Décrivez le film..."
                              style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; background-color: white; color: #333; resize: vertical;">{{ old('body') }}</textarea>
                </div>

                <!-- Boutons -->
                <div style="display: flex; gap: 15px;">
                    <button type="submit"
                            style="flex: 1; background-color: #dc2626; color: white; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 18px; border: none; cursor: pointer;">
                        📤 Ajouter le Film
                    </button>
                    <a href="{{ route('films.index') }}"
                       style="flex: 1; background-color: #6b7280; color: white; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 18px; text-align: center; text-decoration: none; display: block;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
