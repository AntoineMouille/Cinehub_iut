<!doctype html>
<html>
@include('components.head')
<body class="bg-(--color-back) text-(--color-text) transition-colors duration-300 flex flex-col min-h-screen">
@include('components.header')

<main class="flex-grow flex flex-col justify-center items-center p-4">
    <div class="flex flex-col text-2xl border border-(--color-text) rounded-lg justify-center items-center max-w-md p-8 bg-(--color-back) shadow-lg">
        <h1 class="text-3xl font-bold mb-6">Contactez-nous</h1>
        <p class="mb-2">Email: cinéhub.mail@gmail.com</p>
        <p>Téléphone: 07 01 02 03 04</p>
    </div>
</main>

@include('components.footer')
</body>
</html>

