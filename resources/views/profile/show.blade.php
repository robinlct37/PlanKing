<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil — PlanKing</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:opacity-80 transition">
                <img src="/images/planking-logo.png" alt="PlanKing" class="h-7 w-auto">
                <span class="text-base font-semibold text-gray-900">PlanKing</span>
            </a>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ $user->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-medium text-gray-700 border border-gray-300 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                    Se déconnecter
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-10">

        <h2 class="text-xl font-semibold text-gray-900 mb-8">Mon profil</h2>

        {{-- Informations personnelles --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Informations personnelles</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Prénom</label>
                    <input type="text" value="{{ $user->first_name }}" disabled
                        class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-400 bg-gray-50 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nom</label>
                    <input type="text" value="{{ $user->last_name }}" disabled
                        class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-400 bg-gray-50 cursor-not-allowed">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Adresse e-mail</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-400 bg-gray-50 cursor-not-allowed">
                </div>
            </div>
            <p class="mt-4 text-xs text-gray-400 italic">
                Si vous constatez une erreur et souhaitez la faire corriger, merci de prendre contact avec votre référent informatique.
            </p>
        </div>

        {{-- Planning hebdomadaire --}}
        <form method="POST" action="{{ route('profile.schedule') }}">
            @csrf

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Planning hebdomadaire</h3>
                    <button type="submit"
                        class="text-xs font-medium bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
                        Enregistrer
                    </button>
                </div>

                @php
                    $dayNames = [1=>'Lundi', 2=>'Mardi', 3=>'Mercredi', 4=>'Jeudi', 5=>'Vendredi', 6=>'Samedi', 7=>'Dimanche'];
                    $workTypes = ['presentiel' => 'Présentiel', 'teletravail' => 'Télétravail', 'deplacement' => 'Déplacement'];
                @endphp

                <div class="divide-y divide-gray-100">
                    @foreach($dayNames as $num => $name)
                        @php $s = $schedules->get($num); @endphp
                        <div class="px-6 py-4 flex items-start gap-4" id="day-row-{{ $num }}">

                            {{-- Nom du jour --}}
                            <div class="w-24 text-sm font-medium text-gray-700 pt-0.5 shrink-0">{{ $name }}</div>

                            {{-- Horaires avec coches devant matin/après-midi --}}
                            <div class="flex-1 flex flex-col gap-2">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <input type="checkbox" name="days[{{ $num }}][morning_active]" value="1"
                                        id="morning-active-{{ $num }}"
                                        onchange="toggleHalf('morning-{{ $num }}', this.checked)"
                                        {{ ($s?->morning_active ?? ($num <= 5)) ? 'checked' : '' }}
                                        class="w-4 h-4 rounded border-gray-300 text-gray-900 cursor-pointer focus:ring-gray-900 shrink-0">
                                    <label for="morning-active-{{ $num }}" class="text-xs text-gray-500 w-16 shrink-0 cursor-pointer">Matin</label>
                                    <span id="morning-{{ $num }}" class="flex items-center gap-2">
                                        <input type="time" name="days[{{ $num }}][morning_start]"
                                            value="{{ $s?->morning_start ?? '09:00' }}"
                                            class="px-2 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                        <span class="text-xs text-gray-300">→</span>
                                        <input type="time" name="days[{{ $num }}][morning_end]"
                                            value="{{ $s?->morning_end ?? '12:00' }}"
                                            class="px-2 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <input type="checkbox" name="days[{{ $num }}][afternoon_active]" value="1"
                                        id="afternoon-active-{{ $num }}"
                                        onchange="toggleHalf('afternoon-{{ $num }}', this.checked)"
                                        {{ ($s?->afternoon_active ?? ($num <= 5)) ? 'checked' : '' }}
                                        class="w-4 h-4 rounded border-gray-300 text-gray-900 cursor-pointer focus:ring-gray-900 shrink-0">
                                    <label for="afternoon-active-{{ $num }}" class="text-xs text-gray-500 w-16 shrink-0 cursor-pointer">Après-midi</label>
                                    <span id="afternoon-{{ $num }}" class="flex items-center gap-2">
                                        <input type="time" name="days[{{ $num }}][afternoon_start]"
                                            value="{{ $s?->afternoon_start ?? '13:00' }}"
                                            class="px-2 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                        <span class="text-xs text-gray-300">→</span>
                                        <input type="time" name="days[{{ $num }}][afternoon_end]"
                                            value="{{ $s?->afternoon_end ?? '18:00' }}"
                                            class="px-2 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                    </span>
                                </div>
                            </div>

                            {{-- Type --}}
                            <div class="shrink-0">
                                <select name="days[{{ $num }}][work_type]"
                                    class="px-3 py-2 rounded-lg border border-gray-200 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                    @foreach($workTypes as $val => $label)
                                        <option value="{{ $val }}" {{ ($s?->work_type ?? 'presentiel') === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Bouton Enregistrer bas --}}
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
                    <button type="submit"
                        class="text-xs font-medium bg-gray-900 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
                        Enregistrer
                    </button>
                </div>
            </div>

        </form>

        {{-- Ajouter une absence --}}
        <button onclick="openAbsenceModal()"
            class="w-full flex items-center justify-center gap-2 py-3 rounded-xl border-2 border-dashed border-gray-200 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Ajouter une absence
        </button>

    </main>

    {{-- Modal absence --}}
    <div id="absence-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-7 relative">
            <button onclick="closeAbsenceModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
            <h3 class="text-lg font-semibold text-gray-900 mb-5">Ajouter une absence</h3>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type d'absence</label>
                    <select class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        <option>Congés payés</option>
                        <option>RTT</option>
                        <option>Arrêt maladie</option>
                        <option>Congé exceptionnel</option>
                        <option>Formation</option>
                        <option>Autre</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                        <input type="date" value="{{ date('Y-m-d') }}"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        <input type="time" value="09:00"
                            class="mt-2 w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                        <input type="date" value="{{ date('Y-m-d') }}"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        <input type="time" value="18:00"
                            class="mt-2 w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Note (optionnel)</label>
                    <textarea rows="2" placeholder="Précision..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent resize-none"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="closeAbsenceModal()"
                        class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleHalf(id, active) {
            const el = document.getElementById(id);
            el.classList.toggle('opacity-30', !active);
            el.querySelectorAll('input').forEach(i => i.disabled = !active);
        }

        // Init : applique l'état correct de chaque demi-journée au chargement
        document.addEventListener('DOMContentLoaded', () => {
            [1,2,3,4,5,6,7].forEach(num => {
                const mc = document.getElementById('morning-active-' + num);
                const ac = document.getElementById('afternoon-active-' + num);
                if (mc) toggleHalf('morning-' + num, mc.checked);
                if (ac) toggleHalf('afternoon-' + num, ac.checked);
            });
        });
        function openAbsenceModal() { document.getElementById('absence-modal').classList.remove('hidden'); }
        function closeAbsenceModal() { document.getElementById('absence-modal').classList.add('hidden'); }
        document.getElementById('absence-modal').addEventListener('click', e => {
            if (e.target === document.getElementById('absence-modal')) closeAbsenceModal();
        });
    </script>

</body>
</html>
