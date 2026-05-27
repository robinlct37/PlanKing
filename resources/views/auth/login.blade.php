<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — PlanKing</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50 flex flex-col items-center justify-center font-sans">

    <div class="w-full max-w-sm px-4">

        {{-- Logo / Titre --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-900 rounded-xl mb-4">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <img src="/images/planking-logo.png" alt="PlanKing" class="h-10 w-auto mx-auto mb-1">
            <h1 class="text-2xl font-semibold text-gray-900">PlanKing</h1>
            <p class="mt-1 text-sm text-gray-500">Connectez-vous à votre espace</p>
        </div>

        {{-- Carte --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-7">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Identifiant (e-mail)
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="vous@exemple.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border text-sm text-gray-900 placeholder-gray-400 outline-none transition
                            {{ $errors->has('email') ? 'border-red-400 focus:ring-2 focus:ring-red-200' : 'border-gray-300 focus:border-gray-900 focus:ring-2 focus:ring-gray-200' }}"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Mot de passe
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 outline-none transition focus:border-gray-900 focus:ring-2 focus:ring-gray-200"
                    >
                </div>

                {{-- Se souvenir --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900 cursor-pointer">
                    <label for="remember" class="text-sm text-gray-600 cursor-pointer">Se souvenir de moi</label>
                </div>

                {{-- Bouton Se connecter --}}
                <button
                    type="submit"
                    class="w-full bg-gray-900 hover:bg-gray-700 active:bg-gray-800 text-white text-sm font-medium py-2.5 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900"
                >
                    Se connecter
                </button>
            </form>
        </div>

        {{-- Bouton Créer un compte --}}
        <div class="mt-4 text-center">
            <a
                href="{{ route('register') }}"
                class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 text-sm font-medium text-gray-700 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900"
            >
                Créer un compte
            </a>
        </div>

    </div>
</body>
</html>
