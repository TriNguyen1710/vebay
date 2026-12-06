<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $currentTime = now('Asia/Ho_Chi_Minh');

        /*
        |--------------------------------------------------------------------------
        | NGÀY BAY MẶC ĐỊNH
        |--------------------------------------------------------------------------
        */

        $flightDate = $request->has('flight_date')
            ? $request->input('flight_date')
            : $currentTime->toDateString();

        /*
        |--------------------------------------------------------------------------
        | DANH SÁCH VÉ CHỜ HOÀN TIỀN
        |--------------------------------------------------------------------------
        |
        | Luôn hiển thị tất cả vé đang chờ hoàn tiền.
        | Không phụ thuộc ngày bay hoặc bộ lọc tìm kiếm.
        |
        */

        $waitingRefundTickets = Ticket::query()
            ->with([
                'booking.user',
                'flight.departureAirport',
                'flight.arrivalAirport',
                'flightSeat',
            ])
            ->where('ticket_status', 'cancelled')
            ->where('refund_status', 'waiting_confirmation')
            ->orderBy('updated_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DANH SÁCH QUẢN LÝ VÉ
        |--------------------------------------------------------------------------
        */

        $query = Ticket::query()
            ->with([
                'booking.user',
                'flight.departureAirport',
                'flight.arrivalAirport',
                'flightSeat',
            ]);

        /*
        |--------------------------------------------------------------------------
        | TÌM KIẾM VÉ
        |--------------------------------------------------------------------------
        */

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where(function ($q) use ($keyword) {
                $q->where(
                    'ticket_code',
                    'like',
                    '%' . $keyword . '%'
                )
                ->orWhere(
                    'passenger_name',
                    'like',
                    '%' . $keyword . '%'
                )
                ->orWhereHas(
                    'booking',
                    function ($bookingQuery) use ($keyword) {
                        $bookingQuery->where(
                            'booking_code',
                            'like',
                            '%' . $keyword . '%'
                        );
                    }
                )
                ->orWhereHas(
                    'booking.user',
                    function ($userQuery) use ($keyword) {
                        $userQuery
                            ->where(
                                'name',
                                'like',
                                '%' . $keyword . '%'
                            )
                            ->orWhere(
                                'email',
                                'like',
                                '%' . $keyword . '%'
                            );
                    }
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC TRẠNG THÁI THANH TOÁN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('payment_status')) {
            $paymentStatus = $request->payment_status;

            $query->whereHas(
                'booking',
                function ($q) use ($paymentStatus) {
                    $q->where(
                        'payment_status',
                        $paymentStatus
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC TRẠNG THÁI VÉ
        |--------------------------------------------------------------------------
        */

        if ($request->filled('ticket_status')) {
            $query->where(
                'ticket_status',
                $request->ticket_status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC HẠNG GHẾ
        |--------------------------------------------------------------------------
        */

        if ($request->filled('seat_class')) {
            $query->where(
                'seat_class',
                $request->seat_class
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC TRẠNG THÁI HOÀN TIỀN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('refund_status')) {
            $query->where(
                'refund_status',
                $request->refund_status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        if ($request->filled('flight_id')) {
            $query->where(
                'flight_id',
                $request->flight_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC THEO NGÀY BAY
        |--------------------------------------------------------------------------
        |
        | Mặc định hôm nay.
        | Nếu flight_date rỗng thì hiển thị tất cả ngày.
        |
        */

        if (!empty($flightDate)) {
            $query->whereHas(
                'flight',
                function ($q) use ($flightDate) {
                    $q->whereDate(
                        'flight_date',
                        $flightDate
                    );
                }
            );
        }

        $tickets = $query
            ->orderByDesc('created_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | VÉ CÓ HIỆU LỰC
        |--------------------------------------------------------------------------
        */

        $activeTickets = $tickets
            ->filter(function ($ticket) {
                return $ticket->ticket_status === 'active'
                    && $ticket->booking?->payment_status === 'paid'
                    && $ticket->booking?->booking_status === 'confirmed';
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | VÉ CHỜ THANH TOÁN / ĐÃ CHECK-IN / ĐÃ HỦY
        |--------------------------------------------------------------------------
        |
        | Vé chờ hoàn tiền đã nằm ở danh sách phía trên.
        | Không hiển thị trùng lặp.
        |
        */

        $inactiveTickets = $tickets
            ->reject(function ($ticket) {
                return $ticket->ticket_status === 'active'
                    && $ticket->booking?->payment_status === 'paid'
                    && $ticket->booking?->booking_status === 'confirmed';
            })
            ->reject(function ($ticket) {
                return $ticket->ticket_status === 'cancelled'
                    && $ticket->refund_status === 'waiting_confirmation';
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | TỔNG TIỀN ĐANG CHỜ HOÀN
        |--------------------------------------------------------------------------
        */

        $totalWaitingRefundAmount = $waitingRefundTickets
            ->sum('refund_amount');

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN CHECK-IN THỰC TẾ
        |--------------------------------------------------------------------------
        */

        $ticketIds = $tickets
            ->pluck('id')
            ->merge(
                $waitingRefundTickets->pluck('id')
            )
            ->unique()
            ->values();

        $checkInTimes = DB::table('ticket_check_ins')
            ->whereIn('ticket_id', $ticketIds)
            ->select(
                'ticket_id',
                DB::raw('MAX(checked_in_at) as checked_in_at')
            )
            ->groupBy('ticket_id')
            ->pluck('checked_in_at', 'ticket_id');

        /*
        |--------------------------------------------------------------------------
        | DANH SÁCH CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        $flights = Flight::with([
            'departureAirport',
            'arrivalAirport',
        ])
            ->orderByDesc('flight_date')
            ->orderBy('departure_time')
            ->get();

        return view(
            'admin.bookings.index',
            compact(
                'tickets',
                'activeTickets',
                'inactiveTickets',
                'flights',
                'waitingRefundTickets',
                'totalWaitingRefundAmount',
                'flightDate',
                'currentTime',
                'checkInTimes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHI TIẾT ĐƠN ĐẶT VÉ
    |--------------------------------------------------------------------------
    */

    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'tickets.flight.departureAirport',
            'tickets.flight.arrivalAirport',
            'tickets.flight.aircraft',
            'tickets.flightSeat',
        ]);

        /*
         * Lấy thời gian check-in thực tế
         * của từng vé trong đơn.
         */

        $checkInTimes = DB::table('ticket_check_ins')
            ->whereIn(
                'ticket_id',
                $booking->tickets->pluck('id')
            )
            ->select(
                'ticket_id',
                DB::raw('MAX(checked_in_at) as checked_in_at')
            )
            ->groupBy('ticket_id')
            ->pluck('checked_in_at', 'ticket_id');

        return view(
            'admin.bookings.show',
            compact(
                'booking',
                'checkInTimes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | XÁC NHẬN HOÀN TIỀN
    |--------------------------------------------------------------------------
    |
    | Giữ nguyên logic xác nhận hoàn tiền theo từng vé.
    | Bổ sung refunded_by để lưu ID Admin xác nhận.
    | Lưu ngày giờ xác nhận hoàn tiền thực tế.
    |
    */

    public function confirmRefund(
        Booking $booking,
        Ticket $ticket
    ) {
        try {
            DB::transaction(function () use (
                $booking,
                $ticket
            ) {
                /*
                 * Khóa đúng vé thuộc đơn đặt vé.
                 */

                $lockedTicket = Ticket::where(
                    'id',
                    $ticket->id
                )
                    ->where(
                        'booking_id',
                        $booking->id
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * Chỉ xác nhận hoàn tiền
                 * đối với vé đã hủy.
                 */

                if (
                    $lockedTicket->ticket_status
                    !== 'cancelled'
                ) {
                    throw new \Exception(
                        'Vé này chưa được hủy nên không thể xác nhận hoàn tiền.'
                    );
                }

                /*
                 * Không xác nhận lại vé đã hoàn tiền.
                 */

                if (
                    $lockedTicket->refund_status
                    === 'refunded'
                ) {
                    return;
                }

                /*
                 * Kiểm tra yêu cầu hoàn tiền hợp lệ.
                 */

                if (
                    $lockedTicket->refund_status
                    !== 'waiting_confirmation'
                ) {
                    throw new \Exception(
                        'Vé này chưa có yêu cầu hoàn tiền hợp lệ.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | LƯU THÔNG TIN XÁC NHẬN HOÀN TIỀN
                |--------------------------------------------------------------------------
                |
                | refund_status: Đã hoàn tiền.
                | refunded_by: ID Admin xác nhận.
                | refunded_at: Thời gian xác nhận.
                |
                */

                DB::table('tickets')
                    ->where(
                        'id',
                        $lockedTicket->id
                    )
                    ->update([
                        'refund_status' => 'refunded',
                        'refunded_by' => auth()->id(),
                        'refunded_at' => now(),
                        'updated_at' => now(),
                    ]);
            });

        } catch (\Exception $e) {
            return back()->with(
                'error',
                $e->getMessage()
            );
        }

        return redirect()
            ->route(
                'admin.bookings.show',
                $booking->id
            )
            ->with(
                'success',
                'Đã xác nhận hoàn tiền cho khách hàng.'
            );
    }
}