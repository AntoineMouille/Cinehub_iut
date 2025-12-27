@props(['commentaire'])

<div class="bg-(--color-back) border border-(--color-text) p-4 rounded-lg mb-4 shadow-sm">
    <div class="flex justify-between items-start mb-2">
        <div class="flex items-center gap-2">
            <div class="font-bold text-(--color-text)">{{ $commentaire->user->nom ?? 'Utilisateur inconnu' }} {{ $commentaire->user->prenom ?? '' }}</div>
            <div class="text-xs text-gray-500">{{ $commentaire->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">
            ★ {{ $commentaire->note }}/5
        </div>
    </div>

    <p class="text-(--color-text) text-sm">
        {{ $commentaire->content }}
    </p>
</div>

