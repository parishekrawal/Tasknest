<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Task;

class TeamController extends Controller
{
    public function members()
    {   
        $memberStats = [];
        $user=Auth::user();
        $team=$user->teams()->first();

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

         if ($user->role === 'individual' && isset($team)) {
            foreach ($team->users as $member) {
                $memberStats[] = [
                    'name' => $member->name,
                    'completed' => Task::where('user_id', $member->id)
                        ->whereBetween('date', [$startOfMonth, $endOfMonth])
                        ->where('status', 'completed')
                        ->count(),
                    'cancelled' => Task::where('user_id', $member->id)
                        ->whereBetween('date', [$startOfMonth, $endOfMonth])
                        ->where('status', 'cancelled')
                        ->count(),
                    'pending' => Task::where('user_id', $member->id)
                        ->whereBetween('date', [$startOfMonth, $endOfMonth])
                        ->where('status', 'pending')
                        ->count(),
                ];
            }
        }

        return view('teams.members', compact('team','memberStats'));
    }

    public function addMember(Request $request){
        $request->validate([
            'email'=> 'required|email|exists:users,email',
        ]);

        $userToAdd = User::where('email', $request->email)->first();
        $team = Auth::user()->teams()->first();

        if(!$team->users->contains($userToAdd->id)) {
            $team->users()->attach($userToAdd->id, ['role' => 'member']);
        }

        return redirect()->route('team.members')->with('success', 'Member added successfully!');
    }

    public function removeMember(User $user){
        $team=Auth::user()->teams()->first();

        if($user->id === Auth::id()) {
        return redirect()->route('team.members')->with('error', 'You cannot remove yourself.');
        }

        $team->users()->detach($user->id);

        return redirect()->route('team.members')->with('success', 'Member removed successfully!');
    }
}
