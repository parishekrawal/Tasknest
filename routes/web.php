<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\VendorController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function(){
    Route::get('/dashboard',[TaskController::class, 'index'])->name('dashboard');
    Route::get('/calendar', [TaskController::class, 'calendar'])->name('calendar');
    Route::get('/recurring-tasks', [TaskController::class, 'recurringTasks'])->name('recurring.tasks');
    Route::patch('/recurring-tasks/{task}/update',[TaskController::class,'recurringUpdate'])->name('recurring.update');
    Route::get('/appointments/day/{date}',[AppointmentController::class,'dayView'])->name('appointments.day');
    Route::get('/appointments/week', [AppointmentController::class, 'weekView'])->name('appointments.week');
    Route::get('/business/analytics', [TaskController::class, 'analytics'])->name('business.analytics');
    Route::post('/appointments/{id}/resend-confirmation', [AppointmentController::class, 'resendConfirmation'])->name('appointments.resend');
    Route::get('/payment', [PaymentController::class, 'showForm'])->name('payments.form');
    Route::post('/payment', [PaymentController::class, 'makePayment'])->name('payments.make');
    Route::get('/payments/success', [PaymentController::class, 'success'])->name('payments.success');
    Route::get('/team/members', [TeamController::class, 'members'])->name('team.members');
    Route::post('/team/members/add', [TeamController::class, 'addMember'])->name('team.members.add');
    Route::delete('/team/members/{user}',[TeamController::class,'removeMember'])->name('team.members.remove');
    Route::get('/calendar/google/connect', [GoogleCalendarController::class, 'redirectToGoogle'])->name('google.calendar.connect');
    Route::get('/calendar/google/callback', [GoogleCalendarController::class, 'handleGoogleCallback'])->name('google.calendar.callback');
    Route::get('/calendar/sync', [GoogleCalendarController::class, 'syncCalendar'])->name('calendar.sync');
    Route::post('/chat/start', [ChatController::class, 'startConversation'])->name('chat.start');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/{id}/messages', [ChatController::class, 'fetchMessages'])->name('chat.fetch');
    Route::post('/remind-me', [ReminderController::class, 'store'])->name('remind.me');
    Route::get('/reminders/check', [ReminderController::class, 'check'])->name('reminders.check');
    Route::post('/api/reminders/{id}/mark-sent', function($id){
        \App\Models\Reminder::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['is_sent' => true]);
        return response()->json(['success' => true]);
    });
    Route::resource('vendors',VendorController::class);
    Route::get('/vendors/{vendor}/promote', [VendorController::class, 'promote'])->name('vendors.promote');
    Route::post('/vendors/{vendor}/promote', [VendorController::class, 'promoteStore'])->name('vendors.promote.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('tasks', TaskController::class);
    Route::get('/choose-role', [RoleController::class, 'show'])->name('choose.role');
    Route::post('/choose-role', [RoleController::class, 'store'])->name('choose.role.store');
    Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])->name('tasks.toggleStatus');
});


Route::get('/auth/google/login', [SocialController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/login/callback', [SocialController::class, 'handleGoogleCallback'])->name('google.callback');

require __DIR__.'/auth.php';
