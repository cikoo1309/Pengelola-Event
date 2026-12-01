<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function eventImageUpload(): UploadedFile
{
    $imageContents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC', true);

    if ($imageContents === false) {
        throw new RuntimeException('Invalid test image fixture.');
    }

    return UploadedFile::fake()->createWithContent('seminar-ai.png', $imageContents);
}

function adminAccount(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

function adminEvent(): Event
{
    return Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
}

test('only admin accounts can access event management', function () {
    $this->get(route('admin.index'))->assertRedirect(route('login'));

    $attendee = User::factory()->create();
    $this->actingAs($attendee)->get(route('admin.index'))->assertForbidden();

    $this->actingAs(adminAccount())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertDontSee('Rata-rata rating survei')
        ->assertDontSee('>Survei</th>', false);
});

test('admin can create update and delete events without deleting attendee records by default', function () {
    $admin = adminAccount();

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Event Baru',
        'starts_at' => now()->addMonths(2)->format('Y-m-d H:i:s'),
        'venue' => 'Bandung',
        'description' => 'Deskripsi',
        'registration_open' => '1',
    ])->assertRedirect(route('admin.index'));

    $event = Event::query()->where('title', 'Event Baru')->sole();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Peserta',
        'email' => 'peserta@example.com',
        'ticket_token_hash' => hash('sha256', 'secret-ticket'),
        'certificate_number' => 'CERT12345678',
    ])->save();

    $this->put(route('admin.events.update', $event), [
        'title' => 'Nama Diubah',
        'starts_at' => now()->addMonths(3)->format('Y-m-d H:i:s'),
        'venue' => 'Surabaya',
        'registration_open' => '0',
    ])->assertRedirect(route('admin.index'));

    expect($event->fresh()->title)->toBe('Nama Diubah')
        ->and($event->fresh()->registration_open)->toBeFalse();

    $this->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Hapus event')
        ->assertSee('Pilih semua event')
        ->assertSee('name="event_ids[]"', false)
        ->assertSee('name="delete_registrations"', false);

    $this->delete(route('admin.events.destroy', $event))
        ->assertRedirect(route('admin.index'));

    expect(Event::withTrashed()->findOrFail($event->id)->trashed())->toBeTrue()
        ->and(Registration::count())->toBe(1);
});

test('admin can upload an event photo that is displayed blended into its public card', function () {
    Storage::fake('public');
    $admin = adminAccount();

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Foto event')
        ->assertSee('enctype="multipart/form-data"', false);

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Event Dengan Foto',
        'starts_at' => now()->addMonths(2)->format('Y-m-d H:i:s'),
        'venue' => 'Bandung',
        'description' => 'Event dengan foto seminar.',
        'registration_open' => '1',
        'image' => eventImageUpload(),
    ])->assertRedirect(route('admin.index'));

    $event = Event::query()->where('title', 'Event Dengan Foto')->sole();
    $imageUrl = Storage::disk('public')->url($event->image_path);

    expect($event->image_path)->toStartWith('events/');
    Storage::disk('public')->assertExists($event->image_path);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($imageUrl, false)
        ->assertSee('mix-blend-screen', false)
        ->assertSee('Event Dengan Foto');
});

test('admin can replace or remove an event photo', function () {
    Storage::fake('public');
    $admin = adminAccount();

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Event Foto',
        'starts_at' => now()->addMonths(2)->format('Y-m-d H:i:s'),
        'venue' => 'Jakarta',
        'registration_open' => '1',
        'image' => eventImageUpload(),
    ])->assertRedirect(route('admin.index'));

    $event = Event::query()->where('title', 'Event Foto')->sole();
    $originalImagePath = $event->image_path;

    $this->put(route('admin.events.update', $event), [
        'title' => $event->title,
        'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
        'venue' => $event->venue,
        'registration_open' => '1',
        'image' => eventImageUpload(),
    ])->assertRedirect(route('admin.index'));

    $replacementImagePath = $event->fresh()->image_path;

    expect($replacementImagePath)->not->toBe($originalImagePath);
    Storage::disk('public')->assertMissing($originalImagePath);
    Storage::disk('public')->assertExists($replacementImagePath);

    $this->put(route('admin.events.update', $event), [
        'title' => $event->title,
        'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
        'venue' => $event->venue,
        'registration_open' => '1',
        'remove_image' => '1',
    ])->assertRedirect(route('admin.index'));

    expect($event->fresh()->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($replacementImagePath);
});

