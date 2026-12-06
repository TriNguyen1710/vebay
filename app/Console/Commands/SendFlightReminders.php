<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Ticket;
use App\Models\Flight;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendFlightReminders extends Command
{
    protected $signature = 'flights:send-reminders {--check-in}';

    protected $description =
        'Tự động gửi thông báo nhắc chuyến bay và thời gian check-in';

    public function handle()
    {
        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA CHẾ ĐỘ GỬI THÔNG BÁO
        |--------------------------------------------------------------------------
        */

        if ($this->option('check-in')) {
            return $this->sendCheckInReminders();
        }

        /*
        |--------------------------------------------------------------------------
        | NHẮC CHUYẾN BAY TRƯỚC 1 NGÀY
        |--------------------------------------------------------------------------
        |
        | GIỮ NGUYÊN CHỨC NĂNG CŨ.
        |
        */

        $tomorrow = Carbon::tomorrow(
            Flight::TIMEZONE
        )->toDateString();

        $tickets = Ticket::with([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
        ])
            ->where('ticket_status', 'active')
            ->whereHas('booking', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->whereHas('flight', function ($query) use ($tomorrow) {
                $query->whereDate('flight_date', $tomorrow);
            })
            ->get();

        $sentCount = 0;

        foreach ($tickets as $ticket) {
            if (
                !$ticket->booking
                ||
                !$ticket->booking->user_id
                ||
                !$ticket->flight
            ) {
                continue;
            }

            $alreadySent = Notification::where(
                'user_id',
                $ticket->booking->user_id
            )
                ->where(
                    'ticket_id',
                    $ticket->id
                )
                ->where(
                    'title',
                    'Nhắc nhở chuyến bay'
                )
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $departureCode =
                $ticket->flight->departureAirport->code
                ?? '---';

            $arrivalCode =
                $ticket->flight->arrivalAirport->code
                ?? '---';

            $flightDate = Carbon::parse(
                $ticket->flight->flight_date
            )->format('d/m/Y');

            $departureTime = Carbon::parse(
                $ticket->flight->departure_time
            )->format('H:i');

            Notification::create([
                'user_id' => $ticket->booking->user_id,
                'ticket_id' => $ticket->id,
                'sender_id' => null,

                'title' => 'Nhắc nhở chuyến bay',

                'message' =>
                    'Chuyến bay '
                    . $ticket->flight->flight_code
                    . ' từ '
                    . $departureCode
                    . ' đến '
                    . $arrivalCode
                    . ' của bạn sẽ khởi hành vào ngày '
                    . $flightDate
                    . ' lúc '
                    . $departureTime
                    . '. Vui lòng có mặt tại sân bay đúng giờ.',

                'status' => 'unread',
            ]);

            $sentCount++;
        }

        $this->info(
            'Đã gửi '
            . $sentCount
            . ' thông báo nhắc chuyến bay.'
        );

        return Command::SUCCESS;
    }

    /*
    |--------------------------------------------------------------------------
    | GỬI THÔNG BÁO NHẮC CHECK-IN
    |--------------------------------------------------------------------------
    |
    | Trước giờ bay 180 phút: Nhắc chuẩn bị.
    | Trước giờ bay 120 phút: Mở check-in.
    | Trước giờ bay 50 phút: Còn 10 phút đóng check-in.
    | Trước giờ bay 40 phút: Đóng check-in.
    |
    | Không thay đổi trạng thái vé.
    | Không thay đổi thanh toán.
    | Không can thiệp nhận diện khuôn mặt.
    |
    */

    private function sendCheckInReminders(): int
    {
        $now = now(Flight::TIMEZONE);

        /*
         * Lấy ngày hiện tại và ngày tiếp theo.
         *
         * Ví dụ:
         * Chuyến bay khởi hành lúc 01:00 ngày mai
         * có thể mở check-in từ 23:00 hôm nay.
         */

        $today = $now->toDateString();

        $tomorrow = $now->copy()
            ->addDay()
            ->toDateString();

        /*
         * Chỉ lấy vé:
         *
         * - Đã thanh toán.
         * - Đơn đã xác nhận.
         * - Vé đang có hiệu lực.
         * - Chưa được check-in.
         * - Chưa bị hủy.
         */

        $tickets = Ticket::with([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
        ])
            ->where('ticket_status', 'active')

            ->whereHas('booking', function ($query) {

                $query
                    ->where('payment_status', 'paid')
                    ->where('booking_status', 'confirmed');

            })

            ->whereHas(
                'flight',
                function ($query) use ($today, $tomorrow) {

                    $query
                        ->whereDate('flight_date', '>=', $today)
                        ->whereDate('flight_date', '<=', $tomorrow);

                }
            )

            ->get();

        $sentCount = 0;

        foreach ($tickets as $ticket) {

            if (
                !$ticket->booking
                || !$ticket->booking->user_id
                || !$ticket->flight
            ) {
                continue;
            }

            /*
             * Xử lý từng vé trong transaction.
             * Kiểm tra lại trạng thái trước khi gửi.
             */

            $sent = DB::transaction(
                function () use ($ticket) {

                    $lockedTicket = Ticket::where(
                        'id',
                        $ticket->id
                    )
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedTicket) {
                        return false;
                    }

                    $lockedTicket->load([
                        'booking',
                        'flight.departureAirport',
                        'flight.arrivalAirport',
                    ]);

                    /*
                     * Không gửi nếu vé vừa được hủy
                     * hoặc vừa được nhân viên check-in.
                     */

                    if (
                        $lockedTicket->ticket_status !== 'active'
                        || !$lockedTicket->booking
                        || !$lockedTicket->booking->user_id
                        || $lockedTicket->booking->payment_status !== 'paid'
                        || $lockedTicket->booking->booking_status !== 'confirmed'
                        || !$lockedTicket->flight
                    ) {
                        return false;
                    }

                    return $this->processCheckInReminder(
                        $lockedTicket
                    );
                }
            );

            if ($sent) {
                $sentCount++;
            }
        }

        $this->info(
            'Đã gửi '
            . $sentCount
            . ' thông báo check-in.'
        );

        return Command::SUCCESS;
    }

    /*
    |--------------------------------------------------------------------------
    | XÁC ĐỊNH THÔNG BÁO THEO THỜI GIAN THỰC
    |--------------------------------------------------------------------------
    */

    private function processCheckInReminder(
        Ticket $ticket
    ): bool {

        $flight = $ticket->flight;

        $booking = $ticket->booking;

        $now = now(Flight::TIMEZONE);

        /*
         * Lấy ngày giờ khởi hành thực tế.
         */

        $departureAt = $flight->departureDateTime();

        /*
         * Giờ mở và đóng check-in lấy từ Flight.php.
         */

        $checkInOpensAt = $flight->checkInOpensAt();

        $checkInClosesAt = $flight->checkInClosesAt();

        /*
         * Nhắc chuẩn bị trước giờ khởi hành 3 tiếng.
         */

        $prepareAt = $departureAt->copy()
            ->subMinutes(180);

        /*
         * Cảnh báo trước khi đóng check-in 10 phút.
         */

        $warningAt = $checkInClosesAt->copy()
            ->subMinutes(10);

        /*
         * Không gửi thông báo cho chuyến bay
         * đã đến giờ khởi hành.
         */

        if ($now->gte($departureAt)) {
            return false;
        }

        /*
         * Chưa đến thời gian nhắc khách.
         */

        if ($now->lt($prepareAt)) {
            return false;
        }

        $departureCode =
            $flight->departureAirport->code
            ?? '---';

        $arrivalCode =
            $flight->arrivalAirport->code
            ?? '---';

        /*
         * Thông tin chung của từng vé.
         *
         * Có mã vé và hành khách để phân biệt
         * khi một đơn đặt nhiều vé.
         */

        $ticketInformation =
            'Hành khách '
            . $ticket->passenger_name
            . ', mã vé '
            . $ticket->ticket_code
            . ', chuyến bay '
            . $flight->flight_code
            . ' ('
            . $departureCode
            . ' - '
            . $arrivalCode
            . '), khởi hành lúc '
            . $departureAt->format('H:i')
            . ' ngày '
            . $departureAt->format('d/m/Y')
            . '. ';

        $title = null;

        $message = null;

        /*
        |--------------------------------------------------------------------------
        | MỐC 4: ĐÃ ĐÓNG CHECK-IN
        |--------------------------------------------------------------------------
        |
        | Từ thời gian đóng check-in
        | đến trước thời gian khởi hành.
        |
        */

        if ($now->gte($checkInClosesAt)) {

            $title = 'Đã hết thời gian check-in';

            $message =
                $ticketInformation
                . 'Thời gian check-in đã kết thúc lúc '
                . $checkInClosesAt->format('H:i')
                . ' ngày '
                . $checkInClosesAt->format('d/m/Y')
                . '. Vé của bạn chưa được check-in. '
                . 'Vui lòng liên hệ bộ phận hỗ trợ '
                . 'để được hướng dẫn.';

        /*
        |--------------------------------------------------------------------------
        | MỐC 3: SẮP ĐÓNG CHECK-IN
        |--------------------------------------------------------------------------
        |
        | Từ 10 phút trước giờ đóng
        | đến trước thời gian đóng check-in.
        |
        */

        } elseif ($now->gte($warningAt)) {

            $title = 'Sắp hết thời gian check-in';

            $message =
                $ticketInformation
                . 'Thời gian check-in sắp kết thúc. '
                . 'Quầy check-in sẽ đóng lúc '
                . $checkInClosesAt->format('H:i')
                . ' ngày '
                . $checkInClosesAt->format('d/m/Y')
                . '. Vui lòng nhanh chóng đến quầy '
                . 'để nhân viên xác thực hành khách.';

        /*
        |--------------------------------------------------------------------------
        | MỐC 2: ĐÃ MỞ CHECK-IN
        |--------------------------------------------------------------------------
        */

        } elseif ($now->gte($checkInOpensAt)) {

            $title = 'Đã mở check-in';

            $message =
                $ticketInformation
                . 'Chuyến bay đã mở check-in từ '
                . $checkInOpensAt->format('H:i')
                . ' ngày '
                . $checkInOpensAt->format('d/m/Y')
                . '. Thời gian đóng check-in là '
                . $checkInClosesAt->format('H:i')
                . ' ngày '
                . $checkInClosesAt->format('d/m/Y')
                . '. Vui lòng mang theo CCCD hoặc hộ chiếu '
                . 'để nhân viên kiểm tra và xác thực.';

        /*
        |--------------------------------------------------------------------------
        | MỐC 1: NHẮC CHUẨN BỊ CHECK-IN
        |--------------------------------------------------------------------------
        */

        } else {

            $title = 'Nhắc nhở check-in chuyến bay';

            $message =
                $ticketInformation
                . 'Chuyến bay sắp đến thời gian mở check-in. '
                . 'Quầy check-in sẽ mở lúc '
                . $checkInOpensAt->format('H:i')
                . ' ngày '
                . $checkInOpensAt->format('d/m/Y')
                . ' và đóng lúc '
                . $checkInClosesAt->format('H:i')
                . ' ngày '
                . $checkInClosesAt->format('d/m/Y')
                . '. Vui lòng chuẩn bị giấy tờ tùy thân '
                . 'và có mặt tại sân bay đúng giờ.';
        }

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA THÔNG BÁO TRÙNG LẶP
        |--------------------------------------------------------------------------
        |
        | Kiểm tra theo:
        |
        | - Tài khoản khách hàng.
        | - ID vé.
        | - Loại thông báo.
        | - Nội dung chuyến bay và ngày giờ.
        |
        | Khi đổi chuyến hoặc giờ bay thay đổi,
        | thông báo mới có thể được gửi lại.
        |
        */

        $alreadySent = Notification::where(
            'user_id',
            $booking->user_id
        )
            ->where(
                'ticket_id',
                $ticket->id
            )
            ->where(
                'title',
                $title
            )
            ->where(
                'message',
                $message
            )
            ->exists();

        if ($alreadySent) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | LƯU THÔNG BÁO VÀO CSDL
        |--------------------------------------------------------------------------
        |
        | Sử dụng bảng notifications hiện có.
        | Không tạo thêm bảng.
        |
        */

        Notification::create([

            'user_id' => $booking->user_id,

            'ticket_id' => $ticket->id,

            'sender_id' => null,

            'title' => $title,

            'message' => $message,

            'status' => 'unread',

        ]);

        return true;
    }
}