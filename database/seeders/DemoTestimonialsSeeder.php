<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DemoTestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Event::query()->orderBy('id')->get() as $event) {
            foreach ([
                [
                    'name' => 'Contoh Peserta A',
                    'quote' => "Contoh: Sesi {$event->title} memberi wawasan baru dan materinya mudah diikuti.",
                ],
                [
                    'name' => 'Contoh Peserta B',
                    'quote' => "Contoh: Diskusi di {$event->title} memberi ide yang menarik untuk dikembangkan.",
                ],
            ] as $example) {
                Testimonial::query()->firstOrCreate(
                    [
                        'event_id' => $event->id,
                        'name' => $example['name'],
                        'is_demo' => true,
                    ],
                    ['quote' => $example['quote']],
                );
            }
        }
    }
}
