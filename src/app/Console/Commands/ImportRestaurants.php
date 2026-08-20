<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Restaurant;

class ImportRestaurants extends Command
{
    protected $signature = 'import:restaurants {lat} {lng} {range=3}';
    protected $description = 'HotPepper APIから周辺のレストラン情報を取得してDBに保存';

    public function handle()
    {
        $lat = $this->argument('lat');
        $lng = $this->argument('lng');
        $range = $this->argument('range');
        $apiKey = config('services.hotpepper.key');

        $url = "https://webservice.recruit.co.jp/hotpepper/gourmet/v1/";
        $response = Http::get($url, [
            'key' => $apiKey,
            'lat' => $lat,
            'lng' => $lng,
            'range' => $range,
            'count' => 100,
            'format' => 'json'
        ]);

        $data = $response->json();
        $shops = $data['results']['shop'] ?? [];

        foreach ($shops as $shop) {
            Restaurant::updateOrCreate(
                ['name' => $shop['name']],
                [
                    'address' => $shop['address'],
                    'lat' => $shop['lat'],
                    'lng' => $shop['lng'],
                    'genre' => $shop['genre']['name'] ?? null,
                    'budget' => $shop['budget']['name'] ?? null,
                    'url' => $shop['urls']['pc'] ?? null,
                ]
            );
        }

        $this->info(count($shops) . '件の店舗を保存しました。');
    }
}
