<?php

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/testlist-filter', function () {
    return view('testlist-filter');
});

Route::get('/stats/login', function () {
    return view('stats.login');
})->name('stats.login');

Route::post('/stats/login', function (Request $request) {
    $request->validate([
        'login' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $login = config('stats.login', env('STATS_LOGIN', 'admin'));
    $password = config('stats.password', env('STATS_PASSWORD', 'secret'));

    if (
        $request->input('login') !== $login ||
        $request->input('password') !== $password
    ) {
        return back()
            ->withErrors(['login' => 'Неверный логин или пароль'])
            ->onlyInput('login');
    }

    session(['stats_authorized' => true]);

    return redirect('/stats');
});

Route::post('/stats/logout', function () {
    session()->forget('stats_authorized');

    return redirect('/stats/login');
});

Route::get('/stats', function () {
    if (!session('stats_authorized')) {
        return redirect('/stats/login');
    }

    $visitsByHour = Visit::query()
        ->selectRaw("strftime('%Y-%m-%d %H:00', visited_at) as hour")
        ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_visits')
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

    $visitsByCity = Visit::query()
        ->selectRaw("COALESCE(city, 'Unknown') as city")
        ->selectRaw('COUNT(*) as visits_count')
        ->groupBy('city')
        ->orderByDesc('visits_count')
        ->get();

    return view('stats.index', [
        'visitsByHour' => $visitsByHour,
        'visitsByCity' => $visitsByCity,
    ]);
});