<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class EventController extends Controller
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

        return view('admin.dashboard', [
            'events' => $events,
            'registrations' => $registrations,
            'testimonials' => Testimonial::query()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
            'admins' => User::query()->select(['id', 'name', 'email'])->where('role', 'admin')->orderBy('name')->get(),
            'panitiaUsers' => User::query()->select(['id', 'name', 'username'])->where('role', 'panitia')->orderBy('name')->get(),
            'totalRegistrations' => Registration::count(),
            'totalCheckIns' => Registration::whereNotNull('checked_in_at')->count(),
            'participantSearch' => $search,
            'participantEventId' => $eventId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedEvent($request);
        $image = $validated['image'] ?? null;
        unset($validated['image'], $validated['remove_image']);

        $storedImagePath = null;
        $eventSaved = false;

        try {
            DB::transaction(function () use ($image, $validated, &$storedImagePath): void {
                if ($image instanceof UploadedFile) {
                    $storedImagePath = $this->storeEventImage($image);
                    $validated['image_path'] = $storedImagePath;
                }

                Event::create($validated);
            });

            $eventSaved = true;
        } finally {
            if (! $eventSaved && $storedImagePath !== null) {
                $this->deleteEventImage($storedImagePath);
            }
        }

        return redirect()->route('admin.index')->with('status', 'Event berhasil dibuat.');
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validatedEvent($request);
        $image = $validated['image'] ?? null;
        $removeImage = (bool) ($validated['remove_image'] ?? false);
        unset($validated['image'], $validated['remove_image']);

        $previousImagePath = $event->image_path;
        $storedImagePath = null;
        $eventSaved = false;

        try {
            DB::transaction(function () use ($event, $image, $removeImage, $validated, &$storedImagePath): void {
                if ($image instanceof UploadedFile) {
                    $storedImagePath = $this->storeEventImage($image);
                    $validated['image_path'] = $storedImagePath;
                } elseif ($removeImage) {
                    $validated['image_path'] = null;
                }

                $event->update($validated);
            });

            $eventSaved = true;
        } finally {
            if (! $eventSaved && $storedImagePath !== null) {
                $this->deleteEventImage($storedImagePath);
            }
        }

        if ($previousImagePath !== null && ($image instanceof UploadedFile || $removeImage)) {
            $this->deleteEventImage($previousImagePath, $event->id);
        }

        return redirect()->route('admin.index')->with('status', 'Event berhasil diperbarui.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'delete_registrations' => ['sometimes', 'boolean'],
        ]);

        $deleteRegistrations = (bool) ($validated['delete_registrations'] ?? false);

        DB::transaction(function () use ($deleteRegistrations, $event): void {
            if ($deleteRegistrations) {
                $event->registrations()->delete();
            }

            $event->delete();
        });

        return redirect()->route('admin.index')->with(
            'status',
            $deleteRegistrations
                ? 'Event dihapus dari daftar aktif beserta seluruh data peserta. Testimoni tetap disimpan.'
                : 'Event dihapus dari daftar aktif. Data peserta dan testimoni tetap disimpan.',
        );
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_ids' => ['required', 'array', 'min:1'],
            'event_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('events', 'id')->whereNull('deleted_at'),
            ],
            'delete_registrations' => ['sometimes', 'boolean'],
        ]);

        $eventIds = $validated['event_ids'];
        $deleteRegistrations = (bool) ($validated['delete_registrations'] ?? false);
        $deletedCount = DB::transaction(function () use ($deleteRegistrations, $eventIds): int {
            $events = Event::query()->whereKey($eventIds)->get();

            if ($deleteRegistrations) {
                Registration::query()->whereIn('event_id', $events->modelKeys())->delete();
            }

            foreach ($events as $event) {
                $event->delete();
            }

            return $events->count();
        });

        return redirect()->route('admin.index')->with(
            'status',
            $deleteRegistrations
                ? "{$deletedCount} event dihapus dari daftar aktif beserta data pesertanya. Testimoni tetap disimpan."
                : "{$deletedCount} event dihapus dari daftar aktif. Data peserta dan testimoni tetap disimpan.",
        );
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=5000,max_height=5000'],
            'remove_image' => ['sometimes', 'boolean'],
            'starts_at' => ['required', 'date'],
            'venue' => ['required', 'string', 'max:255'],
            'registration_open' => ['nullable', 'boolean'],
        ]) + [
            'registration_open' => $request->boolean('registration_open'),
        ];
    }

    private function storeEventImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('events', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Unable to store the uploaded event image.');
        }

        return $path;
    }

    private function deleteEventImage(string $path, ?int $eventId = null): void
    {
        if (! Storage::disk('public')->delete($path)) {
            Log::warning('Unable to delete an event image from public storage.', [
                'event_id' => $eventId,
                'image_path' => $path,
            ]);
        }
    }
}
