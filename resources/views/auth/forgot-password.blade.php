@include('components.head')
@if(session('status'))
    <div class="text-green-600">{{ session('status') }}</div>
@endif

@if($errors->has('email'))
    <div class="text-red-600">{{ $errors->first('email') }}</div>
@endif
<body class="bg-(--color-primary)">
<div class="flex-grow flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/90 backdrop-blur rounded-xl shadow-lg border border-gray-200 p-6">

        <div class="p-4 sm:p-7">
            <div class="text-center">
                <h1 class="block text-2xl font-bold text-(--color-back) ">Mot de pass oublié</h1>
                <p class="mt-2 text-sm text-(--color-back) dark:text-neutral-400">
                    Reinitialise ton mot de passe
                </p>
            </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="grid gap-y-4">
                    <div>
                        <label class="mb-3 " for="email">Adresse mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="hover:bg-(--color-text) w-full p-2 border border-gray-300 rounded" />
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                        <div class="flex justify-center gap-8">
                        <button class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded w-auto ">
                            <a href="{{ url("/") }}">
                                Annuler
                            </a>
                        </button>
                            <button type="submit" class="bg-(--color-secondary) hover:bg-(--color-secondary-hover) text-white font-bold py-2 px-4 rounded w-auto">
                                Envoyer
                            </button>
                        </div>
                    </div>
                </form>

        </div>

        </div>
    </div>
