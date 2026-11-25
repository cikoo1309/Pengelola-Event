<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $name = (string) config('admin.name');
        $email = (string) config('admin.email');
        $password = (string) config('admin.password');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password) < 12) {
            throw new RuntimeException('Set ADMIN_NAME, ADMIN_EMAIL, and an ADMIN_PASSWORD of at least 12 characters in .env before running db:seed.');
        }

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->role = 'admin';
        $admin->password = Hash::make($password);
        $admin->save();

        $events = [
            [
                'title' => 'Production-Ready RAG & Enterprise LLM',
                'description' => 'Optimasi vector database, strategi chunking, hybrid search, dan mitigasi halusinasi model bahasa.',
                'starts_at' => '2026-12-12 09:00:00',
                'venue' => 'Auditorium Tech Hub, Jakarta',
            ],
            [
                'title' => 'Multi-Agent Workflows & Tool Calling',
                'description' => 'Orkestrasi agen AI otonom untuk mengerjakan alur kerja kompleks secara kolaboratif.',
                'starts_at' => '2026-12-19 13:00:00',
                'venue' => 'Innovation Hall, Bandung',
            ],
            [
                'title' => 'Real-Time Computer Vision on Edge',
                'description' => 'Kuantisasi model visi komputer dan deployment inferensi latensi rendah di perangkat edge.',
                'starts_at' => '2026-12-26 09:30:00',
                'venue' => 'Digital Park Convention, Surabaya',
            ],
        ];

        foreach ($events as $event) {
            Event::query()->firstOrCreate(
                ['title' => $event['title']],
                $event + ['registration_open' => true],
            );
        }

        $this->call(DemoTestimonialsSeeder::class);
    }
}
