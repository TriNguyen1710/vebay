<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use App\Models\Ticket;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RecordTicketCheckIn
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Giữ lại ảnh được xác thực thành công bằng Python.
        if ($request->routeIs('nhanvien.tickets.face.verify')) {
            return $this->rememberVerifiedScan($request, $next);
        }

        // Chỉ ghi lịch sử tại hai route xác nhận check-in.
        if (!$request->routeIs(
            'nhanvien.tickets.confirm',
            'nhanvien.tickets.confirm.manual'
        )) {
            return $next($request);
        }

        $employee = $request->user();

        if (!$employee || $employee->role !== 'nhanvien') {
            return $next($request);
        }

        $ticket = $request->route('ticket');

        abort_unless($ticket instanceof Ticket, 404);

        return DB::transaction(function () use (
            $request,
            $next,
            $employee,
            $ticket
        ) {

            // Giữ nguyên thứ tự khóa dữ liệu.
            $booking = Booking::whereKey($ticket->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $wasActive = $locked->ticket_status === 'active';

            $request->route()->setParameter(
                'ticket',
                $locked
            );

            $method = $request->routeIs(
                'nhanvien.tickets.confirm.manual'
            ) ? 'manual' : 'face';

            $scan = null;
            $stagedPath = null;

            // Với check-in khuôn mặt, kiểm tra ảnh đã xác thực.
            if ($method === 'face' && $wasActive) {

                $scan = $request->session()->get(
                    $this->scanSessionKey($locked->id)
                );

                $validScan = is_array($scan)
                    && (int) ($scan['employee_id'] ?? 0)
                        === (int) $employee->id
                    && (int) ($scan['verified_at'] ?? 0)
                        >= now()->timestamp - 300
                    && is_string($scan['file'] ?? null)
                    && preg_match(
                        '/\Acheckin_pending_[a-f0-9]{32}\.(jpg|png|webp)\z/',
                        $scan['file']
                    );

                if (!$validScan) {

                    $request->session()->forget(
                        'employee_face_verified_' . $locked->id
                    );

                    return redirect()
                        ->route('nhanvien.tickets.face', $locked)
                        ->with(
                            'error',
                            'Ảnh check-in đã hết hạn hoặc chưa được lưu. Vui lòng quét lại khuôn mặt.'
                        );
                }

                $stagedPath = storage_path(
                    'app/face-scans/' . $scan['file']
                );

                if (!is_file($stagedPath)) {

                    $request->session()->forget(
                        'employee_face_verified_' . $locked->id
                    );

                    $request->session()->forget(
                        $this->scanSessionKey($locked->id)
                    );

                    return redirect()
                        ->route('nhanvien.tickets.face', $locked)
                        ->with(
                            'error',
                            'Không tìm thấy ảnh đã xác thực. Vui lòng quét lại khuôn mặt.'
                        );
                }
            }

            // Controller gốc tiếp tục xác nhận bình thường.
            $response = $next($request);

            $locked->refresh();

            // Không ghi ảnh nếu check-in chưa thành công.
            if (
                !$wasActive
                || $locked->ticket_status !== 'used'
            ) {
                return $response;
            }

            abort_unless(
                $booking->payment_status === 'paid',
                409
            );

            $locked->load([
                'flight',
                'flightSeat',
            ]);

            $time = now();

            $relativeImagePath = null;
            $absoluteImagePath = null;

            // Chỉ lưu ảnh với phương thức xác thực khuôn mặt.
            if ($method === 'face') {

                $directory = public_path(
                    'uploads/checkin_faces'
                );

                // Tự động tạo thư mục nếu chưa tồn tại.
                if (
                    !is_dir($directory)
                    && !mkdir($directory, 0755, true)
                    && !is_dir($directory)
                ) {
                    throw new \RuntimeException(
                        'Không thể tạo thư mục ảnh check-in.'
                    );
                }

                // Bảo vệ ảnh khi chạy bằng Apache.
                $accessFile = $directory
                    . DIRECTORY_SEPARATOR
                    . '.htaccess';

                if (!file_exists($accessFile)) {

                    $rules =
                        "<IfModule mod_authz_core.c>\n"
                        . "Require all denied\n"
                        . "</IfModule>\n"
                        . "<IfModule !mod_authz_core.c>\n"
                        . "Deny from all\n"
                        . "</IfModule>\n";

                    if (
                        file_put_contents($accessFile, $rules)
                        === false
                    ) {
                        throw new \RuntimeException(
                            'Không thể bảo vệ thư mục ảnh check-in.'
                        );
                    }
                }

                $extension = pathinfo(
                    $scan['file'],
                    PATHINFO_EXTENSION
                );

                // Tên ảnh mới, không trùng với ảnh đăng ký.
                $imageName =
                    'ticket_' . $locked->id
                    . '_checkin_'
                    . $time->format('YmdHis')
                    . '_'
                    . bin2hex(random_bytes(6))
                    . '.'
                    . $extension;

                $relativeImagePath =
                    'uploads/checkin_faces/' . $imageName;

                $absoluteImagePath =
                    $directory
                    . DIRECTORY_SEPARATOR
                    . $imageName;

                // Sao chép ảnh đã được xác thực.
                if (!copy($stagedPath, $absoluteImagePath)) {

                    throw new \RuntimeException(
                        'Không thể lưu ảnh check-in vào thư mục uploads.'
                    );
                }
            }

            try {

                // Lưu lịch sử và đường dẫn ảnh vào CSDL.
                DB::table('ticket_check_ins')->insert([

                    'ticket_id' => $locked->id,

                    'booking_id' => $booking->id,

                    'employee_id' => $employee->id,

                    'ticket_code' => $locked->ticket_code,

                    'booking_code' => $booking->booking_code,

                    'passenger_name' => $locked->passenger_name,

                    'employee_name' => $employee->name,

                    'flight_code' =>
                        $locked->flight?->flight_code ?? '---',

                    'seat_number' =>
                        $locked->flightSeat?->seat_number,

                    'verification_method' => $method,

                    // Cột mới.
                    'checkin_face_image' => $relativeImagePath,

                    'checked_in_at' => $time,

                    'created_at' => $time,

                    'updated_at' => $time,

                ]);

            } catch (\Throwable $exception) {

                // Xóa ảnh vừa sao chép nếu ghi CSDL thất bại.
                if ($absoluteImagePath !== null) {
                    @unlink($absoluteImagePath);
                }

                throw $exception;
            }

            // Xóa ảnh tạm sau khi đã ghi nhận thành công.
            if ($stagedPath !== null) {

                @unlink($stagedPath);

                $request->session()->forget(
                    $this->scanSessionKey($locked->id)
                );
            }

            // Giữ nguyên thông báo check-in.
            $message = $request->session()->get(
                'success',
                'Check-in thành công.'
            );

            $request->session()->flash(
                'success',
                $message
                . ' Thời gian: '
                . $time
                    ->copy()
                    ->timezone('Asia/Ho_Chi_Minh')
                    ->format('d/m/Y H:i:s')
                . '. Nhân viên: '
                . $employee->name
                . '.'
            );

            return $response;
        });
    }

    /**
     * Lưu tạm đúng ảnh vừa được Controller xác thực.
     * Ảnh chưa chuyển vào public/uploads tại bước này.
     */
    private function rememberVerifiedScan(
        Request $request,
        Closure $next
    ): Response {

        $employee = $request->user();

        $ticket = $request->route('ticket');

        if (
            !$employee
            || $employee->role !== 'nhanvien'
            || !($ticket instanceof Ticket)
        ) {
            return $next($request);
        }

        $key = $this->scanSessionKey($ticket->id);

        // Khi quét lại, loại bỏ ảnh tạm lần trước.
        $previous = $request->session()->get($key);

        if (
            is_array($previous)
            && is_string($previous['file'] ?? null)
            && preg_match(
                '/\Acheckin_pending_[a-f0-9]{32}\.(jpg|png|webp)\z/',
                $previous['file']
            )
        ) {

            @unlink(
                storage_path(
                    'app/face-scans/' . $previous['file']
                )
            );
        }

        $request->session()->forget($key);

        // Gọi nguyên Controller nhận diện khuôn mặt hiện tại.
        $response = $next($request);

        // Controller chỉ đặt session này khi so khớp thành công.
        $verified = $request->session()->get(
            'employee_face_verified_' . $ticket->id
        );

        if (
            !is_array($verified)
            || (int) ($verified['employee_id'] ?? 0)
                !== (int) $employee->id
            || (int) ($verified['verified_at'] ?? 0)
                < now()->timestamp - 300
        ) {
            return $response;
        }

        $dataUrl = $request->input('face_image');

        if (
            !is_string($dataUrl)
            || !preg_match(
                '/\Adata:image\/(jpeg|jpg|png|webp);base64,(.+)\z/s',
                $dataUrl,
                $matches
            )
        ) {

            $request->session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->route('nhanvien.tickets.face', $ticket)
                ->with(
                    'error',
                    'Ảnh xác thực không hợp lệ. Vui lòng chụp lại.'
                );
        }

        $extension = $matches[1] === 'jpeg'
            ? 'jpg'
            : $matches[1];

        $bytes = base64_decode($matches[2], true);

        $imageInfo = is_string($bytes)
            ? @getimagesizefromstring($bytes)
            : false;

        $mimeByExtension = [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];

        if (
            !$imageInfo
            || !is_string($bytes)
            || strlen($bytes) > 5 * 1024 * 1024
            || ($imageInfo['mime'] ?? '')
                !== $mimeByExtension[$extension]
        ) {

            $request->session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->route('nhanvien.tickets.face', $ticket)
                ->with(
                    'error',
                    'Không thể lưu ảnh check-in. Vui lòng chụp lại.'
                );
        }

        $directory = storage_path(
            'app/face-scans'
        );

        if (
            !is_dir($directory)
            && !mkdir($directory, 0755, true)
            && !is_dir($directory)
        ) {

            $request->session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->route('nhanvien.tickets.face', $ticket)
                ->with(
                    'error',
                    'Không thể tạo nơi lưu ảnh tạm.'
                );
        }

        $filename =
            'checkin_pending_'
            . bin2hex(random_bytes(16))
            . '.'
            . $extension;

        if (
            file_put_contents(
                $directory
                . DIRECTORY_SEPARATOR
                . $filename,
                $bytes
            ) === false
        ) {

            $request->session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->route('nhanvien.tickets.face', $ticket)
                ->with(
                    'error',
                    'Không thể lưu ảnh tạm. Vui lòng quét lại.'
                );
        }

        $request->session()->put($key, [

            'file' => $filename,

            'employee_id' => $employee->id,

            'verified_at' => $verified['verified_at'],

        ]);

        return $response;
    }

    private function scanSessionKey(int $ticketId): string
    {
        return 'employee_checkin_scan_' . $ticketId;
    }
}
