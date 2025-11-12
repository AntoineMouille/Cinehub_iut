@if(session('status'))
    <div class="text-green-600">{{ session('status') }}</div>
@endif

@if($errors->has('email'))
    <div class="text-red-600">{{ $errors->first('email') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="grid gap-y-4">
        <div>
            <label class="mb-3 dark:text-white" for="email">Adresse mail</label>
            <input id="email" class="block w-full" type="email" name="email" value="{{ old('email') }}" required />
        </div>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">
            Envoyer le lien de réinitialisation
        </button>
    </div>
</form>
