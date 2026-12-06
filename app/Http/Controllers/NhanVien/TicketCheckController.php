<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketCheckController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA THỜI GIAN CHECK-IN
    |--------------------------------------------------------------------------
    */

    private function checkInTimeError(Ticket $ticket): ?string
    {
        $ticket->loadMissing(['booking', 'flight']);

        if (!$ticket->flight) {
            return 'Không tìm thấy thông tin chuyến bay.';
        }

        if (
            !$ticket->booking
            || $ticket->booking->payment_status !== 'paid'
            || $ticket->booking->booking_status !== 'confirmed'
        ) {
            return 'Đơn đặt vé chưa đủ điều kiện check-in.';
        }

        if ($ticket->flight->status === 'cancelled') {
            return 'Chuyến bay đã bị hủy. Không thể check-in.';
        }

        if ($ticket->flight->status === 'completed') {
            return 'Chuyến bay đã hoàn thành. Không thể check-in.';
        }

        $now = now(Flight::TIMEZONE);

        $departureAt = $ticket->flight->departureDateTime();

        $opensAt = $ticket->flight->checkInOpensAt();

        $closesAt = $ticket->flight->checkInClosesAt();

        if ($now->gte($departureAt)) {
            return 'Chuyến bay đã đến giờ khởi hành. Không thể check-in.';
        }

        if ($now->gte($closesAt)) {
            return 'Đã quá hạn check-in. Thời gian đóng check-in là '
                . $closesAt->format('H:i - d/m/Y')
                . '.';
        }

        if ($now->lt($opensAt)) {
            return 'Chưa đến thời gian mở check-in. Check-in bắt đầu lúc '
                . $opensAt->format('H:i - d/m/Y')
                . '.';
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | TRA CỨU VÉ THEO NGÀY BAY HIỆN TẠI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $keyword = '';

        $flightDate = now(Flight::TIMEZONE)->toDateString();

        $tickets = Ticket::with([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ])
            ->whereHas('booking', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->whereIn('ticket_status', ['active', 'used'])
            ->whereHas('flight', function ($query) use ($flightDate) {
                $query->whereDate('flight_date', $flightDate);
            })
            ->orderByDesc('created_at')
            ->get();

        return view(
            'nhanvien.tra-cuu-ve',
            compact('tickets', 'keyword', 'flightDate')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TÌM KIẾM VÀ LỌC VÉ
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $request->validate([
            'flight_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $keyword = trim(
            (string) $request->input('keyword', '')
        );

        $flightDate = $request->input(
            'flight_date',
            now(Flight::TIMEZONE)->toDateString()
        );

        $query = Ticket::with([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ])
            ->whereHas('booking', function ($bookingQuery) {
                $bookingQuery->where(
                    'payment_status',
                    'paid'
                );
            })
            ->whereIn('ticket_status', ['active', 'used']);

        /*
         * Lọc theo ngày khởi hành chuyến bay.
         */

        if ($flightDate) {
            $query->whereHas(
                'flight',
                function ($flightQuery) use ($flightDate) {
                    $flightQuery->whereDate(
                        'flight_date',
                        $flightDate
                    );
                }
            );
        }

        /*
         * Giữ nguyên tìm kiếm theo mã vé,
         * tên hành khách, CCCD và mã đặt vé.
         */

        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery
                    ->where(
                        'ticket_code',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhere(
                        'passenger_name',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhere(
                        'identity_number',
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
                    );
            });
        }

        $tickets = $query
            ->orderByDesc('created_at')
            ->get();

        return view(
            'nhanvien.tra-cuu-ve',
            compact('tickets', 'keyword', 'flightDate')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH HÀNH KHÁCH CHƯA KIỂM TRA
    |--------------------------------------------------------------------------
    |
    | Mặc định hiển thị hành khách có chuyến bay hôm nay.
    |
    | Cho phép lọc theo ngày khác hoặc tất cả ngày.
    |
    | Giữ nguyên tìm kiếm và lọc theo chuyến bay.
    |
    */

    public function uncheckedPassengers(Request $request)
    {
        $request->validate([
            'flight_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $keyword = trim(
            (string) $request->input('keyword', '')
        );

        $flightId = $request->input('flight_id');

        $flightDate = $request->input(
            'flight_date',
            now(Flight::TIMEZONE)->toDateString()
        );

        $query = Ticket::with([
            'booking.user',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ])
            ->where('ticket_status', 'active')
            ->whereHas('booking', function ($bookingQuery) {
                $bookingQuery->where(
                    'payment_status',
                    'paid'
                );
            });

        /*
        |--------------------------------------------------------------------------
        | LỌC THEO NGÀY BAY
        |--------------------------------------------------------------------------
        */

        if ($flightDate) {
            $query->whereHas(
                'flight',
                function ($flightQuery) use ($flightDate) {
                    $flightQuery->whereDate(
                        'flight_date',
                        $flightDate
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TÌM KIẾM HÀNH KHÁCH
        |--------------------------------------------------------------------------
        */

        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery
                    ->where(
                        'ticket_code',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhere(
                        'passenger_name',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhere(
                        'identity_number',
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
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | LỌC THEO CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        if ($flightId) {
            $query->where(
                'flight_id',
                $flightId
            );
        }

        $tickets = $query
            ->orderByDesc('created_at')
            ->get();

        /*
         * Giữ danh sách tất cả chuyến bay để
         * giao diện có thể lọc theo ngày được chọn.
         */

        $flights = Flight::with([
            'departureAirport',
            'arrivalAirport',
        ])
            ->orderByDesc('flight_date')
            ->get();

        return view(
            'nhanvien.hanh-khach-chua-kiem-tra',
            compact(
                'tickets',
                'flights',
                'keyword',
                'flightId',
                'flightDate'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH CHUYẾN BAY
    |--------------------------------------------------------------------------
    |
    | Mặc định hiển thị chuyến bay ngày hiện tại.
    |
    | Giữ nguyên bộ lọc:
    | - Mã chuyến bay
    | - Sân bay
    | - Thành phố
    | - Ngày bay
    | - Trạng thái
    | - Khoảng thời gian
    |
    */

    public function flights(Request $request)
    {
        $keyword = trim(
            (string) $request->input('keyword', '')
        );

        $status = $request->input('status');

        $flightDate = $request->input(
            'flight_date',
            Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d')
        );

        $timePeriod = $request->input('time_period');

        $query = Flight::with([
            'departureAirport',
            'arrivalAirport',
            'aircraft',
            'flightSeats',
            'tickets.booking',
        ]);

        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery
                    ->where(
                        'flight_code',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhereHas(
                        'departureAirport',
                        function ($airportQuery) use ($keyword) {
                            $airportQuery
                                ->where(
                                    'city',
                                    'like',
                                    '%' . $keyword . '%'
                                )
                                ->orWhere(
                                    'code',
                                    'like',
                                    '%' . $keyword . '%'
                                );
                        }
                    )
                    ->orWhereHas(
                        'arrivalAirport',
                        function ($airportQuery) use ($keyword) {
                            $airportQuery
                                ->where(
                                    'city',
                                    'like',
                                    '%' . $keyword . '%'
                                )
                                ->orWhere(
                                    'code',
                                    'like',
                                    '%' . $keyword . '%'
                                );
                        }
                    );
            });
        }

        /*
         * Lọc theo trạng thái chuyến bay.
         */

        if ($status) {
            $query->where(
                'status',
                $status
            );
        }

        /*
         * Lọc theo ngày khởi hành.
         */

        if ($flightDate) {
            $query->whereDate(
                'flight_date',
                $flightDate
            );
        }

        /*
         * Lọc theo buổi sáng, chiều và tối.
         */

        if ($timePeriod === 'morning') {
            $query
                ->whereTime(
                    'departure_time',
                    '>=',
                    '05:00:00'
                )
                ->whereTime(
                    'departure_time',
                    '<',
                    '12:00:00'
                );
        } elseif ($timePeriod === 'afternoon') {
            $query
                ->whereTime(
                    'departure_time',
                    '>=',
                    '12:00:00'
                )
                ->whereTime(
                    'departure_time',
                    '<',
                    '18:00:00'
                );
        } elseif ($timePeriod === 'evening') {
            $query->where(function ($timeQuery) {
                $timeQuery
                    ->whereTime(
                        'departure_time',
                        '>=',
                        '18:00:00'
                    )
                    ->orWhereTime(
                        'departure_time',
                        '<',
                        '05:00:00'
                    );
            });
        }

        $flights = $query
            ->orderBy('flight_date')
            ->orderBy('departure_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | THỐNG KÊ GHẾ VÀ HÀNH KHÁCH THEO CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        foreach ($flights as $flight) {
            $flight->total_seats_count =
                $flight->flightSeats->count();

            $flight->booked_seats_count =
                $flight->flightSeats
                    ->where('status', 'booked')
                    ->count();

            $validTickets = $flight->tickets
                ->filter(function ($ticket) {
                    return
                        $ticket->booking
                        &&
                        $ticket->booking->payment_status === 'paid'
                        &&
                        in_array(
                            $ticket->ticket_status,
                            ['active', 'used'],
                            true
                        );
                });

            $flight->total_passengers_count =
                $validTickets->count();

            $flight->checked_passengers_count =
                $validTickets
                    ->where('ticket_status', 'used')
                    ->count();

            $flight->unchecked_passengers_count =
                $validTickets
                    ->where('ticket_status', 'active')
                    ->count();

            $flightDateValue = Carbon::parse(
                $flight->flight_date
            )->format('Y-m-d');

            $departureDateTime = Carbon::parse(
                $flightDateValue . ' ' . $flight->departure_time,
                'Asia/Ho_Chi_Minh'
            );

            $now = Carbon::now(
                'Asia/Ho_Chi_Minh'
            );

            $flight->departure_datetime =
                $departureDateTime;

            $flight->minutes_until_departure =
                $now->diffInMinutes(
                    $departureDateTime,
                    false
                );

            /*
             * Cảnh báo thời gian khởi hành.
             */

            if ($departureDateTime->lte($now)) {
                $flight->time_warning = 'departed';
            } elseif (
                $flight->minutes_until_departure <= 60
            ) {
                $flight->time_warning = 'urgent';
            } elseif (
                $flight->minutes_until_departure <= 180
            ) {
                $flight->time_warning = 'soon';
            } else {
                $flight->time_warning = 'normal';
            }
        }

        return view(
            'nhanvien.danh-sach-chuyen-bay',
            compact(
                'flights',
                'keyword',
                'status',
                'flightDate',
                'timePeriod'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH HÀNH KHÁCH THEO CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function flightPassengers(Flight $flight)
    {
        $flight->load([
            'departureAirport',
            'arrivalAirport',
            'aircraft',
        ]);

        $tickets = Ticket::with([
            'booking',
            'flightSeat',
        ])
            ->where(
                'flight_id',
                $flight->id
            )
            ->whereIn(
                'ticket_status',
                ['active', 'used']
            )
            ->whereHas(
                'booking',
                function ($query) {
                    $query->where(
                        'payment_status',
                        'paid'
                    );
                }
            )
            ->orderBy('passenger_name')
            ->get();

        return view(
            'nhanvien.hanh-khach-chuyen-bay',
            compact(
                'flight',
                'tickets'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GIAO DIỆN NHẬN DIỆN KHUÔN MẶT
    |--------------------------------------------------------------------------
    */

    public function faceRecognition(Ticket $ticket)
    {
        $this->rememberVerificationReturnUrl($ticket);

        $ticket->load('booking');

        if (!$ticket->booking) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Không tìm thấy thông tin đặt vé.'
                );
        }

        if ($ticket->booking->payment_status !== 'paid') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé chưa thanh toán nên không thể nhận diện.'
                );
        }

        if ($ticket->ticket_status === 'used') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách này đã được xác nhận trước đó.'
                );
        }

        if ($ticket->ticket_status !== 'active') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không ở trạng thái hoạt động.'
                );
        }

        /*
         * Kiểm tra thời gian trước khi mở camera.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        if (!$ticket->face_image) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách chưa đăng ký khuôn mặt.'
                );
        }

        $verification = session(
            'employee_face_verified_' . $ticket->id
        );

        $verified = false;

        $similarity = null;

        if (
            is_array($verification)
            &&
            isset(
                $verification['employee_id'],
                $verification['verified_at']
            )
            &&
            (int) $verification['employee_id']
                === (int) Auth::id()
            &&
            now()->timestamp
                - (int) $verification['verified_at']
                <= 300
        ) {
            $verified = true;

            $similarity =
                $verification['similarity'] ?? null;

            $ticket->load([
                'booking.user',
                'flight.departureAirport',
                'flight.arrivalAirport',
                'flight.aircraft',
                'flightSeat',
            ]);
        } else {
            session()->forget(
                'employee_face_verified_' . $ticket->id
            );
        }

        return view(
            'nhanvien.nhan-dien-khuon-mat',
            compact(
                'ticket',
                'verified',
                'similarity'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | XÁC THỰC KHUÔN MẶT
    |--------------------------------------------------------------------------
    |
    | Giữ nguyên Python, OpenCV, YuNet và SFace.
    |
    */

    public function verifyFace(
        Request $request,
        Ticket $ticket
    ) {
        $ticket->load('booking');

        session()->forget(
            'employee_face_verified_' . $ticket->id
        );

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return back()->with(
                'error',
                'Vé chưa được thanh toán.'
            );
        }

        if ($ticket->ticket_status !== 'active') {
            return back()->with(
                'error',
                'Vé hiện không ở trạng thái hoạt động.'
            );
        }

        /*
         * Kiểm tra thời gian trước khi chạy Python.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        if (!$ticket->face_image) {
            return back()->with(
                'error',
                'Không tìm thấy ảnh khuôn mặt đã đăng ký.'
            );
        }

        $request->validate(
            [
                'face_image' => [
                    'required',
                    'string',
                ],
            ],
            [
                'face_image.required' =>
                    'Vui lòng chụp khuôn mặt trước khi kiểm tra.',
            ]
        );

        $imageData =
            $request->input('face_image');

        if (!preg_match(
            '/^data:image\/(jpeg|jpg|png|webp);base64,/',
            $imageData,
            $matches
        )) {
            return back()->with(
                'error',
                'Dữ liệu ảnh vừa chụp không hợp lệ.'
            );
        }

        $extension = strtolower(
            $matches[1]
        );

        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        $base64Data = substr(
            $imageData,
            strpos($imageData, ',') + 1
        );

        $decodedImage = base64_decode(
            $base64Data,
            true
        );

        if ($decodedImage === false) {
            return back()->with(
                'error',
                'Không thể xử lý ảnh vừa chụp.'
            );
        }

        if (
            strlen($decodedImage)
            > 5 * 1024 * 1024
        ) {
            return back()->with(
                'error',
                'Ảnh khuôn mặt không được lớn hơn 5MB.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LƯU ẢNH TẠM THỜI
        |--------------------------------------------------------------------------
        */

        $temporaryDirectory = storage_path(
            'app/face-scans'
        );

        if (!is_dir($temporaryDirectory)) {
            mkdir(
                $temporaryDirectory,
                0755,
                true
            );
        }

        $temporaryPath =
            $temporaryDirectory
            . DIRECTORY_SEPARATOR
            . 'ticket_'
            . $ticket->id
            . '_'
            . uniqid()
            . '.'
            . $extension;

        $saved = file_put_contents(
            $temporaryPath,
            $decodedImage
        );

        if ($saved === false) {
            return back()->with(
                'error',
                'Không thể lưu ảnh vừa chụp.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ĐƯỜNG DẪN ẢNH ĐÃ ĐĂNG KÝ
        |--------------------------------------------------------------------------
        */

        $registeredRelativePath =
            ltrim(
                str_replace(
                    '\\',
                    '/',
                    $ticket->face_image
                ),
                '/'
            );

        $registeredPath = public_path(
            $registeredRelativePath
        );

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN MODEL YUNET
        |--------------------------------------------------------------------------
        */

        $detectorModel = storage_path(
            'app/face-models/face_detection_yunet_2023mar.onnx'
        );

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN MODEL SFACE
        |--------------------------------------------------------------------------
        */

        $recognizerModel = storage_path(
            'app/face-models/face_recognition_sface_2021dec.onnx'
        );

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN ĐƯỜNG DẪN PYTHON
        |--------------------------------------------------------------------------
        */

        $scriptPath = base_path(
            'python/face_verify.py'
        );

        $pythonPath =
            'C:\Users\tring\AppData\Local\Programs\Python\Python312\python.exe';

        if (!file_exists($pythonPath)) {
            @unlink($temporaryPath);

            return back()->with(
                'error',
                'Không tìm thấy Python tại đường dẫn đã cấu hình.'
            );
        }

        if (!file_exists($registeredPath)) {
            @unlink($temporaryPath);

            return back()->with(
                'error',
                'Không tìm thấy ảnh khuôn mặt đã đăng ký.'
            );
        }

        if (!file_exists($detectorModel)) {
            @unlink($temporaryPath);

            return back()->with(
                'error',
                'Không tìm thấy model YuNet.'
            );
        }

        if (!file_exists($recognizerModel)) {
            @unlink($temporaryPath);

            return back()->with(
                'error',
                'Không tìm thấy model SFace.'
            );
        }

        if (!file_exists($scriptPath)) {
            @unlink($temporaryPath);

            return back()->with(
                'error',
                'Không tìm thấy file face_verify.py.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | THỰC THI PYTHON NHẬN DIỆN KHUÔN MẶT
        |--------------------------------------------------------------------------
        */

        $command =
            escapeshellarg($pythonPath)
            . ' '
            . escapeshellarg($scriptPath)
            . ' '
            . escapeshellarg($registeredPath)
            . ' '
            . escapeshellarg($temporaryPath)
            . ' '
            . escapeshellarg($detectorModel)
            . ' '
            . escapeshellarg($recognizerModel);

        $output = [];

        $exitCode = 0;

        exec(
            $command . ' 2>&1',
            $output,
            $exitCode
        );

        @unlink($temporaryPath);

        $rawOutput = trim(
            implode("\n", $output)
        );

        $result = json_decode(
            $rawOutput,
            true
        );

        /*
        |--------------------------------------------------------------------------
        | XỬ LÝ KẾT QUẢ NHẬN DIỆN
        |--------------------------------------------------------------------------
        */

        if (!is_array($result)) {
            return back()->with(
                'error',
                'Python trả về lỗi: '
                . ($rawOutput !== ''
                    ? $rawOutput
                    : 'Không có dữ liệu phản hồi.')
            );
        }

        if (
            !($result['success'] ?? false)
        ) {
            return back()->with(
                'error',
                $result['message']
                ?? 'Không thể xử lý khuôn mặt.'
            );
        }

        if (
            !($result['matched'] ?? false)
        ) {
            return back()
                ->with(
                    'error',
                    'Khuôn mặt không khớp. Vui lòng chụp lại.'
                )
                ->with(
                    'similarity',
                    $result['similarity'] ?? null
                );
        }

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA LẠI THỜI GIAN SAU KHI PYTHON XỬ LÝ
        |--------------------------------------------------------------------------
        */

        $ticket->refresh();

        if ($ticket->ticket_status !== 'active') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không còn đủ điều kiện check-in.'
                );
        }

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        /*
        |--------------------------------------------------------------------------
        | LƯU KẾT QUẢ XÁC THỰC VÀO SESSION
        |--------------------------------------------------------------------------
        */

        session()->put(
            'employee_face_verified_' . $ticket->id,
            [
                'employee_id' => Auth::id(),
                'verified_at' => now()->timestamp,
                'similarity' =>
                    $result['similarity'] ?? null,
            ]
        );

        return redirect()
            ->route(
                'nhanvien.tickets.face',
                $ticket
            )
            ->with(
                'success',
                'Nhận diện khuôn mặt thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | XÁC NHẬN CHECK-IN BẰNG KHUÔN MẶT
    |--------------------------------------------------------------------------
    */

    public function confirm(Ticket $ticket)
    {
        $ticket->load('booking');

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return back()->with(
                'error',
                'Vé chưa được thanh toán nên không thể xác nhận.'
            );
        }

        if ($ticket->ticket_status === 'used') {
            return back()->with(
                'error',
                'Hành khách này đã được xác nhận trước đó.'
            );
        }

        if ($ticket->ticket_status === 'cancelled') {
            return back()->with(
                'error',
                'Vé đã bị hủy nên không thể xác nhận.'
            );
        }

        if ($ticket->ticket_status !== 'active') {
            return back()->with(
                'error',
                'Vé hiện không hợp lệ.'
            );
        }

        /*
         * Kiểm tra thời gian tại bước xác nhận cuối cùng.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {

            session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        $verification = session(
            'employee_face_verified_' . $ticket->id
        );

        $verified =
            is_array($verification)
            &&
            isset(
                $verification['employee_id'],
                $verification['verified_at']
            )
            &&
            (int) $verification['employee_id']
                === (int) Auth::id()
            &&
            now()->timestamp
                - (int) $verification['verified_at']
                <= 300;

        if (!$verified) {
            session()->forget(
                'employee_face_verified_' . $ticket->id
            );

            return redirect()
                ->route(
                    'nhanvien.tickets.face',
                    $ticket
                )
                ->with(
                    'error',
                    'Bạn phải nhận diện khuôn mặt thành công trước khi xác nhận hành khách.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI VÉ
        |--------------------------------------------------------------------------
        |
        | Giữ nguyên cơ chế cập nhật trạng thái.
        | Không thay đổi Middleware lưu lịch sử check-in.
        |
        */

        $ticket->update([
            'ticket_status' => 'used',
        ]);

        session()->forget(
            'employee_face_verified_' . $ticket->id
        );

        return redirect()
            ->to($this->verificationReturnUrl($ticket))
            ->with(
                'success',
                'Đã xác nhận hành khách '
                . $ticket->passenger_name
                . ' thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CHỌN PHƯƠNG THỨC XÁC THỰC
    |--------------------------------------------------------------------------
    */

    public function chooseVerification(Ticket $ticket)
    {
        $this->rememberVerificationReturnUrl($ticket);

        $ticket->load([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flightSeat',
        ]);

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé chưa được thanh toán.'
                );
        }

        if ($ticket->ticket_status === 'used') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách này đã được xác nhận trước đó.'
                );
        }

        if ($ticket->ticket_status !== 'active') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không hợp lệ.'
                );
        }

        /*
         * Chặn khi chưa mở hoặc đã đóng check-in.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        return view(
            'nhanvien.chon-cach-xac-nhan',
            compact('ticket')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GIAO DIỆN XÁC THỰC THỦ CÔNG
    |--------------------------------------------------------------------------
    */

    public function manualVerification(Ticket $ticket)
    {
        $this->rememberVerificationReturnUrl($ticket);

        $ticket->load([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ]);

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé chưa được thanh toán.'
                );
        }

        if ($ticket->ticket_status === 'used') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách này đã được xác nhận trước đó.'
                );
        }

        if ($ticket->ticket_status === 'cancelled') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé đã bị hủy nên không thể xác nhận.'
                );
        }

        if ($ticket->ticket_status !== 'active') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không hợp lệ.'
                );
        }

        /*
         * Kiểm tra thời gian check-in.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        $verification = session(
            'employee_manual_verified_' . $ticket->id
        );

        $manualVerified =
            is_array($verification)
            &&
            isset(
                $verification['employee_id'],
                $verification['verified_at'],
                $verification['identity_number']
            )
            &&
            (int) $verification['employee_id']
                === (int) Auth::id()
            &&
            now()->timestamp
                - (int) $verification['verified_at']
                <= 300
            &&
            strcasecmp(
                trim((string) $verification['identity_number']),
                trim((string) $ticket->identity_number)
            ) === 0;

        if (!$manualVerified) {
            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );
        }

        return view(
            'nhanvien.xac-nhan-thu-cong',
            compact(
                'ticket',
                'manualVerified'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA CCCD / HỘ CHIẾU
    |--------------------------------------------------------------------------
    */

    public function checkManual(
        Request $request,
        Ticket $ticket
    ) {
        $ticket->load([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ]);

        session()->forget(
            'employee_manual_verified_' . $ticket->id
        );

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé chưa được thanh toán nên không thể kiểm tra.'
                );
        }

        if ($ticket->ticket_status === 'used') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách này đã được xác nhận trước đó.'
                );
        }

        if ($ticket->ticket_status === 'cancelled') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé đã bị hủy nên không thể kiểm tra.'
                );
        }

        if ($ticket->ticket_status !== 'active') {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không hợp lệ.'
                );
        }

        /*
         * Kiểm tra giờ trước khi đối chiếu CCCD.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        $request->validate(
            [
                'identity_number' => [
                    'required',
                    'string',
                    'max:50',
                ],
            ],
            [
                'identity_number.required' =>
                    'Vui lòng nhập CCCD / Hộ chiếu của hành khách.',
            ]
        );

        $identityNumber = trim(
            (string) $request->input('identity_number')
        );

        $ticketIdentityNumber = trim(
            (string) $ticket->identity_number
        );

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN ĐỐI CHIẾU CCCD / HỘ CHIẾU
        |--------------------------------------------------------------------------
        */

        if (
            $ticketIdentityNumber === ''
            ||
            strcasecmp(
                $identityNumber,
                $ticketIdentityNumber
            ) !== 0
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'CCCD / Hộ chiếu không khớp với thông tin hành khách.'
                );
        }

        session()->put(
            'employee_manual_verified_' . $ticket->id,
            [
                'employee_id' => Auth::id(),
                'verified_at' => now()->timestamp,
                'identity_number' => $ticketIdentityNumber,
            ]
        );

        return redirect()
            ->route(
                'nhanvien.tickets.manual',
                $ticket->id
            )
            ->with(
                'success',
                'Thông tin hành khách đã được tìm thấy.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | XÁC NHẬN CHECK-IN THỦ CÔNG
    |--------------------------------------------------------------------------
    */

    public function confirmManual(Ticket $ticket)
    {
        $ticket->load([
            'booking',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'flight.aircraft',
            'flightSeat',
        ]);

        if (
            !$ticket->booking
            ||
            $ticket->booking->payment_status !== 'paid'
        ) {
            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé chưa được thanh toán nên không thể xác nhận.'
                );
        }

        if ($ticket->ticket_status === 'used') {
            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );

            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Hành khách này đã được xác nhận trước đó.'
                );
        }

        if ($ticket->ticket_status === 'cancelled') {
            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );

            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé đã bị hủy nên không thể xác nhận.'
                );
        }

        if ($ticket->ticket_status !== 'active') {
            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );

            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with(
                    'error',
                    'Vé hiện không hợp lệ.'
                );
        }

        /*
         * Kiểm tra thời gian trước khi xác nhận cuối cùng.
         */

        $timeError = $this->checkInTimeError($ticket);

        if ($timeError !== null) {

            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );

            return redirect()
                ->to($this->verificationReturnUrl($ticket))
                ->with('error', $timeError);
        }

        $verification = session(
            'employee_manual_verified_' . $ticket->id
        );

        $manualVerified =
            is_array($verification)
            &&
            isset(
                $verification['employee_id'],
                $verification['verified_at'],
                $verification['identity_number']
            )
            &&
            (int) $verification['employee_id']
                === (int) Auth::id()
            &&
            now()->timestamp
                - (int) $verification['verified_at']
                <= 300
            &&
            strcasecmp(
                trim((string) $verification['identity_number']),
                trim((string) $ticket->identity_number)
            ) === 0;

        if (!$manualVerified) {
            session()->forget(
                'employee_manual_verified_' . $ticket->id
            );

            return redirect()
                ->route(
                    'nhanvien.tickets.manual',
                    $ticket->id
                )
                ->with(
                    'error',
                    'Vui lòng kiểm tra CCCD / Hộ chiếu trước khi xác nhận hành khách.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN CẬP NHẬT TRẠNG THÁI VÉ
        |--------------------------------------------------------------------------
        */

        $ticket->update([
            'ticket_status' => 'used',
        ]);

        session()->forget(
            'employee_manual_verified_' . $ticket->id
        );

        return redirect()
            ->to($this->verificationReturnUrl($ticket))
            ->with(
                'success',
                'Đã xác nhận hành khách '
                . $ticket->passenger_name
                . ' thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | GHI NHỚ TRANG QUAY LẠI SAU KHI XÁC THỰC
    |--------------------------------------------------------------------------
    |
    | Giữ nguyên các trang quay lại.
    | Giữ nguyên bộ lọc và tham số ngày bay.
    |
    */

    private function rememberVerificationReturnUrl(Ticket $ticket): void
    {
        $previousUrl = request()->headers->get('referer');

        if (!is_string($previousUrl) || $previousUrl === '') {
            return;
        }

        $previous = parse_url($previousUrl);

        if (!is_array($previous)) {
            return;
        }

        $allowedUrls = [
            route('nhanvien.tickets.index'),
            route('nhanvien.tickets.search'),
            route('nhanvien.passengers.unchecked'),
            route('nhanvien.flights.passengers', $ticket->flight_id),
        ];

        foreach ($allowedUrls as $allowedUrl) {
            $allowed = parse_url($allowedUrl);

            $previousPort = $previous['port']
                ?? (($previous['scheme'] ?? '') === 'https' ? 443 : 80);

            $allowedPort = $allowed['port']
                ?? (($allowed['scheme'] ?? '') === 'https' ? 443 : 80);

            if (
                strtolower($previous['scheme'] ?? '')
                    !== strtolower($allowed['scheme'] ?? '')
                ||
                strtolower($previous['host'] ?? '')
                    !== strtolower($allowed['host'] ?? '')
                ||
                $previousPort !== $allowedPort
                ||
                rtrim($previous['path'] ?? '/', '/')
                    !== rtrim($allowed['path'] ?? '/', '/')
            ) {
                continue;
            }

            $returnUrl = $allowedUrl;

            if (isset($previous['query']) && $previous['query'] !== '') {
                $returnUrl .= '?' . $previous['query'];
            }

            session()->put(
                'employee_verification_return_' . $ticket->id,
                $returnUrl
            );

            return;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LẤY ĐƯỜNG DẪN QUAY LẠI
    |--------------------------------------------------------------------------
    */

    private function verificationReturnUrl(Ticket $ticket): string
    {
        $returnUrl = session(
            'employee_verification_return_' . $ticket->id
        );

        if (is_string($returnUrl) && $returnUrl !== '') {
            return $returnUrl;
        }

        return route('nhanvien.tickets.index');
    }
}