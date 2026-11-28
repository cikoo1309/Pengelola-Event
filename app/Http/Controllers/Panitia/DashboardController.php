<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->withCount('registrations')
            ->withCount([
                'registrations as checked_in_count' => fn ($query) => $query->whereNotNull('checked_in_at'),
            ])
            ->orderBy('starts_at')
            ->get();

        $search = trim((string) $request->query('q', ''));
        $eventId = $request->integer('event_id');

        $registrations = Registration::query()
            ->with('event')
            ->when($eventId > 0, fn ($query) => $query->where('event_id', $eventId))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('manual_code', 'like', $like);
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('panitia.dashboard', [
            'events' => $events,
            'registrations' => $registrations,
            'totalRegistrations' => Registration::count(),
            'totalCheckIns' => Registration::whereNotNull('checked_in_at')->count(),
            'participantSearch' => $search,
            'participantEventId' => $eventId,
        ]);
    }
}