test('event photo upload rejects non-image files without creating an event', function () {
    Storage::fake('public');
    $admin = adminAccount();

    $this->actingAs($admin)
        ->from(route('admin.index'))
        ->post(route('admin.events.store'), [
            'title' => 'Event Tidak Valid',
            'starts_at' => now()->addMonths(2)->format('Y-m-d H:i:s'),
            'venue' => 'Jakarta',
            'registration_open' => '1',
            'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('image');

    expect(Event::query()->where('title', 'Event Tidak Valid')->exists())->toBeFalse();
    Storage::disk('public')->assertDirectoryEmpty('events');
});

test('admin can delete all event participants while preserving testimonials', function () {
    $admin = adminAccount();
    $event = adminEvent();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Peserta Event',
        'email' => 'peserta-event@example.com',
        'ticket_token_hash' => hash('sha256', 'event-ticket'),
        'certificate_number' => 'EVENTDEL0001',
    ])->save();
    $testimonial = Testimonial::create([
        'name' => 'Peserta Testimoni',
        'quote' => 'Website ini memudahkan saya mencari informasi seminar.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.events.destroy', $event), ['delete_registrations' => '1'])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Event dihapus dari daftar aktif beserta seluruh data peserta. Testimoni tetap disimpan.');

    $this->assertModelMissing($registration);
    $this->assertModelExists($testimonial);
    expect(Event::withTrashed()->findOrFail($event->id)->trashed())->toBeTrue()
        ->and($testimonial->fresh()->event_id)->toBeNull();
});

test('admin can bulk delete selected events while preserving their participants and testimonials', function () {
    $admin = adminAccount();
    $firstEvent = adminEvent();
    $secondEvent = Event::create([
        'title' => 'Event Kedua',
        'starts_at' => now()->addMonths(2),
        'venue' => 'Bandung',
        'registration_open' => true,
    ]);
    $unselectedEvent = Event::create([
        'title' => 'Event Tidak Dipilih',
        'starts_at' => now()->addMonths(3),
        'venue' => 'Surabaya',
        'registration_open' => true,
    ]);
    $registration = new Registration;
    $registration->event()->associate($firstEvent);
    $registration->forceFill([
        'name' => 'Peserta Bulk',
        'email' => 'peserta-bulk@example.com',
        'ticket_token_hash' => hash('sha256', 'bulk-ticket'),
        'certificate_number' => 'BULK00000001',
    ])->save();
    $testimonial = Testimonial::create([
        'name' => 'Peserta Testimoni',
        'quote' => 'Website ini membantu saya menemukan seminar yang menarik.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.events.bulk-destroy'), [
            'event_ids' => [$firstEvent->id, $secondEvent->id],
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', '2 event dihapus dari daftar aktif. Data peserta dan testimoni tetap disimpan.');

    expect(Event::withTrashed()->findOrFail($firstEvent->id)->trashed())->toBeTrue()
        ->and(Event::withTrashed()->findOrFail($secondEvent->id)->trashed())->toBeTrue()
        ->and($unselectedEvent->fresh())->not->toBeNull();
    $this->assertModelExists($registration);
    $this->assertModelExists($testimonial);
});

test('admin can choose to remove participants when bulk deleting events', function () {
    $admin = adminAccount();
    $event = adminEvent();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Peserta Event',
        'email' => 'peserta-bulk-event@example.com',
        'ticket_token_hash' => hash('sha256', 'bulk-delete-ticket'),
        'certificate_number' => 'BULKDEL00001',
    ])->save();
    $testimonial = Testimonial::create([
        'name' => 'Peserta Testimoni',
        'quote' => 'Pendaftaran seminar melalui website ini terasa praktis.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.events.bulk-destroy'), [
            'event_ids' => [$event->id],
            'delete_registrations' => '1',
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', '1 event dihapus dari daftar aktif beserta data pesertanya. Testimoni tetap disimpan.');

    $this->assertModelMissing($registration);
    $this->assertModelExists($testimonial);
});

test('bulk event deletion requires an admin and a valid selection', function () {
    $event = adminEvent();

    $this->delete(route('admin.events.bulk-destroy'), ['event_ids' => []])
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->delete(route('admin.events.bulk-destroy'), ['event_ids' => [$event->id]])
        ->assertForbidden();

    $this->actingAs(adminAccount())
        ->from(route('admin.index'))
        ->delete(route('admin.events.bulk-destroy'), ['event_ids' => []])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('event_ids');

    $this->actingAs(adminAccount())
        ->from(route('admin.index'))
        ->delete(route('admin.events.bulk-destroy'), ['event_ids' => [$event->id, 99999]])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('event_ids.1');

    $this->assertModelExists($event);
});

test('scanner links are secret hashed revocable and disabled on demand', function () {
    $admin = adminAccount();
    $event = adminEvent();

    $this->actingAs($admin)
        ->post(route('admin.events.scanner-link', $event))
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('scannerLink');

    $firstLink = session('scannerLink');
    $firstToken = basename((string) parse_url($firstLink, PHP_URL_PATH));

    expect($event->fresh()->scanner_token_hash)->toBe(hash('sha256', $firstToken));

    $this->get(route('scanner.show', $firstToken))->assertOk();

    $this->post(route('admin.events.scanner-link', $event))->assertRedirect(route('admin.index'));
    $secondToken = basename((string) parse_url((string) session('scannerLink'), PHP_URL_PATH));

    $this->get(route('scanner.show', $firstToken))->assertNotFound();
    $this->get(route('scanner.show', $secondToken))->assertOk();

    $this->patch(route('admin.events.scanner', $event), ['scanner_enabled' => '0'])
        ->assertRedirect(route('admin.index'));
    $this->get(route('scanner.show', $secondToken))->assertNotFound();
});
