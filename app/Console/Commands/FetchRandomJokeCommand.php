<?php

namespace App\Console\Commands;

use App\Models\ApiRecord;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchRandomJokeCommand extends Command
{
    protected $signature = 'api:fetch-random-joke';

    protected $description = 'Fetch a random joke from an external API and save it to the database.';

    public function handle(): int
    {
        $response = Http::timeout(10)
            ->retry(2, 500)
            ->get('https://official-joke-api.appspot.com/random_joke');

        if ($response->failed()) {
            $this->error('External API request failed.');

            return self::FAILURE;
        }

        $data = $response->json();

        ApiRecord::create([
            'source' => 'official-joke-api',
            'external_id' => $data['id'] ?? null,
            'payload' => $data,
            'fetched_at' => now(),
        ]);

        $this->info('API record saved successfully.');

        return self::SUCCESS;
    }
}
