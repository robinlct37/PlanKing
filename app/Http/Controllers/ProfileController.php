<?php

namespace App\Http\Controllers;

use App\Models\UserSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $schedules = UserSchedule::where('user_id', $user->id)->get()->keyBy('day_of_week');
        return view('profile.show', compact('user', 'schedules'));
    }

    public function saveSchedule(Request $request)
    {
        $user = Auth::user();
        foreach (range(1, 7) as $day) {
            $data = $request->input("days.$day", []);
            $morningActive   = !empty($data['morning_active']);
            $afternoonActive = !empty($data['afternoon_active']);
            UserSchedule::updateOrCreate(
                ['user_id' => $user->id, 'day_of_week' => $day],
                [
                    'is_active'       => $morningActive || $afternoonActive,
                    'morning_active'   => $morningActive,
                    'afternoon_active' => $afternoonActive,
                    'work_type'       => $data['work_type']       ?? 'presentiel',
                    'morning_start'   => $data['morning_start']   ?? null,
                    'morning_end'     => $data['morning_end']     ?? null,
                    'afternoon_start' => $data['afternoon_start'] ?? null,
                    'afternoon_end'   => $data['afternoon_end']   ?? null,
                ]
            );
        }
        return back()->with('success', 'Planning enregistré.');
    }
}
