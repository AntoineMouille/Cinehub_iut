@props(['acteur', 'pivot' => null])

<div class="flex items-center justify-between bg-(--color-back) p-3 rounded-lg border border-(--color-text) shadow-sm hover:shadow-md transition">
    <div class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
            {{ substr($acteur->name, 0, 1) }}
        </div>

        <div>
            <a href="{{ route('acteurs.show', $acteur->id) }}" class="text-(--color-text) font-semibold hover:text-blue-600 hover:underline">
                {{ $acteur->name }}
            </a>

            @if($pivot)
                <p class="text-sm text-(--color-text)">
                    Rôle : <span class="italic text-(--color-text)">{{ $pivot->role ?? 'Non défini' }}</span>
                </p>
            @endif
        </div>
    </div>

    @if($pivot && isset($pivot->note))
        <div class="flex flex-col items-end">
            <span class="text-xs text-gray-400 uppercase tracking-wide">Performance</span>
            <span class="font-bold text-yellow-600">{{ $pivot->note }}/5</span>
        </div>
    @endif
</div>
