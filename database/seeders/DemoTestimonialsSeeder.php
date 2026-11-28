<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DemoTestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::query()->where('is_demo', true)->delete();

        foreach ([
            [
                'name' => 'Alya',
                'quote' => 'Berkat website ini, saya mudah mengetahui info seminar AI terbaru tanpa harus mencari ke banyak tempat.',
            ],
            [
                'name' => 'Rizky',
                'quote' => 'Informasi jadwal dan lokasi seminar ditampilkan dengan jelas, jadi saya lebih mudah merencanakan kehadiran.',
            ],
            [
                'name' => 'Nadia',
                'quote' => 'Proses pendaftaran terasa praktis dan tiket QR langsung dikirim ke email.',
            ],
        ] as $example) {
            Testimonial::query()->create($example + [
                'event_id' => null,
                'is_demo' => true,
            ]);
        }
    }
}
