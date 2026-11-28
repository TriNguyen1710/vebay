<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH THÔNG BÁO CỦA KHÁCH
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $notifications = Notification::with([
            'ticket.flight.departureAirport',
            'ticket.flight.arrivalAirport',
        ])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view(
            'user.thong-bao',
            compact('notifications')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ĐÁNH DẤU ĐÃ ĐỌC CỦA KHÁCH
    |--------------------------------------------------------------------------
    */

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update([
            'status' => 'read',
        ]);

        return back()->with(
            'success',
            'Đã đánh dấu thông báo là đã đọc.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH THÔNG BÁO CỦA ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $notifications = Notification::with([
            'user',
            'ticket.flight.departureAirport',
            'ticket.flight.arrivalAirport',
        ])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view(
            'admin.notifications.index',
            compact('notifications')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ĐÁNH DẤU ĐÃ ĐỌC CỦA ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminMarkAsRead(Notification $notification)
    {
        abort_unless(
            Auth::check()
            && Auth::user()->role === 'admin'
            && (int) $notification->user_id === (int) Auth::id(),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | BỔ SUNG: ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC
        |--------------------------------------------------------------------------
        |
        | Chỉ cập nhật thông báo của Admin đang đăng nhập.
        | Không xóa thông báo.
        | Không ảnh hưởng thông báo của người dùng khác.
        |
        */

        if (request()->boolean('mark_all')) {

            Notification::where(
                'user_id',
                Auth::id()
            )
                ->where('status', 'unread')
                ->update([
                    'status' => 'read',
                ]);

            return back()->with(
                'vj_admin_notice_open',
                true
            );
        }

        /*
         * Đánh dấu một thông báo đã đọc.
         */

        $notification->update([
            'status' => 'read',
        ]);

        /*
        |--------------------------------------------------------------------------
        | NÚT TICK ĐÁNH DẤU ĐÃ ĐỌC
        |--------------------------------------------------------------------------
        |
        | Chỉ cập nhật trạng thái thông báo.
        | Không chuyển sang trang chức năng khác.
        | Tự mở lại danh sách thông báo sau khi tải trang.
        |
        */

        if (request()->boolean('mark_only')) {
            return back()->with(
                'vj_admin_notice_open',
                true
            );
        }

        $section = $notification->adminSection();

        /*
         * THÔNG BÁO ĐỐI SOÁT THANH TOÁN.
         *
         * Lấy mã yêu cầu đối soát từ thông báo.
         * Không can thiệp xử lý ảnh hoặc OCR.
         */

        if ($section === 'admin.payment-reviews.index') {

            if (
                preg_match(
                    '~đối soát\s*#(\d+)~iu',
                    (string) $notification->message,
                    $matches
                )
            ) {
                $reviewId = (int) $matches[1];

                $query = DB::table('payment_review_requests')
                    ->where('id', $reviewId);

                if ($notification->sender_id) {
                    $query->where(
                        'user_id',
                        $notification->sender_id
                    );
                }

                if ($query->exists()) {
                    return redirect()->route(
                        'admin.payment-reviews.show',
                        $reviewId
                    );
                }
            }

            return redirect()->route(
                'admin.payment-reviews.index',
                ['status' => '']
            );
        }

        /*
         * THÔNG BÁO QUẢN LÝ VÉ.
         *
         * Giữ nguyên chức năng chuyển đến
         * chi tiết đơn vé như code trước.
         */

        if ($section === 'admin.bookings.index') {

            $bookingId = $notification->ticket?->booking_id;

            if ($bookingId) {
                return redirect()->route(
                    'admin.bookings.show',
                    $bookingId
                );
            }

            return redirect()->route(
                'admin.bookings.index'
            );
        }

        /*
         * THÔNG BÁO CÁC CHỨC NĂNG CÒN LẠI.
         */

        return redirect()->route($section);
    }
}
