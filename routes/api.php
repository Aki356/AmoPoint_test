<?php

use App\Models\ApiRecord;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/records', function () {
    return ApiRecord::query()
        ->latest('fetched_at')
        ->get();
});

Route::match(['OPTIONS'], '/visits', fn () => response('', 204))->middleware('allow.cors');

Route::post('/visits', function (Request $request) {
    $validated = $request->validate([
        'device_type' => ['nullable', 'string', 'max:50'],
        'user_agent' => ['nullable', 'string'],
        'page_url' => ['nullable', 'string', 'max:2048'],
    ]);

    $ip = $request->header('x-forwarded-for');

    if ($ip) {
        $ip = trim(explode(',', $ip)[0]);
    }

    if (!$ip) {
        $ip = $request->header('x-real-ip');
    }

    if (!$ip) {
        $ip = $request->ip();
    }

    $city = null;

    try {
        $geoResponse = \Illuminate\Support\Facades\Http::timeout(5)
            ->get("https://ipwho.is/{$ip}");

        if ($geoResponse->successful()) {
            $geoData = $geoResponse->json();

            if (($geoData['success'] ?? false) === true) {
                $city = $geoData['city'] ?? null;
            }
        }
    } catch (\Throwable $exception) {
        $city = null;
    }

    $userAgent = $validated['user_agent'] ?? $request->userAgent();

    $visitorHash = hash('sha256', $ip . '|' . $userAgent . '|' . now()->toDateString());

    \App\Models\Visit::create([
        'ip_address' => $ip,
        'city' => $city,
        'device_type' => $validated['device_type'] ?? 'unknown',
        'user_agent' => $userAgent,
        'page_url' => $validated['page_url'] ?? null,
        'visitor_hash' => $visitorHash,
        'visited_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'ip' => $ip,
        'city' => $city,
    ]);
});
