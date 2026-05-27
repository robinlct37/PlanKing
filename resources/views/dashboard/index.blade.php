<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — PlanKing</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:opacity-80 transition">
            <img src="/images/planking-logo.png" alt="PlanKing" class="h-7 w-auto">
            <span class="text-base font-semibold text-gray-900">PlanKing</span>
        </a>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ Auth::user()->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-medium text-gray-700 hover:text-gray-900 border border-gray-300 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                    Se déconnecter
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10 flex gap-8">

        {{-- Colonne gauche --}}
        <div class="w-64 shrink-0 flex flex-col gap-3">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                Bienvenue,<br>
                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
            </h2>

            <button onclick="openModal()"
                class="w-full text-left bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-3 rounded-lg transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Créer une réunion
            </button>

            <button onclick="openVeroniqueModal()"
                class="w-full text-left bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-3 rounded-lg transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Demander à Véronique
            </button>

            <a href="{{ route('profile') }}"
                class="w-full text-left bg-white hover:bg-gray-50 border border-gray-200 text-sm font-medium text-gray-700 px-4 py-3 rounded-lg transition flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Mon profil
            </a>

        </div>

        {{-- Calendrier --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- Barre de navigation --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-900">{{ $calTitle }}</h3>
                <div class="flex items-center gap-1">
                    <a href="{{ $prev }}" class="p-1.5 rounded hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <a href="{{ $next }}" class="p-1.5 rounded hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    {{-- Sélecteur de vue --}}
                    <div class="relative ml-1" id="view-picker">
                        <button onclick="document.getElementById('view-menu').classList.toggle('hidden')"
                            class="p-1.5 rounded hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition border border-transparent hover:border-gray-200">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </button>
                        <div id="view-menu" class="hidden absolute right-0 mt-1 w-36 bg-white border border-gray-200 rounded-lg shadow-lg z-20 py-1">
                            @foreach(['week'=>'Vue semaine','3day'=>'Vue 3 jours','month'=>'Vue mois'] as $v => $label)
                                <a href="{{ route('dashboard', ['view'=>$v, 'date'=>request('date', now()->toDateString())]) }}"
                                    class="flex items-center justify-between px-4 py-2 text-sm hover:bg-gray-50 {{ $view===$v ? 'text-gray-900 font-medium' : 'text-gray-600' }}">
                                    {{ $label }}
                                    @if($view===$v)<span class="text-indigo-500 text-xs">✓</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

                @if($view === 'month')
                    {{-- Vue mois : en-tête avec colonne S. --}}
                    <div class="grid border-b border-gray-200" style="grid-template-columns: 32px repeat(7, 1fr)">
                        <div class="py-2 text-center text-xs font-medium text-gray-300 border-r border-gray-100">S.</div>
                        @foreach($dayShort as $d)
                            <div class="py-2 text-center text-xs font-medium text-gray-400 border-r border-gray-100 last:border-0">{{ $d }}</div>
                        @endforeach
                    </div>
                    @foreach($weeks as $week)
                        <div class="grid border-b border-gray-100 last:border-0" style="grid-template-columns: 32px repeat(7, 1fr)">
                            <div class="flex items-start justify-center pt-2 text-xs text-gray-300 font-medium border-r border-gray-100">
                                {{ $week[0]->weekOfYear }}
                            </div>
                            @foreach($week as $day)
                                @php
                                    $dateStr = $day->format('Y-m-d');
                                    $monthEvents = array_merge(
                                        $weeklyEvents[$day->dayOfWeekIso] ?? [],
                                        $oneTimeEvents[$dateStr] ?? []
                                    );
                                    $ms = $userSchedules->get($day->dayOfWeekIso);
                                    $monthScheduleBg = '';
                                    if ($ms && $ms->is_active && $day->month === $currentMonth) {
                                        $monthScheduleBg = match($ms->work_type ?? 'presentiel') {
                                            'teletravail' => 'bg-emerald-50',
                                            'deplacement' => 'bg-orange-50',
                                            default       => 'bg-sky-50',
                                        };
                                    }
                                @endphp
                                <div onclick="openModalFromSlot('{{ $dateStr }}', 9)"
                                    class="min-h-[80px] p-2 border-r border-gray-100 last:border-0 cursor-pointer hover:bg-indigo-50/60 transition group relative
                                        {{ $day->month !== $currentMonth ? 'bg-gray-50' : $monthScheduleBg }}">
                                    <span class="text-xs font-medium inline-flex items-center justify-center w-6 h-6 rounded-full
                                        {{ $day->isToday() ? 'bg-gray-900 text-white' : ($day->month !== $currentMonth ? 'text-gray-300' : 'text-gray-700') }}">
                                        {{ $day->format('j') }}
                                    </span>
                                    @if(count($monthEvents) > 0 && $day->month === $currentMonth)
                                        <div class="mt-1 space-y-0.5">
                                            @foreach(array_slice($monthEvents, 0, 2) as $ev)
                                                <div class="text-xs px-1.5 py-0.5 rounded font-medium leading-tight {{ $ev['bg'] }} {{ $ev['text'] }}" style="pointer-events:none">
                                                    {{ $ev['title'] }}
                                                </div>
                                            @endforeach
                                            @if(count($monthEvents) > 2)
                                                <div class="text-xs text-gray-400 px-1">+{{ count($monthEvents) - 2 }} autres</div>
                                            @endif
                                        </div>
                                    @endif
                                    <span class="hidden group-hover:flex absolute bottom-2 right-2">
                                        <svg class="w-3 h-3 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    </span>
                                </div>
                            @endforeach
                        </div>{{-- fin grid semaine --}}
                    @endforeach

                @else
                    {{-- Vue semaine / 3 jours --}}
                    @php $colCount = count($calDays); $weekNum = $calDays[0]->weekOfYear; @endphp
                    <div class="grid border-b border-gray-200" style="grid-template-columns: 48px repeat({{ $colCount }}, 1fr)">
                        <div class="border-r border-gray-100 flex items-center justify-center">
                            <span class="text-xs font-medium text-gray-300">S.{{ $weekNum }}</span>
                        </div>
                        @foreach($calDays as $i => $day)
                            @php
                                $hSched     = $userSchedules->get($day->dayOfWeekIso);
                                $hType      = $hSched?->work_type ?? null;
                                $hNotWorked = ($hSched === null && $day->dayOfWeekIso >= 6)
                                           || ($hSched !== null && !$hSched->is_active);
                                if ($day->isToday()) {
                                    $hBg       = 'bg-gray-900';
                                    $hTextDay  = 'text-gray-300';
                                    $hTextDate = 'text-white';
                                } elseif ($hNotWorked) {
                                    $hBg       = 'bg-gray-300';
                                    $hTextDay  = 'text-gray-500';
                                    $hTextDate = 'text-gray-600';
                                } elseif ($hType === 'teletravail') {
                                    $hBg       = 'bg-violet-500';
                                    $hTextDay  = 'text-violet-200';
                                    $hTextDate = 'text-white';
                                } elseif ($hType === 'presentiel') {
                                    $hBg       = 'bg-blue-500';
                                    $hTextDay  = 'text-blue-200';
                                    $hTextDate = 'text-white';
                                } elseif ($hType === 'deplacement') {
                                    $hBg       = 'bg-gray-100';
                                    $hTextDay  = 'text-gray-400';
                                    $hTextDate = 'text-gray-500';
                                } else {
                                    $hBg       = '';
                                    $hTextDay  = 'text-gray-400';
                                    $hTextDate = 'text-gray-700';
                                }
                            @endphp
                            <div class="py-2 text-center border-r border-gray-100 last:border-0 {{ $hBg }}">
                                <div class="text-xs {{ $hTextDay }}">{{ $dayShort[$day->dayOfWeekIso - 1] }}</div>
                                <div class="text-sm font-semibold {{ $hTextDate }}">{{ $day->format('d') }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="overflow-y-auto max-h-[520px]">
                        @foreach($hours as $hour)
                            <div class="grid border-b border-gray-100 last:border-0" style="grid-template-columns: 48px repeat({{ $colCount }}, 1fr); min-height: 48px;">
                                <div class="border-r border-gray-100 px-1 pt-1">
                                    <span class="text-xs text-gray-300">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}h</span>
                                </div>
                                @foreach($calDays as $day)
                                    @php
                                        $dateStr = $day->format('Y-m-d');
                                        $s = $userSchedules->get($day->dayOfWeekIso);
                                        $cellBg = '';
                                        if ($s !== null) {
                                            if (!$s->is_active) {
                                                $cellBg = 'bg-gray-200';
                                            } else {
                                                $mS = $s->morning_active   ? (int) substr($s->morning_start   ?? '09:00', 0, 2) : -1;
                                                $mE = $s->morning_active   ? (int) substr($s->morning_end     ?? '12:00', 0, 2) : -1;
                                                $aS = $s->afternoon_active ? (int) substr($s->afternoon_start ?? '13:00', 0, 2) : -1;
                                                $aE = $s->afternoon_active ? (int) substr($s->afternoon_end   ?? '18:00', 0, 2) : -1;
                                                $inWork = ($mS >= 0 && $hour >= $mS && $hour < $mE) || ($aS >= 0 && $hour >= $aS && $hour < $aE);
                                                if (!$inWork) {
                                                    $cellBg = 'bg-gray-200';
                                                } elseif (($s->work_type ?? 'presentiel') === 'deplacement') {
                                                    $cellBg = 'bg-gray-100';
                                                }
                                            }
                                        }
                                        // Collecte tous les événements qui couvrent cette heure (spanning)
                                        $cellEvents = [];
                                        foreach (array_merge($weeklyEvents[$day->dayOfWeekIso] ?? [], $oneTimeEvents[$dateStr] ?? []) as $ev) {
                                            if ($hour >= $ev['start'] && $hour < $ev['end']) {
                                                $isFirst = $hour === $ev['start'];
                                                $isLast  = $hour === $ev['end'] - 1;
                                                $cellEvents[] = array_merge($ev, ['is_first' => $isFirst, 'is_last' => $isLast]);
                                            }
                                        }
                                    @endphp
                                    <div onclick="openModalFromSlot('{{ $dateStr }}', {{ $hour }})"
                                        class="border-r border-gray-100 last:border-0 {{ $cellBg }} hover:bg-indigo-50/60 transition cursor-pointer group relative">
                                        @foreach($cellEvents as $ev)
                                            @php
                                                $evPos = $ev['is_first'] && $ev['is_last']
                                                    ? 'top-0.5 bottom-0.5 rounded'
                                                    : ($ev['is_first'] ? 'top-0.5 bottom-0 rounded-t' : ($ev['is_last'] ? 'top-0 bottom-0.5 rounded-b' : 'top-0 bottom-0'));
                                            @endphp
                                            <div class="absolute inset-x-0.5 font-medium {{ $ev['bg'] }} {{ $ev['text'] }} {{ $evPos }}" style="pointer-events:none;z-index:10">
                                                @if($ev['is_first'])
                                                    <span class="block text-xs px-1.5 pt-0.5 leading-tight">{{ $ev['title'] }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                        <span class="hidden group-hover:flex absolute inset-0 items-center justify-center" style="z-index:20">
                                            <svg class="w-3 h-3 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

            {{-- Légende planning --}}
            <div class="mt-2 flex items-center gap-4 text-xs text-gray-400">
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 rounded bg-blue-500"></span>Présentiel</span>
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 rounded bg-violet-500"></span>Télétravail</span>
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 rounded bg-gray-100 border border-gray-300"></span>Déplacement</span>
                <span class="flex items-center gap-1.5"><span class="inline-block w-3 h-3 rounded bg-gray-200 border border-gray-300"></span>Non travaillé</span>
            </div>

            {{-- Bouton Modifier mon agenda --}}
            <div class="mt-3">
                <a href="#"
                    class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-700 border border-gray-200 bg-white hover:bg-gray-50 px-4 py-2.5 rounded-lg transition">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Modifier mon agenda
                </a>
            </div>
        </div>

    </main>

    {{-- Modal Véronique --}}
    <div id="veronique-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg relative">
            <div class="p-7">
                <button onclick="closeVeroniqueModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 rounded-full bg-gray-900 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Demander à Véronique</h3>
                </div>
                <form class="space-y-4">
                    <div class="relative">
                        <textarea id="veronique-textarea" rows="5" placeholder="Indiquez à l&#39;assistant de planification ce qu&#39;il doit savoir pour créer cet événement. Par exemple : &quot;Organise un Copil en présentiel avec la DSI de EDF et mon équipe entre le 28 mai et le 3 juin, mais pas le matin.&quot;"
                            class="w-full px-3.5 py-2.5 pr-10 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent resize-none"></textarea>
                        <button type="button" id="mic-btn" onclick="toggleMic()"
                            title="Saisie vocale"
                            class="absolute bottom-2.5 right-2.5 text-gray-400 hover:text-gray-600 transition">
                            <svg id="mic-icon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeVeroniqueModal()"
                            class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Créer une réunion --}}
    <div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto relative">
            <div class="p-7">

                <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Créer une réunion</h3>

                <form class="space-y-5">

                    {{-- 1. Nom de l'événement --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'événement</label>
                        <input type="text" placeholder="Ex : Kick-off projet Wavestone"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                    </div>

                    {{-- 2. Durée --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durée</label>
                        <div class="flex gap-2">
                            <select id="duration-select" onchange="handleDurationChange(this)"
                                class="flex-1 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                <option value="">-- Choisir --</option>
                                <option value="30">30m</option>
                                <option value="60">1h</option>
                                <option value="90">1h30</option>
                                <option value="120">2h</option>
                                <option value="150">2h30</option>
                                <option value="180">3h</option>
                                <option value="210">3h30</option>
                                <option value="240">4h</option>
                                <option value="custom">Saisir manuellement</option>
                            </select>
                        </div>
                        <div id="duration-custom" class="hidden mt-2 flex items-center gap-2">
                            <input id="duration-h" type="number" min="0" max="23" placeholder="0"
                                class="w-20 px-3 py-2.5 rounded-lg border border-gray-300 text-sm text-center focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="text-sm text-gray-500">h</span>
                            <input id="duration-m" type="number" min="0" max="55" step="5" placeholder="00"
                                class="w-20 px-3 py-2.5 rounded-lg border border-gray-300 text-sm text-center focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="text-sm text-gray-500">min</span>
                        </div>
                    </div>

                    {{-- 3a. Fenêtre de planification (visible depuis "Créer une réunion") --}}
                    <div id="planning-window-block">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Pas avant le</label>
                                <input type="date" id="date-not-before" value="{{ \Carbon\Carbon::now()->toDateString() }}"
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Pas après le</label>
                                <input type="date" id="date-not-after" value="{{ \Carbon\Carbon::now()->addWeek()->startOfWeek()->addDays(4)->toDateString() }}"
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    {{-- 3b. Date/heure (visible depuis un clic sur un créneau) --}}
                    <div id="slot-datetime-block" class="hidden">
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                                <input type="date" id="slot-date"
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            </div>
                            <div class="w-36">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure</label>
                                <input type="time" id="slot-time"
                                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    {{-- 4. Invités --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Invités</label>
                        <div id="attendees-tags" class="flex flex-wrap gap-2 mb-2"></div>
                        <div class="relative">
                            <input type="text" id="attendees-input" placeholder="Rechercher un contact..."
                                oninput="searchEmployees(this.value)"
                                onkeydown="handleAttendeeKey(event)"
                                autocomplete="off"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <ul id="attendees-suggestions"
                                class="hidden absolute top-full mt-1 left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-lg max-h-48 overflow-y-auto z-10">
                            </ul>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-400">Appuyez sur Entrée pour ajouter directement une adresse e-mail.</p>
                    </div>

                    {{-- 5. Priorité --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                        <div class="flex gap-2">
                            <label class="priority-btn flex-1 cursor-pointer">
                                <input type="radio" name="meeting_priority" value="elevee" class="sr-only" onchange="updatePriority(this)">
                                <span class="block text-center text-xs font-medium py-2 px-3 rounded-lg border border-gray-200 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700">Élevée</span>
                            </label>
                            <label class="priority-btn flex-1 cursor-pointer">
                                <input type="radio" name="meeting_priority" value="normale" class="sr-only" checked onchange="updatePriority(this)">
                                <span class="block text-center text-xs font-medium py-2 px-3 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 transition hover:border-blue-300">Normale</span>
                            </label>
                            <label class="priority-btn flex-1 cursor-pointer">
                                <input type="radio" name="meeting_priority" value="faible" class="sr-only" onchange="updatePriority(this)">
                                <span class="block text-center text-xs font-medium py-2 px-3 rounded-lg border border-gray-200 transition hover:border-gray-300 hover:bg-gray-50">Faible</span>
                            </label>
                        </div>
                    </div>

                    {{-- Plus d'options --}}
                    <div>
                        <button type="button" onclick="toggleMoreOptions()"
                            class="flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition">
                            <svg id="more-chevron" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                            Plus d'options
                        </button>

                        <div id="more-options" class="hidden mt-4 space-y-5 border-t border-gray-100 pt-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Type de réunion</label>
                                <div class="flex gap-2">
                                    <button type="button" id="btn-presentiel" onclick="setMeetingType('presentiel')"
                                        class="flex-1 flex items-center justify-center gap-2 text-xs font-medium py-2.5 rounded-lg border border-gray-900 bg-gray-900 text-white transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Présentiel
                                    </button>
                                    <button type="button" id="btn-distanciel" onclick="setMeetingType('distanciel')"
                                        class="flex-1 flex items-center justify-center gap-2 text-xs font-medium py-2.5 rounded-lg border border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.868v6.264a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        Distanciel
                                    </button>
                                </div>
                            </div>

                            <div id="block-presentiel">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Choisir une salle</label>
                                <div class="flex gap-2">
                                    <select id="room-select" onchange="handleRoomChange(this)"
                                        class="flex-1 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                        <option value="">-- Choisir une salle --</option>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->capacity }} pers. — {{ $room->location }})</option>
                                        @endforeach
                                        <option value="manual">Saisir manuellement</option>
                                    </select>
                                    <button type="button" id="room-availability-btn" onclick="checkRoomAvailability()"
                                        class="hidden px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50 transition whitespace-nowrap">
                                        Vérifier dispo
                                    </button>
                                </div>
                                <input id="room-manual" type="text" placeholder="Nom de la salle..."
                                    class="hidden mt-2 w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                                <div id="room-availability-result" class="hidden mt-2 flex items-center gap-2 text-sm px-3.5 py-2 rounded-lg"></div>
                            </div>

                            <div id="block-distanciel" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Outil de visioconférence</label>
                                <div class="flex gap-2">
                                    <button type="button" onclick="setTool('teams')" id="tool-teams"
                                        class="tool-btn flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:border-gray-300 hover:bg-gray-50 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/fr/6/66/Logo_Microsoft_Teams_%282025%29.svg" class="w-4 h-4"> Teams
                                    </button>
                                    <button type="button" onclick="setTool('zoom')" id="tool-zoom"
                                        class="tool-btn flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:border-gray-300 hover:bg-gray-50 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Zoom-Logo.png" class="h-4"> Zoom
                                    </button>
                                    <button type="button" onclick="setTool('meet')" id="tool-meet"
                                        class="tool-btn flex-1 flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:border-gray-300 hover:bg-gray-50 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9b/Google_Meet_icon_%282020%29.svg" class="w-4 h-4"> Meet
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal()"
                            class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium transition">
                            Créer la réunion
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        // Fermer le menu vue si clic ailleurs
        document.addEventListener('click', e => {
            const menu = document.getElementById('view-menu');
            if (menu && !e.target.closest('#view-picker')) menu.classList.add('hidden');
        });

        const TODAY  = '{{ \Carbon\Carbon::now()->toDateString() }}';
        const FRIDAY = '{{ \Carbon\Carbon::now()->addWeek()->startOfWeek()->addDays(4)->toDateString() }}';

        function openModal() {
            document.getElementById('date-not-before').value = TODAY;
            document.getElementById('date-not-after').value  = FRIDAY;
            document.getElementById('planning-window-block').classList.remove('hidden');
            document.getElementById('slot-datetime-block').classList.add('hidden');
            document.getElementById('modal').classList.remove('hidden');
        }

        function openModalFromSlot(date, hour) {
            const h = String(hour).padStart(2, '0');
            document.getElementById('slot-date').value = date;
            document.getElementById('slot-time').value = h + ':00';
            document.getElementById('slot-datetime-block').classList.remove('hidden');
            document.getElementById('planning-window-block').classList.add('hidden');
            document.getElementById('modal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('modal').classList.add('hidden'); }
        document.getElementById('modal').addEventListener('click', e => { if (e.target === document.getElementById('modal')) closeModal(); });

        function openVeroniqueModal() { document.getElementById('veronique-modal').classList.remove('hidden'); }
        function closeVeroniqueModal() { document.getElementById('veronique-modal').classList.add('hidden'); }
        document.getElementById('veronique-modal').addEventListener('click', e => { if (e.target === document.getElementById('veronique-modal')) closeVeroniqueModal(); });

        const priorityColors = {
            elevee:  { border: 'border-red-400',  bg: 'bg-red-50',  text: 'text-red-700' },
            normale: { border: 'border-blue-300', bg: 'bg-blue-50', text: 'text-blue-700' },
            faible:  { border: 'border-gray-200', bg: 'bg-gray-50', text: 'text-gray-500' },
        };
        function updatePriority(radio) {
            document.querySelectorAll('.priority-btn span').forEach(s => {
                s.className = 'block text-center text-xs font-medium py-2 px-3 rounded-lg border border-gray-200 text-gray-600 transition hover:border-gray-300 hover:bg-gray-50';
            });
            const c = priorityColors[radio.value];
            radio.closest('label').querySelector('span').className =
                `block text-center text-xs font-medium py-2 px-3 rounded-lg border ${c.border} ${c.bg} ${c.text} transition`;
        }
        document.querySelector('input[value="normale"]').dispatchEvent(new Event('change'));

        let meetingType = 'presentiel';
        function setMeetingType(type) {
            meetingType = type;
            const on = 'border-gray-900 bg-gray-900 text-white', off = 'border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50';
            document.getElementById('btn-presentiel').className = document.getElementById('btn-presentiel').className.replace(type==='presentiel'?off:on, type==='presentiel'?on:off);
            document.getElementById('btn-distanciel').className = document.getElementById('btn-distanciel').className.replace(type==='distanciel'?off:on, type==='distanciel'?on:off);
            document.getElementById('block-presentiel').classList.toggle('hidden', type !== 'presentiel');
            document.getElementById('block-distanciel').classList.toggle('hidden', type !== 'distanciel');
        }

        function handleRoomChange(select) {
            const manual = document.getElementById('room-manual');
            const btn = document.getElementById('room-availability-btn');
            document.getElementById('room-availability-result').classList.add('hidden');
            manual.classList.toggle('hidden', select.value !== 'manual');
            btn.classList.toggle('hidden', !select.value || select.value === 'manual');
            if (select.value === 'manual') manual.focus();
        }

        function checkRoomAvailability() {
            const roomId = document.getElementById('room-select').value;
            const date = document.getElementById('slot-datetime-block').classList.contains('hidden')
                ? document.getElementById('date-not-before').value
                : document.getElementById('slot-date').value;
            const result = document.getElementById('room-availability-result');
            if (!roomId || !date) {
                result.className = 'mt-2 flex items-center gap-2 text-sm px-3.5 py-2 rounded-lg bg-amber-50 text-amber-700';
                result.innerHTML = '⚠ Veuillez sélectionner une salle et une date.';
                result.classList.remove('hidden'); return;
            }
            result.className = 'mt-2 flex items-center gap-2 text-sm px-3.5 py-2 rounded-lg bg-gray-50 text-gray-400';
            result.innerHTML = 'Vérification en cours…'; result.classList.remove('hidden');
            fetch(`/rooms/${roomId}/availability?date=${date}`)
                .then(r => r.json())
                .then(data => {
                    result.className = `mt-2 flex items-center gap-2 text-sm px-3.5 py-2 rounded-lg ${data.available ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'}`;
                    result.innerHTML = data.available ? '✓ Salle disponible à cette date.' : '✗ Salle non disponible à cette date.';
                });
        }

        let selectedTool = null;
        function setTool(tool) {
            selectedTool = tool;
            document.querySelectorAll('.tool-btn').forEach(b => b.className = b.className.replace('border-gray-900 bg-gray-900 text-white','border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50'));
            document.getElementById('tool-'+tool).className = document.getElementById('tool-'+tool).className.replace('border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50','border-gray-900 bg-gray-900 text-white');
        }

        function toggleMoreOptions() {
            const b = document.getElementById('more-options');
            b.classList.toggle('hidden');
            document.getElementById('more-chevron').style.transform = b.classList.contains('hidden') ? '' : 'rotate(90deg)';
        }

        function handleDurationChange(select) {
            const c = document.getElementById('duration-custom');
            c.classList.toggle('hidden', select.value !== 'custom');
            if (select.value === 'custom') document.getElementById('duration-h').focus();
        }

        let attendees = [], searchTimer = null;
        const priorities = [
            { value: 'obligatoire',       label: 'Obligatoire',       color: 'bg-red-100 text-red-700' },
            { value: 'presence_attendue', label: 'Présence attendue', color: 'bg-amber-100 text-amber-700' },
            { value: 'facultatif',        label: 'Facultatif',        color: 'bg-gray-100 text-gray-500' },
        ];

        function handleAttendeeKey(e) {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            const val = e.target.value.trim();
            if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) addAttendee({ email: val, label: val });
        }

        function searchEmployees(q) {
            clearTimeout(searchTimer);
            const list = document.getElementById('attendees-suggestions');
            if (q.length < 2) { list.classList.add('hidden'); return; }
            searchTimer = setTimeout(() => {
                fetch(`/employees/search?q=${encodeURIComponent(q)}`).then(r => r.json()).then(data => {
                    list.innerHTML = '';
                    if (!data.length) {
                        list.innerHTML = '<li class="px-4 py-2 text-sm text-gray-400">Aucun résultat</li>';
                    } else {
                        data.forEach(emp => {
                            const li = document.createElement('li');
                            li.className = 'px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer';
                            li.textContent = emp.label;
                            li.onclick = () => addAttendee(emp);
                            list.appendChild(li);
                        });
                    }
                    list.classList.remove('hidden');
                });
            }, 200);
        }

        function addAttendee(emp) {
            if (attendees.find(a => a.email === emp.email)) {
                document.getElementById('attendees-input').value = '';
                document.getElementById('attendees-suggestions').classList.add('hidden'); return;
            }
            attendees.push({ ...emp, priority: 'obligatoire' });
            renderTags();
            document.getElementById('attendees-input').value = '';
            document.getElementById('attendees-suggestions').classList.add('hidden');
        }

        function removeAttendee(email) { attendees = attendees.filter(a => a.email !== email); renderTags(); }
        function setPriority(email, value) { const a = attendees.find(a => a.email === email); if (a) { a.priority = value; renderTags(); } }

        function renderTags() {
            document.getElementById('attendees-tags').innerHTML = attendees.map(a => {
                const p = priorities.find(p => p.value === a.priority);
                const name = a.label.split(' <')[0];
                const es = a.email.replace(/'/g, "\\'");
                return `<span class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white pl-3 pr-1 py-1">
                    <span class="text-xs font-medium text-gray-700">${name}</span>
                    <select onchange="setPriority('${es}',this.value)" class="text-xs font-medium rounded-full px-2 py-0.5 border-0 cursor-pointer focus:ring-0 focus:outline-none ${p.color}">
                        ${priorities.map(pr => `<option value="${pr.value}" ${a.priority===pr.value?'selected':''}>${pr.label}</option>`).join('')}
                    </select>
                    <button type="button" onclick="removeAttendee('${es}')" class="ml-0.5 text-gray-300 hover:text-gray-500 leading-none text-base">&times;</button>
                </span>`;
            }).join('');
        }

        document.addEventListener('click', e => {
            if (!e.target.closest('#attendees-input') && !e.target.closest('#attendees-suggestions'))
                document.getElementById('attendees-suggestions').classList.add('hidden');
        });

        // Saisie vocale Véronique
        (function () {
            const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
            const btn = document.getElementById('mic-btn');
            if (!SR) { btn.style.display = 'none'; return; }

            const recognition = new SR();
            recognition.lang = 'fr-FR';
            recognition.continuous = true;
            recognition.interimResults = true;

            let isRecording = false;
            let finalTranscript = '';

            recognition.onresult = e => {
                let interim = '';
                for (let i = e.resultIndex; i < e.results.length; i++) {
                    if (e.results[i].isFinal) finalTranscript += e.results[i][0].transcript;
                    else interim += e.results[i][0].transcript;
                }
                const ta = document.getElementById('veronique-textarea');
                ta.value = finalTranscript + interim;
            };

            recognition.onend = () => {
                if (isRecording) recognition.start();
            };

            function toggleMic() {
                if (isRecording) {
                    isRecording = false;
                    recognition.stop();
                    btn.classList.remove('text-red-500');
                    btn.classList.add('text-gray-400');
                    btn.style.animation = '';
                } else {
                    finalTranscript = document.getElementById('veronique-textarea').value;
                    if (finalTranscript && !finalTranscript.endsWith(' ')) finalTranscript += ' ';
                    isRecording = true;
                    recognition.start();
                    btn.classList.remove('text-gray-400');
                    btn.classList.add('text-red-500');
                    btn.style.animation = 'pulse 1s infinite';
                }
            }

            window.toggleMic = toggleMic;
        })();
    </script>
    <style>
        @keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:.4; } }
    </style>

</body>
</html>