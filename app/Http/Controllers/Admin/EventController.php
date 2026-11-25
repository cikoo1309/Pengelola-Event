<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->withCount('registrations')
            ->withCount([
                'registrations as checked_in_count' => fn ($query) => $query->whereNotNull('checked_in_at'),
            ])
            ->orderBy('starts_at')
            ->get();

        $registrations = Registration::query()->with('event')->latest()->paginate(25);

        return view('admin.dashboard', [
            'events' => $events,
            'registrations' => $registrations,
            'testimonialEvents' => Event::withTrashed()->orderBy('title')->get(),
            'testimonials' => Testimonial::query()
                ->with(['event' => fn ($query) => $query->withTrashed()])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
            'admins' => User::query()->select(['id', 'name', 'email'])->where('role', 'admin')->orderBy('name')->get(),
            'totalRegistrations' => Registration::count(),
            'totalCheckIns' => Registration::whereNotNull('checked_in_at')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Event::create($this->validatedEvent($request));

        return redirect()->route('admin.index')->with('status', 'Event berhasil dibuat.');
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($this->validatedEvent($request));

        return redirect()->route('admin.index')->with('status', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.index')->with('status', 'Event diarsipkan; data peserta tetap tersimpan.');
    }

    public function createScannerLink(Event $event): RedirectResponse
    {
        $token = Str::random(64);
        $event->scanner_token_hash = hash('sha256', $token);
        $event->scanner_enabled = true;
        $event->save();

        return redirect()->route('admin.index')->with([
            'status' => 'Link scanner baru dibuat. Link sebelumnya sudah tidak berlaku.',
            'scannerLink' => route('scanner.show', $token),
        ]);
    }

    public function updateScanner(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'scanner_enabled' => ['required', 'boolean'],
        ]);

        if ($request->boolean('scanner_enabled') && ! $event->scanner_token_hash) {
            return back()->withErrors([
                'scanner_enabled' => 'Buat link scanner terlebih dahulu sebelum mengaktifkannya.',
            ]);
        }

        $event->update(['scanner_enabled' => $validated['scanner_enabled']]);

        return redirect()->route('admin.index')->with('status', 'Status scanner diperbarui.');
    }

    private function validatedEvent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'starts_at' => ['required', 'date'],
            'venue' => ['required', 'string', 'max:255'],
            'registration_open' => ['nullable', 'boolean'],
        ]) + [
            'registration_open' => $request->boolean('registration_open'),
        ];
    }
}
