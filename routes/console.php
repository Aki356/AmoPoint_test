<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('api:fetch-random-joke')
    ->everyFiveMinutes()
    ->withoutOverlapping();
