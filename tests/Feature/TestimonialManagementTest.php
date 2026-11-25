<?php

use App\Models\Event;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DemoTestimonialsSeeder;

function createTestimonialEvent(string $title): Event
{
    return Event::create([
        'title' => $title,
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
}

function testimonialAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

test('admin can create update and delete event-specific testimonials', function () {
    $admin = testimonialAdmin();
    $firstEvent = createTestimonialEvent('AI Summit');
    $secondEvent = createTestimonialEvent('Robotics Expo');

    $this->actingAs($admin)->post(route('admin.testimonials.store'), [
        'event_id' => $firstEvent->id,
        'name' => 'Rina Peserta',
        'quote' => 'Materi AI-nya jelas dan langsung bisa dipraktikkan.',
    ])->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil ditambahkan.');

    $testimonial = Testimonial::query()->sole();

    expect($testimonial->event_id)->toBe($firstEvent->id)
        ->and($testimonial->name)->toBe('Rina Peserta')
        ->and($testimonial->is_demo)->toBeFalse();

    $this->put(route('admin.testimonials.update', $testimonial), [
        'event_id' => $secondEvent->id,
        'name' => 'Rina S.',
        'quote' => 'Event robotika membuka banyak ide baru.',
    ])->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil diperbarui.');

    expect($testimonial->fresh()->event_id)->toBe($secondEvent->id)
        ->and($testimonial->fresh()->quote)->toBe('Event robotika membuka banyak ide baru.');

    $this->delete(route('admin.testimonials.destroy', $testimonial->fresh()))
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil dihapus.');

    expect(Testimonial::query()->count())->toBe(0);
});

test('only admins may manage testimonials and invalid events are rejected', function () {
    $event = createTestimonialEvent('AI Summit');
    $attendee = User::factory()->create();

    $this->post(route('admin.testimonials.store'), [
        'event_id' => $event->id,
        'name' => 'Rina Peserta',
        'quote' => 'Materi sangat bermanfaat.',
    ])->assertRedirect(route('login'));

    $this->actingAs($attendee)->post(route('admin.testimonials.store'), [
        'event_id' => $event->id,
        'name' => 'Rina Peserta',
        'quote' => 'Materi sangat bermanfaat.',
    ])->assertForbidden();

    $this->actingAs(testimonialAdmin())->from(route('admin.index'))
        ->post(route('admin.testimonials.store'), [
            'event_id' => 99999,
            'name' => 'Rina Peserta',
            'quote' => 'Materi sangat bermanfaat.',
        ])
        ->assertSessionHasErrors('event_id');

    expect(Testimonial::query()->count())->toBe(0);
});

test('landing page displays real testimonials with their event and accessible loop duplicates', function () {
    $event = createTestimonialEvent('AI Summit');
    $testimonial = Testimonial::create([
        'event_id' => $event->id,
        'name' => 'Rina Peserta',
        'quote' => 'Materi AI disampaikan dengan jelas dan praktis.',
        'is_demo' => true,
    ]);
    $archivedEvent = createTestimonialEvent('Event Arsip');
    Testimonial::create([
        'event_id' => $archivedEvent->id,
        'name' => 'Peserta Lama',
        'quote' => 'Testimoni event yang sudah diarsipkan.',
    ]);
    $archivedEvent->delete();

    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee($testimonial->quote)
        ->assertSee($event->title)
        ->assertSee('CONTOH')
        ->assertSee('aria-hidden="true"', false)
        ->assertSee('testimonial-track--reverse', false)
        ->assertSee('testimonial-static-list', false)
        ->assertDontSee('Testimoni event yang sudah diarsipkan.');

    expect(substr_count($response->getContent(), $testimonial->quote))->toBe(5);
});

test('participant navigation links to all landing sections when testimonials are empty', function () {
    $home = route('home');

    $this->get($home)
        ->assertOk()
        ->assertSee('href="'.$home.'#testimoni"', false)
        ->assertSee('href="'.$home.'#faq"', false)
        ->assertSee('href="'.$home.'#support-contact"', false)
        ->assertSee('id="testimoni"', false)
        ->assertSee('id="faq"', false)
        ->assertSee('data-faq-journey', false)
        ->assertSee('id="faq-journey-line"', false)
        ->assertSee('id="journey-path-base"', false)
        ->assertSee('id="journey-path"', false)
        ->assertSee('id="support-contact"', false)
        ->assertSee('Belum ada testimoni untuk ditampilkan.');
});

test('demo seeder creates two clearly labeled event-specific examples without duplicates', function () {
    $firstEvent = createTestimonialEvent('AI Summit');
    $secondEvent = createTestimonialEvent('Robotics Expo');

    $this->seed(DemoTestimonialsSeeder::class);
    $this->seed(DemoTestimonialsSeeder::class);

    $testimonials = Testimonial::query()->orderBy('event_id')->get();

    expect($testimonials)->toHaveCount(4)
        ->and($testimonials->every(fn (Testimonial $testimonial) => $testimonial->is_demo))->toBeTrue()
        ->and($testimonials->where('event_id', $firstEvent->id))->toHaveCount(2)
        ->and($testimonials->where('event_id', $secondEvent->id))->toHaveCount(2)
        ->and($testimonials->firstWhere('event_id', $firstEvent->id)->quote)->toContain($firstEvent->title)
        ->and($testimonials->firstWhere('event_id', $secondEvent->id)->quote)->toContain($secondEvent->title);
});
