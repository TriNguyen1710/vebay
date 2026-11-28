<?php

namespace App\Providers;

use App\Models\{
    Booking,
    Flight,
    Notification,
    Ticket,
    User
};

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class EmployeeNotificationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        /*
         * THÔNG BÁO 1:
         * Có hành khách mới đã thanh toán.
         *
         * Không thay đổi OCR, VietQR
         * hoặc trạng thái thanh toán.
         */

        Booking::updated(function (Booking $booking): void {

            if (
                !$booking->wasChanged('payment_status')
                || $booking->payment_status !== 'paid'
            ) {
                return;
            }

            $id = $booking->id;

            $this->afterCommit(function () use ($id): void {

                $current = Booking::find($id);

                if (
                    !$current
                    || $current->payment_status !== 'paid'
                ) {
                    return;
                }

                $tickets = $current->tickets()
                    ->where('ticket_status', 'active')
                    ->orderBy('id')
                    ->get(['id']);

                if ($tickets->isEmpty()) {
                    return;
                }

                $this->send(
                    'Có hành khách mới cần kiểm tra',

                    'Đơn '
                    . $current->booking_code
                    . ' đã thanh toán. Có '
                    . $tickets->count()
                    . ' vé cần kiểm tra.',

                    $tickets->first()->id
                );
            });
        });

        /*
         * THÔNG BÁO 2:
         * Hành khách đổi chuyến bay.
         *
         * THÔNG BÁO 3:
         * Check-in hành khách thành công.
         */

        Ticket::updated(function (Ticket $ticket): void {

            $id = $ticket->id;

            if ($ticket->wasChanged('flight_id')) {

                $flightId = $ticket->flight_id;

                $this->afterCommit(
                    function () use ($id, $flightId): void {

                        $current = Ticket::with([
                            'booking',
                            'flight'
                        ])->find($id);

                        if (
                            !$current
                            || (int) $current->flight_id
                                !== (int) $flightId
                            || $current->booking?->payment_status
                                !== 'paid'
                            || $current->ticket_status !== 'active'
                        ) {
                            return;
                        }

                        $this->send(
                            'Hành khách đã đổi chuyến bay',

                            'Vé '
                            . $current->ticket_code
                            . ' đã đổi sang chuyến '
                            . (
                                $current->flight?->flight_code
                                ?? ('#' . $flightId)
                            )
                            . '.',

                            $id
                        );
                    }
                );
            }

            if (
                $ticket->wasChanged('ticket_status')
                && $ticket->ticket_status === 'used'
            ) {

                $employee = request()->user();

                if (
                    !$employee
                    || $employee->role !== 'nhanvien'
                ) {
                    return;
                }

                $employeeId = $employee->id;

                $this->afterCommit(
                    function () use ($id, $employeeId): void {

                        $current = Ticket::find($id);

                        if ($current?->ticket_status === 'used') {

                            $this->send(
                                'Check-in hành khách thành công',

                                'Vé '
                                . $current->ticket_code
                                . ' đã được xác nhận.',

                                $id,
                                $employeeId
                            );
                        }
                    }
                );
            }
        });

        /*
         * THÔNG BÁO 4:
         * Hành khách hủy vé.
         *
         * Luồng hủy vé hiện tại dùng query builder,
         * không phát sự kiện Ticket::updated.
         *
         * Sử dụng thông báo hủy vé đã có
         * trong CustomerNotificationMiddleware.
         */

        Notification::created(
            function (Notification $notice): void {

                if (
                    $notice->title !== 'Vé đã được hủy'
                    || !$notice->ticket_id
                ) {
                    return;
                }

                $id = $notice->ticket_id;
                $recipient = $notice->user_id;

                $this->afterCommit(
                    function () use ($id, $recipient): void {

                        $ticket = Ticket::with('booking')
                            ->find($id);

                        if (
                            !$ticket
                            || $ticket->ticket_status !== 'cancelled'
                            || (int) $ticket->booking?->user_id
                                !== (int) $recipient
                        ) {
                            return;
                        }

                        $this->send(
                            'Hành khách đã hủy vé',

                            'Vé '
                            . $ticket->ticket_code
                            . ' đã bị hủy. Kiểm tra lại '
                            . 'danh sách hành khách.',

                            $id
                        );
                    }
                );
            }
        );

        /*
         * THÔNG BÁO 5:
         * Admin tạo chuyến bay mới.
         */

        Flight::created(function (Flight $flight): void {

            $this->flightNotice(
                $flight,
                'Có chuyến bay mới'
            );
        });

        /*
         * THÔNG BÁO 6:
         * Admin thay đổi thông tin chuyến bay.
         */

        Flight::updated(function (Flight $flight): void {

            if ($flight->wasChanged([
                'flight_code',
                'flight_date',
                'departure_time',
                'arrival_time',
                'departure_airport_id',
                'arrival_airport_id',
                'aircraft_id',
                'status',
            ])) {

                $this->flightNotice(
                    $flight,
                    'Thông tin chuyến bay thay đổi'
                );
            }
        });
    }

    /*
     * TẠO THÔNG BÁO CHUYẾN BAY.
     */

    private function flightNotice(
        Flight $flight,
        string $title
    ): void {

        $id = $flight->id;

        $this->afterCommit(
            function () use ($id, $title): void {

                $current = Flight::find($id);

                if ($current) {

                    $this->send(
                        $title,

                        'Chuyến '
                        . $current->flight_code
                        . ' - ngày '
                        . $current->flight_date?->format('d/m/Y')
                        . '. Vui lòng kiểm tra lịch bay.'
                    );
                }
            }
        );
    }

    /*
     * CHỈ GỬI THÔNG BÁO CHO NHÂN VIÊN.
     */

    private function send(
        string $title,
        string $message,
        ?int $ticketId = null,
        ?int $employeeId = null
    ): void {

        $query = User::where(
            'role',
            'nhanvien'
        );

        if ($employeeId !== null) {
            $query->whereKey($employeeId);
        }

        foreach ($query->pluck('id') as $id) {

            Notification::create([
                'user_id' => $id,

                'ticket_id' => $ticketId,

                'sender_id' => null,

                'title' => $title,

                'message' => $message,

                'status' => 'unread',
            ]);
        }
    }

    /*
     * CHỈ GỬI SAU KHI LƯU DỮ LIỆU THÀNH CÔNG.
     *
     * Lỗi thông báo được ghi nhận riêng,
     * không chủ động làm gián đoạn nghiệp vụ.
     */

    private function afterCommit(
        callable $callback
    ): void {

        try {

            DB::afterCommit(
                function () use ($callback): void {

                    try {

                        $callback();

                    } catch (\Throwable $e) {

                        report($e);

                    }
                }
            );

        } catch (\Throwable $e) {

            report($e);

        }
    }
}
