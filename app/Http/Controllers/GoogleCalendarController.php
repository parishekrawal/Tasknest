<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Task;

class GoogleCalendarController extends Controller
{
    public function redirectToGoogle()
    {
        $client= new Client();
        $client->setClientId(config('services.google_calendar.client_id'));
        $client->setClientSecret(config('services.google_calendar.client_secret'));
        $client->setRedirectUri(config('services.google_calendar.redirect'));
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType('offline');

        return redirect($client->createAuthUrl());
    }

    public function handleGoogleCallback()
    {
        $client = new Client();
        $client->setClientId(config('services.google_calendar.client_id'));
        $client->setClientSecret(config('services.google_calendar.client_secret'));
        $client->setRedirectUri(config('services.google_calendar.redirect'));
    
        $code = request('code');
        $token = $client->fetchAccessTokenWithAuthCode($code);

        Auth::user()->update(['google_token' => json_encode($token)]);

        return redirect('/calendar/sync')->with('success', 'Google Calendar connected!');
    }

    public function syncCalendar()
    {
        $client = new Client();
        $client->setAccessToken(json_decode(Auth::user()->google_token, true));

        $service = new Calendar($client);
        $calendarId = 'primary';
        $events = $service->events->listEvents($calendarId);

        foreach ($events->getItems() as $event) {
           
        }

        return view('calendar.sync', compact('events'));
    }

    private function getGoogleClient()
    {
        $client = new Client();
        $client->setClientId(config('services.google_calendar.client_id'));
        $client->setClientSecret(config('services.google_calendar.client_secret'));
        $client->setRedirectUri(config('services.google_calendar.redirect'));
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType('offline');

        if (Auth::user()->google_token) {
            $client->setAccessToken(json_decode(Auth::user()->google_token, true));
        }

        return $client;
    }

    public function createGoogleEvent(Task $task)
    {
        try {
            $client = $this->getGoogleClient();
            $service = new Calendar($client);

            $startDateTime = Carbon::parse("{$task->date} {$task->time}");
            $endDateTime = $startDateTime->copy()->addHour();

            $start = new EventDateTime();
            $start->setDateTime($startDateTime->toRfc3339String());
            $start->setTimeZone(config('app.timezone'));

            $end = new EventDateTime();
            $end->setDateTime($endDateTime->toRfc3339String());
            $end->setTimeZone(config('app.timezone'));

            $event = new Event([
                'summary' => $task->title,
                'description' => $task->notes ?? '',
            ]);

            $event->setStart($start);
            $event->setEnd($end);

            $calendarId = 'primary';
            $createdEvent = $service->events->insert($calendarId, $event);

            $task->update(['google_event_id' => $createdEvent->id]);
        } catch (\Exception $e) {
            Log::error('Failed to create Google event: ' . $e->getMessage());
        }
    }

    public function updateGoogleEvent(Task $task)
    {
        try {
            if (!$task->google_event_id) {
                return;
            }

            $client = $this->getGoogleClient();
            $service = new Calendar($client);
            $calendarId = 'primary';

            $event = $service->events->get($calendarId, $task->google_event_id);

            $startDateTime = Carbon::parse("{$task->date} {$task->time}");
            $endDateTime = $startDateTime->copy()->addHour();

            $start = new EventDateTime();
            $start->setDateTime($startDateTime->toRfc3339String());
            $start->setTimeZone(config('app.timezone'));

            $end = new EventDateTime();
            $end->setDateTime($endDateTime->toRfc3339String());
            $end->setTimeZone(config('app.timezone'));

            $event->setSummary($task->title);
            $event->setDescription($task->notes ?? '');
            $event->setStart($start);
            $event->setEnd($end);

            $service->events->update($calendarId, $event->getId(), $event);
        } catch (\Exception $e) {
            Log::error('Failed to update Google event: ' . $e->getMessage());
        }
    }

    public function deleteGoogleEvent(Task $task)
    {
        try {
            if (!$task->google_event_id) {
                return;
            }

            $client = $this->getGoogleClient();
            $service = new Calendar($client);
            $calendarId = 'primary';

            $service->events->delete($calendarId, $task->google_event_id);
        } catch (\Exception $e) {
            Log::error('Failed to delete Google event: ' . $e->getMessage());
        }
    }
}