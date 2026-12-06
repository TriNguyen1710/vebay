<?php

namespace App\Console\Commands;

use App\Models\Flight;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateFlightStatuses extends Command
{
    protected $signature = 'flights:update-statuses';

    protected $description =
        'Tự động cập nhật trạng thái chuyến bay theo thời gian thực';

    public function handle(): int
    {
        $now = now(Flight::TIMEZONE);

        $closedCount = 0;

        $completedCount = 0;

        /*
         * Chỉ xử lý chuyến đang mở hoặc đã đóng.
         *
         * Không xử lý chuyến đã hủy.
         * Không xử lý chuyến đã hoàn thành.
         */

        Flight::query()
            ->whereIn('status', ['open', 'closed'])
            ->whereDate(
                'flight_date',
                '<=',
                $now->toDateString()
            )
            ->chunkById(
                100,
                function ($flights) use (
                    &$closedCount,
                    &$completedCount
                ) {

                    foreach ($flights as $flight) {

                        DB::transaction(function () use (
                            $flight,
                            &$closedCount,
                            &$completedCount
                        ) {

                            /*
                             * Khóa bản ghi trong quá trình cập nhật.
                             */

                            $currentFlight = Flight::query()
                                ->whereKey($flight->id)
                                ->lockForUpdate()
                                ->first();

                            if (!$currentFlight) {
                                return;
                            }

                            if (
                                !in_array(
                                    $currentFlight->status,
                                    ['open', 'closed'],
                                    true
                                )
                            ) {
                                return;
                            }

                            $currentTime =
                                now(Flight::TIMEZONE);

                            $arrivalAt =
                                $currentFlight->arrivalDateTime();

                            $bookingClosesAt =
                                $currentFlight->bookingClosesAt();

                            /*
                            |--------------------------------------------------------------------------
                            | ĐÃ ĐẾN GIỜ HẠ CÁNH DỰ KIẾN
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $currentTime->gte($arrivalAt)
                            ) {

                                $currentFlight->update([
                                    'status' => 'completed',
                                ]);

                                $completedCount++;

                                return;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | TỰ ĐỘNG ĐÓNG BÁN VÉ
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $currentFlight->status === 'open'
                                && $currentTime->gte(
                                    $bookingClosesAt
                                )
                            ) {

                                $currentFlight->update([
                                    'status' => 'closed',
                                ]);

                                $closedCount++;

                            }

                        });

                    }

                }
            );

        $this->info(
            'Đã tự động đóng bán: '
            . $closedCount
            . ' chuyến bay.'
        );

        $this->info(
            'Đã hoàn thành theo lịch: '
            . $completedCount
            . ' chuyến bay.'
        );

        return self::SUCCESS;
    }
}