<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
    <main class="w-full max-w-sm rounded-xl bg-white p-8 text-center shadow-lg">
        <h1 class="mb-6 text-2xl font-bold text-slate-800">Calcul de la somme</h1>
        <p class="text-xl text-slate-600">
            {{ $x }} + {{ $y }} =
            <strong class="ml-2 rounded-lg bg-blue-100 px-3 py-2 text-2xl text-blue-700">{{ $somme }}</strong>
        </p>
    </main>
</body>
</html>
