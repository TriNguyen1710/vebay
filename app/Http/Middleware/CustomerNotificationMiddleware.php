<?php

namespace App\Http\Middleware;

use App\Models\Notification;
use App\Models\Ticket;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerNotificationMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        /*
         * ========================================
         * KIỂM TRA CÁC THAO TÁC NGHIỆP VỤ
         * ========================================
         *
         * Controller hiện tại cập nhật hủy vé
         * và hoàn tiền bằng query builder.
         *
         * Vì vậy cần kiểm tra trạng thái thực tế
         * trước và sau khi Controller xử lý.
         */

        $routeName = $request->route()?->getName();

        $isCancel =
            $routeName === 'ticket.cancel.submit';

        $isRefund =
            $routeName === 'admin.bookings.confirm-refund';

        $ticketId = null;
        $beforeStatus = null;

        if ($isCancel || $isRefund) {

            $routeTicket = $request->route('ticket');

            if ($routeTicket instanceof Ticket) {

                $ticketId = $routeTicket->id;

            } elseif (is_numeric($routeTicket)) {

                $ticketId = (int) $routeTicket;

            }

            if ($ticketId) {

                $beforeStatus = Ticket::query()
                    ->whereKey($ticketId)
                    ->value(
                        $isRefund
                            ? 'refund_status'
                            : 'ticket_status'
                    );
            }
        }

        /*
         * CHO CONTROLLER GỐC XỬ LÝ TRƯỚC.
         *
         * Không thay đổi:
         * - Xác nhận hủy vé
         * - Giải phóng ghế
         * - Số tiền hoàn
         * - Xác nhận hoàn tiền
         */
        $response = $next($request);

        /*
         * ========================================
         * THÔNG BÁO HỦY VÉ / HOÀN TIỀN
         * ========================================
         *
         * Chỉ tạo thông báo nếu trạng thái
         * trong CSDL thực sự thay đổi.
         */

        if (
            $ticketId
            && ($isCancel || $isRefund)
        ) {

            $ticket = Ticket::with('booking')
                ->find($ticketId);

            $booking = $ticket?->booking;

            if (
                $ticket
                && $booking
                && $booking->user_id
            ) {

                /*
                 * ========================================
                 * THÔNG BÁO 4: HỦY VÉ THÀNH CÔNG
                 * ========================================
                 */
                if (
                    $isCancel

                    && $beforeStatus !== 'cancelled'

                    && $ticket->ticket_status === 'cancelled'

                    && (int) $booking->user_id
                        === (int) $request->user()?->id
                ) {

                    $this->createNotificationSafely(
                        [
                            'user_id' => $booking->user_id,

                            'ticket_id' => $ticket->id,

                            'title' => 'Vé đã được hủy',
                        ],
                        [
                            'sender_id' => null,

                            'message' =>
                                'Vé '
                                . $ticket->ticket_code
                                . ' thuộc đơn '
                                . $booking->booking_code
                                . ' đã hủy. '
                                . 'Yêu cầu hoàn tiền đang chờ '
                                . 'Admin xác nhận.',

                            'status' => 'unread',
                        ]
                    );
                }

                /*
                 * ========================================
                 * THÔNG BÁO 5: ADMIN XÁC NHẬN HOÀN TIỀN
                 * ========================================
                 */
                if (
                    $isRefund

                    && $beforeStatus === 'waiting_confirmation'

                    && $ticket->refund_status === 'refunded'

                    && $request->user()?->role === 'admin'
                ) {

                    $this->createNotificationSafely(
                        [
                            'user_id' => $booking->user_id,

                            'ticket_id' => $ticket->id,

                            'title' =>
                                'Hoàn tiền đã được xác nhận',
                        ],
                        [
                            'sender_id' =>
                                $request->user()->id,

                            'message' =>
                                'Admin đã xác nhận hoàn tiền '
                                . 'cho vé '
                                . $ticket->ticket_code
                                . ' của đơn '
                                . $booking->booking_code
                                . '. Số tiền: '
                                . number_format(
                                    (float) $ticket->refund_amount,
                                    0,
                                    ',',
                                    '.'
                                )
                                . ' đ.',

                            'status' => 'unread',
                        ]
                    );
                }
            }
        }

        /*
         * ========================================
         * CHỈ XỬ LÝ GIAO DIỆN KHÁCH HÀNG
         * ========================================
         *
         * Không chỉnh nội dung trang:
         * - Admin
         * - Nhân viên
         * - Khách chưa đăng nhập
         * - PDF, ảnh, file tải về
         */

        if (
            !$request->user()
            || $request->user()->role !== 'user'
        ) {
            return $response;
        }

        if (!is_string($response->getContent())) {
            return $response;
        }

        $contentType = (string) $response
            ->headers
            ->get('Content-Type', '');

        if (
            !str_contains(
                strtolower($contentType),
                'text/html'
            )
        ) {
            return $response;
        }

        $html = $response->getContent();

        if (stripos($html, '</body>') === false) {
            return $response;
        }

        /*
         * Đếm số thông báo chưa đọc.
         */
        $count = Notification::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'unread')
            ->count();

        $notificationsUrl = json_encode(
            route('notifications.index'),
            JSON_HEX_TAG
                | JSON_HEX_AMP
                | JSON_HEX_APOS
                | JSON_HEX_QUOT
        );

        /*
         * ========================================
         * GẮN SỐ THÔNG BÁO VÀO MENU CÁC TRANG
         * ========================================
         *
         * Không sửa file Blade.
         *
         * Nếu menu đã có badge của Trang chủ,
         * không tạo thêm badge trùng lặp.
         *
         * Các trang không có menu thông báo
         * được bổ sung một liên kết nhỏ.
         */

        $injection = <<<'HTML'
