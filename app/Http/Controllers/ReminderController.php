<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reminder;
use Carbon\Carbon;

class ReminderController extends Controller
{
    public function store(Request $request)
    {
        $habit = cache("habit_" . Auth::id()) ?? 'morning';

        $time = match ($habit) {
            'morning' => Carbon::tomorrow()->setHour(9),
            'afternoon' => Carbon::tomorrow()->setHour(14),
            'evening' => Carbon::tomorrow()->setHour(19),
            default => Carbon::tomorrow()->setHour(9),
        };

        Reminder::create([
            'user_id' => Auth::id(),
            'message' => "Time to add your {$habit} tasks! 💪",
            'remind_at' => $time,
        ]);

        return back()->with('success', 'Reminder set successfully!');
    }

    public function check()
    {
        $reminders = Reminder::where('user_id', Auth::id())
            ->where('is_sent', false)
            ->where('remind_at', '<=', now())
            ->get();

        return response()->json($reminders);
    }
}
