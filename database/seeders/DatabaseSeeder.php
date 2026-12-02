<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Candidate;
use App\Models\DataPackage;
use App\Models\User;
use App\Models\VotingEvent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gasvote.id'],
            [
                'name' => 'Admin GasVote',
                'username' => 'gasvoteadmin',
                'role' => UserRole::Admin,
                'vote_balance' => 0,
                'phone' => '0811 9008 4421',
                'city' => 'Surabaya, Jawa Timur',
                'email_verified_at' => now(),
                'password' => 'AdminGasVote2026!',
            ],
        );

        foreach (config('gasvote.buy_packages') as $item) {
            DataPackage::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'provider' => $item['provider'],
                    'quota' => $item['quota'],
                    'gb' => $item['gb'],
                    'detail' => $item['detail'],
                    'duration' => '30 hari',
                    'price' => $item['price'],
                    'bonus_votes' => $item['bonus'],
                    'recommended_order' => $item['recommended_order'],
                    'is_active' => true,
                    'is_featured_landing' => in_array($item['slug'], ['10-gb', '25-gb', '50-gb'], true),
                    'is_highlighted' => $item['selected'],
                ],
            );
        }

        foreach (config('gasvote.events') as $index => $eventConfig) {
            $code = sprintf('EVT-%03d', $index + 1);
            $isFinished = $eventConfig['status'] === 'selesai';

            $event = VotingEvent::query()->updateOrCreate(
                ['slug' => $eventConfig['slug']],
                [
                    'code' => $code,
                    'title' => $eventConfig['title'],
                    'description' => $eventConfig['description'],
                    'tagline' => $eventConfig['tagline'],
                    'banner' => $eventConfig['banner'],
                    'status' => $eventConfig['status'],
                    'date_label' => $eventConfig['date'],
                    'starts_at' => $isFinished ? now()->subDays(30) : now()->subDay(),
                    'ends_at' => $isFinished ? now()->subDays(5) : now()->addDays(14)->addHours(8)->addMinutes(32),
                ],
            );

            foreach ($eventConfig['candidates'] as $candidateIndex => $candidateConfig) {
                $number = $candidateConfig['number'] ?? str_pad((string) ($candidateIndex + 1), 2, '0', STR_PAD_LEFT);
                $defaultThemes = ['lavender', 'peach', 'lime'];
                $defaultImages = ['images/candidate-nara.png', 'images/candidate-bima.png', 'images/candidate-citra.png'];

                Candidate::query()->updateOrCreate(
                    [
                        'voting_event_id' => $event->id,
                        'number' => $number,
                    ],
                    [
                        'name' => $candidateConfig['name'],
                        'bio' => $candidateConfig['bio'] ?? 'Kandidat pilihan komunitas GasVote.',
                        'image' => $candidateConfig['image'] ?? $defaultImages[$candidateIndex % 3],
                        'theme' => $candidateConfig['theme'] ?? $defaultThemes[$candidateIndex % 3],
                        'votes_count' => 0,
                    ],
                );
            }
        }
    }
}