<style>
.customer-unread-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    margin-left: 5px;
    border-radius: 9px;
    background: #c62828;
    color: #fff;
    font: 700 11px/1 Arial, sans-serif;
    vertical-align: middle;
}

.customer-notification-shortcut {
    position: fixed;
    right: 18px;
    bottom: 18px;
    z-index: 950;
    padding: 10px 14px;
    border: 1px solid #c9dbe9;
    border-radius: 7px;
    background: #fff;
    color: #003b70;
    font: 700 12px/1.4 Arial, sans-serif;
    text-decoration: none;
    box-shadow: 0 4px 17px rgba(0,31,58,.12);
}

.customer-notification-shortcut:hover {
    background: #edf5fb;
}
</style>

<script>
(function () {

    var url = __NOTIFICATION_URL__;
    var count = __NOTIFICATION_COUNT__;

    function renderNotificationCount() {

        var targetPath = new URL(
            url,
            window.location.href
        ).pathname;

        /*
         * Tìm liên kết Thông báo thực tế
         * được Laravel tạo trong từng trang.
         */
        var links = Array.from(
            document.querySelectorAll('a[href]')
        ).filter(function (a) {

            try {

                return new URL(
                    a.href,
                    window.location.href
                ).pathname === targetPath;

            } catch (e) {

                return false;

            }

        });

        /*
         * Ưu tiên menu chính.
         * Nếu trang chỉ có link Thông báo ở thanh trên,
         * sử dụng link đó.
         */
        var menuLinks = links.filter(function (a) {

            return a.matches('.nav-link')
                || !!a.closest('.nav-menu, nav');

        });

        var targets = menuLinks.length
            ? menuLinks
            : links.slice(0, 1);

        /*
         * Chỉ hiển thị badge khi có thông báo chưa đọc.
         */
        if (count > 0) {

            targets.forEach(function (a) {

                if (
                    a.querySelector(
                        '.notification-badge, .customer-unread-badge'
                    )
                ) {
                    return;
                }

                var badge = document.createElement('span');

                badge.className =
                    'customer-unread-badge';

                badge.textContent =
                    count > 99 ? '99+' : String(count);

                badge.setAttribute(
                    'aria-label',
                    count + ' thông báo chưa đọc'
                );

                a.appendChild(badge);

            });

        }

        /*
         * Trường hợp trang không có liên kết
         * Thông báo, bổ sung đường dẫn nhỏ.
         */
        if (!links.length) {

            var link = document.createElement('a');

            link.href = url;

            link.className =
                'customer-notification-shortcut';

            link.textContent = 'Thông báo';

            if (count > 0) {

                var badge = document.createElement('span');

                badge.className =
                    'customer-unread-badge';

                badge.textContent =
                    count > 99 ? '99+' : String(count);

                link.appendChild(badge);

            }

            document.body.appendChild(link);

        }
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            renderNotificationCount
        );

    } else {

        renderNotificationCount();

    }

})();
</script>
HTML;

        /*
         * Đưa đường dẫn và số thông báo thực tế
         * từ Laravel xuống JavaScript.
         */
        $injection = str_replace(
            [
                '__NOTIFICATION_URL__',
                '__NOTIFICATION_COUNT__',
            ],
            [
                $notificationsUrl,
                (string) $count,
            ],
            $injection
        );

        /*
         * Chèn vào cuối HTML.
         * Không chỉnh sửa các form hoặc nút
         * thao tác nghiệp vụ.
         */
        $html = preg_replace(
            '~</body>~i',
            $injection . "\n</body>",
            $html,
            1
        );

        $response->setContent($html);

        $response->headers->remove('Content-Length');

        return $response;
    }

    /*
     * Ghi thông báo an toàn:
     * Nếu thông báo gặp lỗi, không làm thay đổi
     * kết quả hủy vé hoặc hoàn tiền đã xử lý.
     */
    private function createNotificationSafely(
        array $unique,
        array $data
    ): void {

        try {

            Notification::firstOrCreate(
                $unique,
                $data
            );

        } catch (\Throwable $exception) {

            report($exception);

        }
    }
}
