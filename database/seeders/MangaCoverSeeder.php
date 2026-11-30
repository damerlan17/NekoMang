<?php

namespace Database\Seeders;

use App\Models\Manga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MangaCoverSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $covers = [
            'attack-on-titan' => [
                'source' => '100023311427b0.webp',
                'destination' => 'covers/attack-on-titan.webp',
            ],

            'one-piece' => [
                'source' => 'Onepiece.webp',
                'destination' => 'covers/one-piece.webp',
            ],
        ];

        foreach ($covers as $slug => $cover) {

            $manga = Manga::query()
                ->where('slug', $slug)
                ->first();

            if (!$manga || $manga->cover) {
                continue;
            }

            $source = public_path(
                'nekomang/img/' . $cover['source']
            );

            if (!is_file($source)) {
                $this->command?->warn(
                    "Cover source not found: {$source}"
                );

                continue;
            }

            $saved = Storage::disk('public')->put(
                $cover['destination'],
                file_get_contents($source)
            );

            if (!$saved) {
                $this->command?->warn(
                    "Unable to save cover: {$slug}"
                );

                continue;
            }

            $manga->update([
                'cover' => $cover['destination'],
            ]);
        }
    }
}
