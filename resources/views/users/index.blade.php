@include('components.header')

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<div class="w-full px-6 py-10">

    {{-- En-tête avec le bouton style "Film" --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
            Gestion des utilisateurs
        </h1>
        <a href="{{ route('users.create') }}"
           class="mt-4 md:mt-0 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-md shadow-md transition duration-150 transform hover:scale-105">
            + Nouvel utilisateur
        </a>
    </div>

    {{-- Messages de notification --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-800 p-4 rounded shadow-sm mb-6 animate-fade-in-down">
            <p class="font-bold">Succès</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- Tableau design --}}
    <div class="bg-white rounded-lg shadow-xl overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <th class="px-6 py-4 w-1/4">Nom</th>
                    <th class="px-6 py-4 w-1/4">Email</th>
                    <th class="px-6 py-4 w-1/6">Rôle</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-no-wrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap text-sm text-gray-700">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap">
                            @if($user->role === 'admin')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Admin
                                    </span>
                            @elseif($user->role === 'gestionnaire')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Gestionnaire
                                    </span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Utilisateur
                                    </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap text-right text-sm font-medium">
                            <div class="flex justify-end items-center gap-3">
                                <a href="{{ route('users.edit', $user->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white py-1.5 px-3 rounded shadow transition">Modifier</a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-1.5 px-3 rounded shadow transition cursor-pointer">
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
    </div>
</div>

</body>
@include('components.footer')
