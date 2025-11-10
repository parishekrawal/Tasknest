<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\AppointmentConfirmationMail;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function dayView($date){
        $id=Auth::id();

        $appointments = Task::where(function ($query) use ($id) {
                        $query->where('user_id', $id)
                              ->orWhere('assigned_to', $id);
                    })
                    ->where('date', $date)
                    ->get();

        return view('appointments.day',[
            'date' => $date,
            'appointments' => $appointments
        ]);
    }

    public function weekview(Request $request){
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);
         
        $id=Auth::id();

        $appointments = Task::where(function ($query) use ($id){
                $query->where('user_id',$id)
                        ->orWhere('assigned_to',$id);
                    })
                        ->whereDate('date', '>=', $startOfWeek)
                        ->whereDate('date', '<=', $endOfWeek)
                        ->orderBy('date')
                        ->orderBy('time')
                        ->get();

        return view('appointments.week', compact('appointments', 'startOfWeek'));
    }

    public function resendConfirmation($id){
        $appointment = Task::with('user')->findOrFail($id);

        Mail::to($appointment->user->email)
        ->send(new AppointmentConfirmationMail($appointment));
        
        return back()->with('success', 'Confirmation email resent successfully.');
    }
}
