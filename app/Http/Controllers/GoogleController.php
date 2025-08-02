<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Gmail;
use Google_Service_Tasks;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'https://www.googleapis.com/auth/userinfo.email',
                'https://www.googleapis.com/auth/userinfo.profile',
                'https://www.googleapis.com/auth/calendar.readonly',
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/tasks.readonly'
            ])
            ->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::updateOrCreate([
                'google_id' => $googleUser->getId(),
            ], [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
                'google_access_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken,
                'google_token_expires_at' => $googleUser->expiresIn ? now()->addSeconds($googleUser->expiresIn) : null,
            ]);

            Auth::login($user);

            return redirect()->route('dashboard');
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }

    /**
     * Get Google Client instance
     */
    private function getGoogleClient()
    {
        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setScopes([
            'https://www.googleapis.com/auth/calendar.readonly',
            'https://www.googleapis.com/auth/gmail.readonly',
            'https://www.googleapis.com/auth/tasks.readonly'
        ]);

        $user = Auth::user();
        if ($user && $user->hasValidGoogleToken()) {
            $client->setAccessToken($user->google_access_token);
            
            // Refresh token if expired
            if ($client->isAccessTokenExpired()) {
                if ($user->google_refresh_token) {
                    $client->refreshToken($user->google_refresh_token);
                    $newToken = $client->getAccessToken();
                    
                    $user->update([
                        'google_access_token' => $newToken['access_token'],
                        'google_token_expires_at' => now()->addSeconds($newToken['expires_in']),
                    ]);
                }
            }
        }

        return $client;
    }

    /**
     * Display calendar events
     */
    public function calendar()
    {
        try {
            $client = $this->getGoogleClient();
            $service = new Google_Service_Calendar($client);

            $calendarId = 'primary';
            $optParams = [
                'maxResults' => 10,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => date('c'),
            ];

            $results = $service->events->listEvents($calendarId, $optParams);
            $events = $results->getItems();

            return view('google.calendar', compact('events'));
        } catch (Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Failed to fetch calendar events: ' . $e->getMessage());
        }
    }

    /**
     * Display Gmail messages
     */
    public function gmail()
    {
        try {
            $client = $this->getGoogleClient();
            $service = new Google_Service_Gmail($client);

            $optParams = [
                'maxResults' => 10,
                'labelIds' => 'INBOX',
            ];

            $results = $service->users_messages->listUsersMessages('me', $optParams);
            $messages = [];

            foreach ($results->getMessages() as $message) {
                $msg = $service->users_messages->get('me', $message->getId());
                $headers = $msg->getPayload()->getHeaders();
                
                $subject = '';
                $from = '';
                $date = '';
                
                foreach ($headers as $header) {
                    if ($header->getName() == 'Subject') {
                        $subject = $header->getValue();
                    }
                    if ($header->getName() == 'From') {
                        $from = $header->getValue();
                    }
                    if ($header->getName() == 'Date') {
                        $date = $header->getValue();
                    }
                }

                $messages[] = [
                    'id' => $message->getId(),
                    'subject' => $subject,
                    'from' => $from,
                    'date' => $date,
                    'snippet' => $msg->getSnippet(),
                ];
            }

            return view('google.gmail', compact('messages'));
        } catch (Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Failed to fetch Gmail messages: ' . $e->getMessage());
        }
    }

    /**
     * Display Google Tasks
     */
    public function tasks()
    {
        try {
            $client = $this->getGoogleClient();
            $service = new Google_Service_Tasks($client);

            // Get task lists
            $taskLists = $service->tasklists->listTasklists();
            $allTasks = [];

            foreach ($taskLists->getItems() as $taskList) {
                $tasks = $service->tasks->listTasks($taskList->getId());
                
                foreach ($tasks->getItems() as $task) {
                    $allTasks[] = [
                        'id' => $task->getId(),
                        'title' => $task->getTitle(),
                        'notes' => $task->getNotes(),
                        'due' => $task->getDue(),
                        'completed' => $task->getCompleted(),
                        'list_title' => $taskList->getTitle(),
                    ];
                }
            }

            // Sort by due date (incomplete tasks first)
            usort($allTasks, function($a, $b) {
                if ($a['completed'] && !$b['completed']) return 1;
                if (!$a['completed'] && $b['completed']) return -1;
                if ($a['due'] && $b['due']) {
                    return strtotime($a['due']) - strtotime($b['due']);
                }
                return 0;
            });

            return view('google.tasks', compact('allTasks'));
        } catch (Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Failed to fetch tasks: ' . $e->getMessage());
        }
    }
}
