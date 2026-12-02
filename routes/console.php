<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('leads:sync-google-sheet')
    ->everyTwoMinutes()
    ->withoutOverlapping();

Schedule::command('leads:sync-historical-google-sheets')
    ->dailyAt('01:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('leads:mark-overdue-crm')
    ->everyMinute()
    ->withoutOverlapping();
