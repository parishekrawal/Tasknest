<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskAssignedMail;
use App\Http\Controllers\GoogleCalendarController;
use App\Models\UserActivityLog;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $habit = cache("habit_" . Auth::id());

        $today = \Carbon\Carbon::today();

        $id=Auth::id();
        $tasks=Task::where('user_id',$id)->whereDate('date','<',$today)->where('status','pending')->get();

        foreach($tasks as $task){
            $task->status='cancelled';
            $task->save();
        }

        $user = Auth::user();

        if ($user->role === 'business') {
            
            $team = $user->teams()->first();
            
            $query = Task::where('assigned_to',$id)->orWhere('user_id',$id);
            
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%");
            });
        }

            $tasks = $query->orderBy('date')->get();

        return view('dashboard.business', compact('tasks','habit'));

        }elseif($user->role === 'individual') {
            $query = Task::where('user_id', $id);
            
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%");
            });
        }

            if ($request->filled('date_filter')) {
                $today = Carbon::today();

            if ($request->date_filter === 'today') {
                $query->whereDate('date', $today);
            } elseif ($request->date_filter === 'this_week') {
                $query->whereBetween('date', [$today, $today->copy()->addDays(7)]);
            }
        }

            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
        }

            $tasks = $query->orderBy('date')->get();

            $today = \Carbon\Carbon::today();
            $tasksToday = Task::whereDate('date', $today)->where('status','pending')->where('user_id',$id)->count();
            $tasksUpcoming = Task::where('status', 'pending')->whereBetween('date', [$today->copy()->addDays(1), $today->copy()->addDays(7)])->where('user_id',$id)->count();
            $tasksOverdue = Task::where('date', '<', $today)->where('status', '!=', 'completed')->where('user_id',$id)->count();
            $completed = Task::where('status', 'completed')->where('user_id',$id)->count();
            $pending = Task::where('status', 'pending')->whereBetween('date', [$today->copy()->addDays(1), $today->copy()->addDays(7)])->where('user_id',$id)->count();

        return view('dashboard.individual', compact('tasks','tasksToday', 'tasksUpcoming', 'tasksOverdue', 'completed', 'pending','habit'));

        }
        else{
        abort(403);
        }
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $user=Auth::user();

        $recurring = $request->recurrence_type !== 'none';

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
        } else {
            $path = null;
        }

        $attachment = $user->role=='business' ? 'jpg,jpeg,png' : 'jpg,jpeg,png,pdf';

        $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'category' => 'required',
            'otherCategory' => 'nullable|string|max:255',
            'recurrence_type' => 'required|in:none,daily,weekly,monthly,yearly',
            'priority' => 'required|in:low,medium,high',
            'attachment' => "file|mimes:$attachment"
        ]);

        $category = $request->category === 'other' ? $request->other_category : $request->category;

        $task=Task::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'notes' => $request->notes,
            'category' => $category,
            'date' => $request->date,
            'time' => $request->time,
            'recurrence_type' => $request->recurrence_type,
            'recurrence_interval' => 1,
            'status' => 'pending',
            'priority' => $request->priority,
            'recurring' => $recurring,
            'attachment' => $path,
            'assigned_to' => $request->assigned_to,
        ]);

        if($task->assignedUser){
            Mail::to($task->assignedUser->email)->send(new TaskAssignedMail($task));
        }

        if ($user->google_token) {
            $googleCalendar = new GoogleCalendarController();
            $googleCalendar->createGoogleEvent($task);
        }

        UserActivityLog::create([
            'user_id' => Auth::id(),
            'action_type' => 'task_created',
            'task_id' => $task->id,
        ]);

        return redirect()->route('tasks.index')->with('success','Task created successfully.');
    }

    public function show(string $id)
    {
        //
    }
  
    public function edit(string $id)
    {
        $task=Task::find($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, string $id)
    {    
        $task = Task::find($id);
        $taskDateTime = Carbon::parse($request->date . ' ' . $request->time);
        $now = Carbon::now();

        $status = $taskDateTime->greaterThan($now) ? 'pending' : $task->status;

        $user=Auth::user();

         if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
        } else {
            $path = $task->attachment;
        }

        $attachment = $user->role=='business' ? 'jpg,jpeg,png' : 'jpg,jpeg,png,pdf';

        $request->validate([  
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'notes' => 'nullable|string',
            'category' => 'required',
            'otherCategory' => 'nullable|string|max:255',
            'recurrence_type' => 'required|in:none,daily,weekly,monthly,yearly',
            'priority' => 'required|in:low,medium,high',
            'attachment' => "file|mimes:$attachment"
        ]);

        $category = $request->category === 'other' ? $request->other_category : $request->category;

        $task->update([
            'title' => $request->title,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'category' => $category,
            'recurrence_type' => $request->recurrence_type,
            'status' => $status,
            'priority' => $request->priority,
            'recurring' => $request->recurrence_type !== 'none',
            'attachment' => $path,
            'assigned_to' => $request->assigned_to,
        ]);

        // if($task->assignedUser){
        //     Mail::to($task->assignedUser->email)->send(new TaskAssignedMail($task));
        // }

        $googleCalendar = new GoogleCalendarController();
        $googleCalendar->updateGoogleEvent($task);

        return redirect()->route('dashboard')->with('success', 'Task updated successfully!');
    }

    public function destroy(string $id)
    {
        $task=Task::find($id);

        $task->delete();

        $googleCalendar = new GoogleCalendarController();
        $googleCalendar->deleteGoogleEvent($task);

        return redirect()->route('dashboard')->with('success', 'Task deleted successfully!');
    }

    public function calendar(){
        $today = now()->toDateString();

        $tasks = Task::where('user_id', Auth::id())
                ->orWhere('assigned_to', Auth::id())
                ->get(['title', 'date', 'time', 'category']);

        return view('calendar', compact('tasks', 'today'));
    }

    public function toggleStatus(Task $task){
        $task->status=$task->status=='pending' ? 'completed' : 'pending';
        $task->save();

        if($task->status=='completed'){
            $user_activity_log=UserActivityLog::where('task_id',$task->id)->first();
            $user_activity_log->action_type="task_completed";
            $user_activity_log->save();
        }else{
            $user_activity_log=UserActivityLog::where('task_id',$task->id)->first();
            $user_activity_log->action_type="pending";
            $user_activity_log->save();
        }

        return back()->with('success','Task status updated!');
    }

    public function recurringTasks(){

        $id=Auth::id();

        $recurringTasks=Task::where('user_id',$id)->whereIn('recurrence_type',['daily','weekly','monthly','yearly'])->get();

        return view('recurringTasks',compact('recurringTasks'));
    }

    public function recurringUpdate(Request $request,string $id){

        $task=Task::find($id);

        $task->update([
            'recurring' => $request->recurring
        ]);

        return redirect()->route('recurring.tasks')->with('success','updated successfully');
    }

    public function analytics(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $days = [];
        $weekCounts = [];
        $statuses = ['completed', 'cancelled', 'pending'];
        $statusCounts = [];
        $memberStats = [];

        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $days[] = $day->format('D');
            $dateString = $day->toDateString();

            if ($user->role === 'business') {
                $team = $user->teams()->first();
                $memberIds = $team ? $team->users->pluck('id')->toArray() : [$userId];

                $count = Task::whereIn('user_id', $memberIds)
                    ->whereDate('date', $dateString)
                    ->count();
            } else {
                $count = Task::where('user_id', $userId)
                    ->whereDate('date', $dateString)
                    ->count();
            }

            $weekCounts[] = $count;
        }

        foreach ($statuses as $status) {
            if ($user->role === 'business') {
                $team = $user->teams()->first();
                $memberIds = $team ? $team->users->pluck('id')->toArray() : [$userId];

                $count = Task::whereIn('user_id', $memberIds)
                    ->whereBetween('date', [$startOfMonth, $endOfMonth])
                    ->where('status', $status)
                    ->count();
            } else {
                $count = Task::where('user_id', $userId)
                    ->whereBetween('date', [$startOfMonth, $endOfMonth])
                    ->where('status', $status)
                    ->count();
            }

            $statusCounts[] = $count;
        }

        if ($user->role === 'business') {
            $team = $user->teams()->first();
            $memberIds = $team ? $team->users->pluck('id')->toArray() : [$userId];

            $appointmentsThisWeek = Task::whereIn('user_id', $memberIds)
                ->whereBetween('date', [
                    $startOfWeek->toDateString(),
                    $startOfWeek->copy()->addDays(6)->toDateString()
                ])
                ->count();

            $appointmentsThisMonth = Task::whereIn('user_id', $memberIds)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->count();
        } else {
            $appointmentsThisWeek = Task::where('user_id', $userId)
                ->whereBetween('date', [
                    $startOfWeek->toDateString(),
                    $startOfWeek->copy()->addDays(6)->toDateString()
                ])
                ->count();

            $appointmentsThisMonth = Task::where('user_id', $userId)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->count();
        }

        if ($user->role === 'business' && isset($team)) {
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

        return view('business.analytics', compact(
            'days',
            'weekCounts',
            'statuses',
            'statusCounts',
            'appointmentsThisWeek',
            'appointmentsThisMonth',
            'memberStats'
        ));
    }
}
