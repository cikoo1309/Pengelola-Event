<?php

use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DemoTestimonialsSeeder;

function testimonialAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

test('admin can create update and delete website testimonials without selecting an event', function () {
    $admin = testimonialAdmin();

    $this->actingAs($admin)->post(route('admin.testimonials.store'), [
        'name' => 'Rina',
        'quote' => 'Berkat website ini, saya mudah mengetahui info seminar AI terbaru.',
    ])->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil ditambahkan.');

    $testimonial = Testimonial::query()->sole();

    expect($testimonial->event_id)->toBeNull()
        ->and($testimonial->name)->toBe('Rina')
        ->and($testimonial->is_demo)->toBeFalse();

    $this->put(route('admin.testimonials.update', $testimonial), [
        'name' => 'Rina S.',
        'quote' => 'Informasi jadwal seminar di website ini tersusun dengan jelas.',
    ])->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil diperbarui.');

    expect($testimonial->fresh()->event_id)->toBeNull()
        ->and($testimonial->fresh()->quote)->toBe('Informasi jadwal seminar di website ini tersusun dengan jelas.');

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Kelola testimoni website')
        ->assertSee('Hal positif dari website')
        ->assertDontSee('name="event_id"', false);

    $this->delete(route('admin.testimonials.destroy', $testimonial->fresh()))
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', 'Testimoni berhasil dihapus.');

    expect(Testimonial::query()->count())->toBe(0);
});

test('only admins may manage testimonials and testimonial content is required', function () {
    $attendee = User::factory()->create();

    $this->post(route('admin.testimonials.store'), [
        'name' => 'Rina',
        'quote' => 'Website ini bermanfaat.',
    ])->assertRedirect(route('login'));

    $this->actingAs($attendee)->post(route('admin.testimonials.store'), [
        'name' => 'Rina',
        'quote' => 'Website ini bermanfaat.',
    ])->assertForbidden();

    $this->actingAs(testimonialAdmin())->from(route('admin.index'))
        ->post(route('admin.testimonials.store'), [
            'name' => 'Rina',
            'quote' => '',
        ])
        ->assertSessionHasErrors('quote');

    expect(Testimonial::query()->count())->toBe(0);
});

test('admin can bulk delete selected testimonials without deleting the others', function () {
    $admin = testimonialAdmin();
    $firstTestimonial = Testimonial::create([
        'name' => 'Rina Peserta',
        'quote' => 'Website ini memudahkan mencari informasi seminar.',
    ]);
    $secondTestimonial = Testimonial::create([
        'name' => 'Budi Peserta',
        'quote' => 'Pendaftaran seminar terasa cepat dan praktis.',
    ]);
    $unselectedTestimonial = Testimonial::create([
        'name' => 'Dina Peserta',
        'quote' => 'Saya mudah menemukan jadwal seminar terbaru.',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Pilih semua testimoni')
        ->assertSee('name="testimonial_ids[]"', false);

    $this->delete(route('admin.testimonials.bulk-destroy'), [
        'testimonial_ids' => [$firstTestimonial->id, $secondTestimonial->id],
    ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', '2 testimoni berhasil dihapus.');

    $this->assertModelMissing($firstTestimonial);
    $this->assertModelMissing($secondTestimonial);
    $this->assertModelExists($unselectedTestimonial);
});

test('bulk testimonial deletion requires an admin and a valid selection', function () {
    $testimonial = Testimonial::create([
        'name' => 'Rina Peserta',
        'quote' => 'Website ini membantu saya menemukan seminar.',
    ]);

    $this->delete(route('admin.testimonials.bulk-destroy'), ['testimonial_ids' => []])
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->delete(route('admin.testimonials.bulk-destroy'), [
            'testimonial_ids' => [$testimonial->id],
        ])
        ->assertForbidden();

    $this->actingAs(testimonialAdmin())
        ->from(route('admin.index'))
        ->delete(route('admin.testimonials.bulk-destroy'), ['testimonial_ids' => []])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('testimonial_ids');

    $this->actingAs(testimonialAdmin())
        ->from(route('admin.index'))
        ->delete(route('admin.testimonials.bulk-destroy'), ['testimonial_ids' => [$testimonial->id, 99999]])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('testimonial_ids.1');

    $this->assertModelExists($testimonial);
});

test('landing page displays website testimonials and accessible loop duplicates', function () {
    $testimonial = Testimonial::create([
        'name' => 'Rina',
        'quote' => 'Berkat website ini, saya mudah mengetahui info seminar AI terbaru.',
        'is_demo' => true,
    ]);
    $secondTestimonial = Testimonial::create([
        'name' => 'Budi',
        'quote' => 'Pendaftaran seminar di website ini mudah dan praktis.',
    ]);

    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee('AI</span>VENT', false)
        ->assertSee('images/aivent3.png')
        ->assertSee($testimonial->quote)
        ->assertSee($secondTestimonial->quote)
        ->assertSee('Apa kata pengguna tentang website ini?')
        ->assertSee('Pengguna website')
        ->assertSee('CONTOH')
        ->assertSee('aria-hidden="true"', false)
        ->assertSee('testimonial-track--reverse', false)
        ->assertSee('testimonial-static-list', false);

    expect(substr_count($response->getContent(), $testimonial->quote))->toBe(5)
        ->and(substr_count($response->getContent(), $secondTestimonial->quote))->toBe(5);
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
        ->assertSee('Belum ada testimoni pengguna untuk ditampilkan.');
});

test('demo seeder creates three clearly labeled website examples without duplicates', function () {
    $this->seed(DemoTestimonialsSeeder::class);
    $this->seed(DemoTestimonialsSeeder::class);

    $testimonials = Testimonial::query()->orderBy('name')->get();

    expect($testimonials)->toHaveCount(3)
        ->and($testimonials->every(fn (Testimonial $testimonial) => $testimonial->is_demo))->toBeTrue()
        ->and($testimonials->every(fn (Testimonial $testimonial) => $testimonial->event_id === null))->toBeTrue()
        ->and($testimonials->pluck('quote')->implode(' '))->toContain('info seminar AI terbaru')
        ->and($testimonials->pluck('quote')->implode(' '))->toContain('pendaftaran terasa praktis');
});
