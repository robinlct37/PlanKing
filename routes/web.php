<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Models\Employee;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return 'Page d\'inscription à venir.';
})->name('register');

Route::get('/dashboard', function (Request $request) {
    $rooms = Room::orderBy('name')->get(['id', 'name', 'capacity', 'location']);

    $view     = $request->input('view', 'week');
    $base     = \Carbon\Carbon::parse($request->input('date', now()->toDateString()));
    $months   = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
    $dayShort = ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'];
    $hours    = range(8, 19);

    if ($view === '3day') {
        $start    = $base->copy()->startOfDay();
        $calDays  = array_map(fn($i) => $start->copy()->addDays($i), range(0, 2));
        $prev     = route('dashboard', ['view'=>'3day', 'date'=>$start->copy()->subDays(3)->toDateString()]);
        $next     = route('dashboard', ['view'=>'3day', 'date'=>$start->copy()->addDays(3)->toDateString()]);
        $calTitle = 'Du '.$start->format('d').' au '.$start->copy()->addDays(2)->format('d').' '.$months[$start->copy()->addDays(2)->month-1].' '.$start->copy()->addDays(2)->format('Y');
        $weeks    = null;
    } elseif ($view === 'month') {
        $mStart   = $base->copy()->startOfMonth();
        $calStart = $mStart->copy()->startOfWeek();
        $calEnd   = $base->copy()->endOfMonth()->endOfWeek();
        $prev     = route('dashboard', ['view'=>'month', 'date'=>$mStart->copy()->subMonth()->toDateString()]);
        $next     = route('dashboard', ['view'=>'month', 'date'=>$mStart->copy()->addMonth()->toDateString()]);
        $calTitle = ucfirst($months[$mStart->month-1]).' '.$mStart->format('Y');
        $calDays  = null;
        $weeks    = [];
        $cur      = $calStart->copy();
        while ($cur <= $calEnd) {
            $w = [];
            for ($d = 0; $d < 7; $d++) { $w[] = $cur->copy(); $cur->addDay(); }
            $weeks[] = $w;
        }
        $currentMonth = $mStart->month;
    } else { // week
        $start    = $base->copy()->startOfWeek();
        $calDays  = array_map(fn($i) => $start->copy()->addDays($i), range(0, 6));
        $prev     = route('dashboard', ['view'=>'week', 'date'=>$start->copy()->subWeek()->toDateString()]);
        $next     = route('dashboard', ['view'=>'week', 'date'=>$start->copy()->addWeek()->toDateString()]);
        $calTitle = 'Semaine du '.$start->format('d').' au '.$start->copy()->endOfWeek()->format('d').' '.$months[$start->copy()->endOfWeek()->month-1].' '.$start->format('Y');
        $weeks    = null;
        $view     = 'week';
    }

    $userSchedules = \App\Models\UserSchedule::where('user_id', auth()->id())->get()->keyBy('day_of_week');

    $now = \Carbon\Carbon::now();
    $weeklyEvents = [
        1 => [
            ['title' => 'Stand-up équipe',      'start' => 9,  'end' => 10, 'bg' => 'bg-indigo-100', 'text' => 'text-indigo-700'],
            ['title' => 'Suivi opérationnel',   'start' => 14, 'end' => 16, 'bg' => 'bg-violet-100', 'text' => 'text-violet-700'],
        ],
        2 => [
            ['title' => 'Atelier design',        'start' => 10, 'end' => 12, 'bg' => 'bg-amber-100',  'text' => 'text-amber-700'],
            ['title' => 'Revue commerciale',     'start' => 15, 'end' => 16, 'bg' => 'bg-sky-100',    'text' => 'text-sky-700'],
        ],
        3 => [
            ['title' => 'Point hebdo direction', 'start' => 9,  'end' => 11, 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
            ['title' => 'Sync RH',               'start' => 14, 'end' => 15, 'bg' => 'bg-rose-100',   'text' => 'text-rose-700'],
        ],
        4 => [
            ['title' => 'Brief communication',   'start' => 11, 'end' => 12, 'bg' => 'bg-teal-100',   'text' => 'text-teal-700'],
            ['title' => 'Revue sprint',          'start' => 15, 'end' => 17, 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
        ],
        5 => [
            ['title' => 'Stand-up équipe',       'start' => 9,  'end' => 10, 'bg' => 'bg-indigo-100', 'text' => 'text-indigo-700'],
            ['title' => 'Rétrospective & démo',  'start' => 14, 'end' => 17, 'bg' => 'bg-emerald-100','text' => 'text-emerald-700'],
        ],
    ];
    $oneTimeEvents = [
        $now->copy()->startOfWeek()->addDays(3)->toDateString() => [
            ['title' => 'Comité de direction',   'start' => 9,  'end' => 12, 'bg' => 'bg-red-100',     'text' => 'text-red-700'],
        ],
        $now->copy()->startOfWeek()->addDays(4)->toDateString() => [
            ['title' => 'Formation agile',       'start' => 13, 'end' => 17, 'bg' => 'bg-teal-100',    'text' => 'text-teal-700'],
        ],
        $now->copy()->addWeeks(1)->startOfWeek()->toDateString() => [
            ['title' => 'Kick-off projet',       'start' => 9,  'end' => 12, 'bg' => 'bg-pink-100',    'text' => 'text-pink-700'],
        ],
        $now->copy()->addWeeks(1)->startOfWeek()->addDays(1)->toDateString() => [
            ['title' => 'Point client EDF',      'start' => 14, 'end' => 16, 'bg' => 'bg-cyan-100',    'text' => 'text-cyan-700'],
        ],
        $now->copy()->addWeeks(1)->startOfWeek()->addDays(2)->toDateString() => [
            ['title' => 'Présentation résultats','start' => 10, 'end' => 12, 'bg' => 'bg-fuchsia-100', 'text' => 'text-fuchsia-700'],
        ],
        $now->copy()->addWeeks(1)->startOfWeek()->addDays(3)->toDateString() => [
            ['title' => 'Démo client Wavestone', 'start' => 14, 'end' => 16, 'bg' => 'bg-lime-100',    'text' => 'text-lime-700'],
        ],
        $now->copy()->addWeeks(2)->startOfWeek()->toDateString() => [
            ['title' => 'Séminaire équipe',      'start' => 9,  'end' => 18, 'bg' => 'bg-yellow-100',  'text' => 'text-yellow-700'],
        ],
    ];

    return view('dashboard.index', compact('rooms','view','calDays','weeks','prev','next','calTitle','dayShort','hours','userSchedules','weeklyEvents','oneTimeEvents') + (isset($currentMonth) ? compact('currentMonth') : ['currentMonth'=>null]));
})->middleware('auth')->name('dashboard');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile')->middleware('auth');
Route::post('/profile/schedule', [ProfileController::class, 'saveSchedule'])->name('profile.schedule')->middleware('auth');

Route::get('/rooms/{room}/availability', function (Request $request, $room) {
    $date = $request->input('date');
    // Aucune réunion en base pour l'instant — toutes les salles sont disponibles
    return response()->json(['available' => true, 'date' => $date]);
})->middleware('auth');

Route::get('/employees/search', function (Request $request) {
    $q = $request->input('q', '');
    if (strlen($q) < 2) return response()->json([]);

    $results = Employee::where('first_name', 'like', "%{$q}%")
        ->orWhere('last_name', 'like', "%{$q}%")
        ->orWhere('email', 'like', "%{$q}%")
        ->limit(8)
        ->get()
        ->map(fn($e) => [
            'id'    => $e->id,
            'label' => "{$e->first_name} " . strtoupper($e->last_name) . " <{$e->email}>",
            'email' => $e->email,
        ]);

    return response()->json($results);
})->middleware('auth');
