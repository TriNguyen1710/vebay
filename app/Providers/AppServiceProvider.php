<?php

namespace App\Providers;

use App\Http\Middleware\CustomerNotificationMiddleware;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Không thay đổi các dịch vụ hiện có.
    }

    public function boot(): void
    {
        /*
         * GIỮ NGUYÊN BIẾN CŨ:
         * Những trang đang dùng $unreadNotificationCount
         * vẫn hoạt động bình thường.
         */
        View::composer('*', function ($view) {
            $unreadNotificationCount = 0;

            if (
                Auth::check()
                && Auth::user()->role === 'user'
            ) {
                $unreadNotificationCount = Notification::query()
                    ->where('user_id', Auth::id())
                    ->where('status', 'unread')
                    ->count();
            }

            $view->with(
                'unreadNotificationCount',
                $unreadNotificationCount
            );
        });

        /*
         * BỔ SUNG MIDDLEWARE THÔNG BÁO CHUNG.
         *
         * Không cần sửa từng trang Blade.
         * Không cần thay đổi routes/web.php.
         */
        Route::pushMiddlewareToGroup(
            'web',
            CustomerNotificationMiddleware::class
        );

        /*
         * ========================================
         * THÔNG BÁO 1: TẠO ĐƠN ĐẶT VÉ
         * ========================================
         *
         * Chỉ gửi sau khi đơn đã được lưu
         * thành công vào cơ sở dữ liệu.
         */
        Booking::created(function (Booking $booking): void {

            if (!$booking->user_id) {
                return;
            }

            $this->afterCommitSafely(
                function () use ($booking): void {

                    Notification::firstOrCreate(
                        [
                            'user_id' => $booking->user_id,

                            'title' => 'Đã tạo đơn đặt vé',

                            'message' =>
                                'Đơn '
                                . $booking->booking_code
                                . ' đã được tạo. '
                                . 'Vui lòng thanh toán để '
                                . 'hoàn tất đặt vé.',
                        ],
                        [
                            'ticket_id' =>
                                $booking
                                    ->tickets()
                                    ->first()?->id,

                            'sender_id' => null,

                            'status' => 'unread',
                        ]
                    );

                }
            );
        });

        /*
         * ========================================
         * THÔNG BÁO 2: THANH TOÁN THÀNH CÔNG
         * ========================================
         *
         * Chỉ gửi khi payment_status
         * thực sự chuyển sang paid.
         *
         * KHÔNG THAY ĐỔI:
         * - VietQR
         * - OCR
         * - Kiểm tra hóa đơn
         * - Số tiền thanh toán
         * - Trạng thái vé
         */
        Booking::updated(function (Booking $booking): void {

            if (
                !$booking->wasChanged('payment_status')
                || $booking->payment_status !== 'paid'
                || !$booking->user_id
            ) {
                return;
            }

            $this->afterCommitSafely(
                function () use ($booking): void {

                    $current = Booking::find($booking->id);

                    if (
                        !$current
                        || $current->payment_status !== 'paid'
                    ) {
                        return;
                    }

                    Notification::firstOrCreate(
                        [
                            'user_id' => $current->user_id,

                            'title' =>
                                'Thanh toán đơn đặt vé thành công',

                            'message' =>
                                'Đơn '
                                . $current->booking_code
                                . ' đã thanh toán thành công '
                                . number_format(
                                    (float) $current->total_amount,
                                    0,
                                    ',',
                                    '.'
                                )
                                . ' đ. '
                                . 'Bạn có thể xem vé điện tử '
                                . 'trong Lịch sử vé.',
                        ],
                        [
                            'ticket_id' =>
                                $current
                                    ->tickets()
                                    ->first()?->id,

                            'sender_id' => null,

                            'status' => 'unread',
                        ]
                    );

                }
            );
        });

        /*
         * ========================================
         * THÔNG BÁO 3: ĐỔI CHUYẾN BAY
         * ========================================
         *
         * Chỉ gửi khi flight_id đã thay đổi.
         * Không gửi trong bước xem hoặc chọn chuyến.
         */
        Ticket::updated(function (Ticket $ticket): void {

            if (!$ticket->wasChanged('flight_id')) {
                return;
            }

            $ticketId = $ticket->id;
            $newFlightId = $ticket->flight_id;

            $this->afterCommitSafely(
                function () use (
                    $ticketId,
                    $newFlightId
                ): void {

                    $current = Ticket::with([
                        'booking',
                        'flight',
                    ])->find($ticketId);

                    if (
                        !$current
                        || (int) $current->flight_id
                            !== (int) $newFlightId
                    ) {
                        return;
                    }

                    $booking = $current->booking;

                    if (
                        !$booking
                        || !$booking->user_id
                    ) {
                        return;
                    }

                    Notification::create([
                        'user_id' => $booking->user_id,

                        'ticket_id' => $current->id,

                        'sender_id' => null,

                        'title' =>
                            'Đổi chuyến bay thành công',

                        'message' =>
                            'Vé '
                            . $current->ticket_code
                            . ' của đơn '
                            . $booking->booking_code
                            . ' đã đổi sang chuyến '
                            . (
                                $current->flight?->flight_code
                                ?? ('#' . $newFlightId)
                            )
                            . ' thành công.',

                        'status' => 'unread',
                    ]);

                }
            );
        });

        /*
         * ========================================
         * THÔNG BÁO 4: KHÁCH HÀNG ĐĂNG KÝ MỚI
         * ========================================
         *
         * Phần bổ sung dành riêng cho Admin.
         *
         * Không thay đổi chức năng đăng ký,
         * đăng nhập hoặc các nghiệp vụ đặt vé.
         */

        User::created(function (User $user): void {

            if (
                app()->runningInConsole()
                || !request()->routeIs('dang-ky.store')
                || $user->role !== 'user'
            ) {
                return;
            }

            $userId = $user->id;

            $this->afterCommitSafely(
                function () use ($userId): void {

                    $currentUser = User::find($userId);

                    if (
                        !$currentUser
                        || $currentUser->role !== 'user'
                    ) {
                        return;
                    }

                    $adminIds = User::where(
                        'role',
                        'admin'
                    )->pluck('id');

                    foreach ($adminIds as $adminId) {

                        Notification::firstOrCreate(
                            [
                                'user_id' => $adminId,

                                'sender_id' => $currentUser->id,

                                'title' => 'Có người dùng mới',
                            ],
                            [
                                'ticket_id' => null,

                                'message' =>
                                    'Khách hàng '
                                    . $currentUser->name
                                    . ' vừa đăng ký tài khoản '
                                    . 'mới trên hệ thống.',

                                'status' => 'unread',
                            ]
                        );

                    }

                }
            );
        });
    }

    /*
     * ========================================
     * CHỈ GỬI THÔNG BÁO SAU COMMIT
     * ========================================
     *
     * Lỗi tạo thông báo không được làm hỏng
     * đặt vé, thanh toán hoặc đổi vé.
     */
    private function afterCommitSafely(
        callable $callback
    ): void {
        DB::afterCommit(function () use ($callback): void {

            try {
                $callback();
            } catch (\Throwable $exception) {
                report($exception);
            }

        });
    }
}
