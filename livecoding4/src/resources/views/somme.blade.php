<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somme de deux nombres</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white shadow-lg rounded-xl p-8 max-w-md w-full text-center">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">
            Calcul de la somme
        </h1>

        <div class="grid grid-cols-3 gap-4 items-center mb-6">
            <div class="bg-indigo-100 text-indigo-700 rounded-lg p-4">
                <p class="text-sm text-slate-500">x</p>
                <p class="text-2xl font-bold">{{ $x }}</p>
            </div>

            <div class="text-3xl font-bold text-slate-400">+</div>

            <div class="bg-indigo-100 text-indigo-700 rounded-lg p-4">
                <p class="text-sm text-slate-500">y</p>
                <p class="text-2xl font-bold">{{ $y }}</p>
            </div>
        </div>

        <div class="bg-emerald-100 text-emerald-700 rounded-lg p-4">
            <p class="text-sm text-slate-500">Résultat</p>
            <p class="text-3xl font-bold" id="resultat">{{ $somme }}</p>
        </div>
    </div>

</body>
</html>