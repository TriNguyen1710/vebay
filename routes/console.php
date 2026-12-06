<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| LỆNH MẶC ĐỊNH
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {

    $this->comment(Inspiring::quote());

})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| NHẮC NHỞ CHUYẾN BAY TRƯỚC NGÀY KHỞI HÀNH
|--------------------------------------------------------------------------
*/

Schedule::command('flights:send-reminders')
    ->dailyAt('08:00')
    ->timezone('Asia/Ho_Chi_Minh')
    ->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| THÔNG BÁO THỜI GIAN CHECK-IN
|--------------------------------------------------------------------------
*/

Schedule::command('flights:send-reminders --check-in')
    ->everyMinute()
    ->timezone('Asia/Ho_Chi_Minh')
    ->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| TỰ ĐỘNG CẬP NHẬT TRẠNG THÁI CHUYẾN BAY
|--------------------------------------------------------------------------
*/

Schedule::command('flights:update-statuses')
    ->everyMinute()
    ->timezone('Asia/Ho_Chi_Minh')
    ->withoutOverlapping();