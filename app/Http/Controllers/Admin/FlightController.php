<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aircraft;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FlightController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $flights = Flight::with([
            'aircraft',
            'departureAirport',
            'arrivalAirport',
            'flightSeats',
        ])
            ->orderByDesc('flight_date')
            ->orderBy('departure_time')
            ->get();

        return view(
            'admin.flights.index',
            compact('flights')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GIAO DIỆN THÊM CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $airports = Airport::where('status', 1)
            ->orderBy('city')
            ->get();

        $aircraft = Aircraft::where('status', 1)
            ->orderBy('code')
            ->get();

        return view(
            'admin.flights.create',
            compact('airports', 'aircraft')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | THÊM CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'flight_code' =>
                'required|string|max:50|unique:flights,flight_code',

            'aircraft_id' =>
                'required|exists:aircraft,id',

            'departure_airport_id' =>
                'required|exists:airports,id|different:arrival_airport_id',

            'arrival_airport_id' =>
                'required|exists:airports,id|different:departure_airport_id',

            'flight_date' =>
                'required|date_format:Y-m-d',

            'departure_time' =>
                'required|date_format:H:i,H:i:s',

            'arrival_time' =>
                'required|date_format:H:i,H:i:s',

            'price' =>
                'required|numeric|min:0',

            'vip_surcharge' =>
                'required|numeric|min:0',

            'status' =>
                'required|in:open,closed,cancelled,completed',

        ], [

            'flight_code.required' =>
                'Vui lòng nhập mã chuyến bay.',

            'flight_code.unique' =>
                'Mã chuyến bay đã tồn tại.',

            'aircraft_id.required' =>
                'Vui lòng chọn máy bay.',

            'aircraft_id.exists' =>
                'Máy bay không tồn tại.',

            'departure_airport_id.required' =>
                'Vui lòng chọn sân bay đi.',

            'departure_airport_id.different' =>
                'Sân bay đi và sân bay đến phải khác nhau.',

            'arrival_airport_id.required' =>
                'Vui lòng chọn sân bay đến.',

            'arrival_airport_id.different' =>
                'Sân bay đến và sân bay đi phải khác nhau.',

            'flight_date.required' =>
                'Vui lòng chọn ngày bay.',

            'flight_date.date_format' =>
                'Ngày bay không hợp lệ.',

            'departure_time.required' =>
                'Vui lòng nhập giờ khởi hành.',

            'departure_time.date_format' =>
                'Giờ khởi hành không hợp lệ.',

            'arrival_time.required' =>
                'Vui lòng nhập giờ đến.',

            'arrival_time.date_format' =>
                'Giờ đến không hợp lệ.',

            'price.required' =>
                'Vui lòng nhập giá vé Phổ thông.',

            'price.numeric' =>
                'Giá vé Phổ thông phải là số.',

            'price.min' =>
                'Giá vé Phổ thông không được nhỏ hơn 0.',

            'vip_surcharge.required' =>
                'Vui lòng nhập phụ thu VIP.',

            'vip_surcharge.numeric' =>
                'Phụ thu VIP phải là số.',

            'vip_surcharge.min' =>
                'Phụ thu VIP không được nhỏ hơn 0.',

            'status.required' =>
                'Vui lòng chọn trạng thái chuyến bay.',

        ]);

        /*
         * Kiểm tra thời gian thực trước khi tạo chuyến.
         */

        $validated = $this->validateFlightTime(
            $validated
        );

        /*
         * Giữ nguyên tạo chuyến bay và sinh sơ đồ ghế.
         */

        DB::transaction(function () use ($validated) {

            $flight = Flight::create($validated);

            $this->generateSeats($flight);

        });

        return redirect()
            ->route('admin.flights.index')
            ->with(
                'success',
                'Thêm chuyến bay thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | GIAO DIỆN SỬA CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function edit(Flight $flight)
    {
        $airports = Airport::where('status', 1)
            ->orderBy('city')
            ->get();

        $aircraft = Aircraft::where('status', 1)
            ->orderBy('code')
            ->get();

        return view(
            'admin.flights.edit',
            compact(
                'flight',
                'airports',
                'aircraft'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CẬP NHẬT CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Flight $flight
    ) {
        $validated = $request->validate([

            'flight_code' =>
                'required|string|max:50|unique:flights,flight_code,'
                . $flight->id,

            'aircraft_id' =>
                'required|exists:aircraft,id',

            'departure_airport_id' =>
                'required|exists:airports,id|different:arrival_airport_id',

            'arrival_airport_id' =>
                'required|exists:airports,id|different:departure_airport_id',

            'flight_date' =>
                'required|date_format:Y-m-d',

            'departure_time' =>
                'required|date_format:H:i,H:i:s',

            'arrival_time' =>
                'required|date_format:H:i,H:i:s',

            'price' =>
                'required|numeric|min:0',

            'vip_surcharge' =>
                'required|numeric|min:0',

            'status' =>
                'required|in:open,closed,cancelled,completed',

        ], [

            'flight_code.required' =>
                'Vui lòng nhập mã chuyến bay.',

            'flight_code.unique' =>
                'Mã chuyến bay đã tồn tại.',

            'aircraft_id.required' =>
                'Vui lòng chọn máy bay.',

            'aircraft_id.exists' =>
                'Máy bay không tồn tại.',

            'departure_airport_id.required' =>
                'Vui lòng chọn sân bay đi.',

            'departure_airport_id.different' =>
                'Sân bay đi và sân bay đến phải khác nhau.',

            'arrival_airport_id.required' =>
                'Vui lòng chọn sân bay đến.',

            'arrival_airport_id.different' =>
                'Sân bay đến và sân bay đi phải khác nhau.',

            'flight_date.required' =>
                'Vui lòng chọn ngày bay.',

            'flight_date.date_format' =>
                'Ngày bay không hợp lệ.',

            'departure_time.required' =>
                'Vui lòng nhập giờ khởi hành.',

            'departure_time.date_format' =>
                'Giờ khởi hành không hợp lệ.',

            'arrival_time.required' =>
                'Vui lòng nhập giờ đến.',

            'arrival_time.date_format' =>
                'Giờ đến không hợp lệ.',

            'price.required' =>
                'Vui lòng nhập giá vé Phổ thông.',

            'price.numeric' =>
                'Giá vé Phổ thông phải là số.',

            'price.min' =>
                'Giá vé Phổ thông không được nhỏ hơn 0.',

            'vip_surcharge.required' =>
                'Vui lòng nhập phụ thu VIP.',

            'vip_surcharge.numeric' =>
                'Phụ thu VIP phải là số.',

            'vip_surcharge.min' =>
                'Phụ thu VIP không được nhỏ hơn 0.',

            'status.required' =>
                'Vui lòng chọn trạng thái chuyến bay.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA THỜI GIAN CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        $validated = $this->validateFlightTime(
            $validated,
            $flight
        );

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN KIỂM TRA ĐỔI MÁY BAY
        |--------------------------------------------------------------------------
        */

        $oldAircraftId = $flight->aircraft_id;

        $hasBookedSeats = $flight->flightSeats()
            ->where('status', 'booked')
            ->exists();

        if (
            $oldAircraftId != $validated['aircraft_id']
            && $hasBookedSeats
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'aircraft_id' =>
                        'Không thể đổi máy bay vì chuyến bay đã có ghế được đặt.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | GIỮ NGUYÊN CẬP NHẬT VÀ TẠO LẠI SƠ ĐỒ GHẾ
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $flight,
            $validated,
            $oldAircraftId
        ) {

            $flight->update($validated);

            if ($oldAircraftId != $flight->aircraft_id) {

                $flight->flightSeats()->delete();

                $this->generateSeats($flight);

            }

        });

        return redirect()
            ->route('admin.flights.index')
            ->with(
                'success',
                'Cập nhật chuyến bay thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | XÓA CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function destroy(Flight $flight)
    {
        $hasBookedSeats = $flight->flightSeats()
            ->where('status', 'booked')
            ->exists();

        if ($hasBookedSeats) {

            return back()->with(
                'error',
                'Không thể xóa chuyến bay vì đã có ghế được đặt.'
            );

        }

        $flight->delete();

        return redirect()
            ->route('admin.flights.index')
            ->with(
                'success',
                'Xóa chuyến bay thành công.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA NGÀY GIỜ CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    private function validateFlightTime(
        array $validated,
        ?Flight $flight = null
    ): array {
        $timezone = Flight::TIMEZONE;

        $now = Carbon::now($timezone);

        /*
        |--------------------------------------------------------------------------
        | CHUẨN HÓA GIỜ
        |--------------------------------------------------------------------------
        */

        $validated['departure_time'] =
            Carbon::parse(
                $validated['departure_time'],
                $timezone
            )->format('H:i:s');

        $validated['arrival_time'] =
            Carbon::parse(
                $validated['arrival_time'],
                $timezone
            )->format('H:i:s');

        /*
        |--------------------------------------------------------------------------
        | NGÀY GIỜ KHỞI HÀNH
        |--------------------------------------------------------------------------
        */

        $departureAt = Carbon::parse(
            $validated['flight_date']
            . ' '
            . $validated['departure_time'],
            $timezone
        );

        /*
        |--------------------------------------------------------------------------
        | NGÀY GIỜ ĐẾN
        |--------------------------------------------------------------------------
        */

        $arrivalAt = Carbon::parse(
            $validated['flight_date']
            . ' '
            . $validated['arrival_time'],
            $timezone
        );

        /*
         * Không cho giờ đến trùng giờ khởi hành.
         */

        if ($arrivalAt->eq($departureAt)) {

            throw ValidationException::withMessages([
                'arrival_time' =>
                    'Giờ đến không được trùng giờ khởi hành.',
            ]);

        }

        /*
         * Nếu giờ đến nhỏ hơn giờ khởi hành,
         * hiểu là chuyến bay đến vào ngày hôm sau.
         */

        if ($arrivalAt->lt($departureAt)) {

            $arrivalAt->addDay();

        }

        /*
        |--------------------------------------------------------------------------
        | XÁC ĐỊNH ADMIN CÓ THAY ĐỔI LỊCH BAY HAY KHÔNG
        |--------------------------------------------------------------------------
        */

        $scheduleChanged = true;

        if ($flight !== null) {

            $oldDepartureAt =
                $flight->departureDateTime();

            $oldArrivalAt =
                $flight->arrivalDateTime();

            $scheduleChanged =
                !$departureAt->eq($oldDepartureAt)
                || !$arrivalAt->eq($oldArrivalAt);

        }

        /*
        |--------------------------------------------------------------------------
        | KHÔNG TẠO HOẶC ĐỔI LỊCH BAY VỀ QUÁ KHỨ
        |--------------------------------------------------------------------------
        */

        if ($flight === null || $scheduleChanged) {

            if (
                $departureAt->toDateString()
                < $now->toDateString()
            ) {

                throw ValidationException::withMessages([
                    'flight_date' =>
                        'Ngày bay không được nhỏ hơn ngày hiện tại.',
                ]);

            }

            if ($departureAt->lte($now)) {

                throw ValidationException::withMessages([
                    'departure_time' =>
                        'Giờ khởi hành phải lớn hơn thời gian hiện tại.',
                ]);

            }

        }

        /*
        |--------------------------------------------------------------------------
        | KHÔNG THAY ĐỔI LỊCH BAY ĐÃ KHỞI HÀNH
        |--------------------------------------------------------------------------
        */

        if (
            $flight !== null
            && $scheduleChanged
            && $flight->departureDateTime()->lte($now)
        ) {

            throw ValidationException::withMessages([
                'departure_time' =>
                    'Không thể thay đổi lịch bay của chuyến đã đến giờ khởi hành.',
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | KHÔNG MỞ BÁN KHI ĐÃ ĐẾN HẠN ĐÓNG ĐẶT VÉ
        |--------------------------------------------------------------------------
        */

        $bookingClosesAt = $departureAt
            ->copy()
            ->subMinutes(
                Flight::BOOKING_CLOSE_MINUTES
            );

        if (
            $validated['status'] === 'open'
            && $now->gte($bookingClosesAt)
        ) {

            throw ValidationException::withMessages([
                'status' =>
                    'Không thể mở bán chuyến bay này. '
                    . 'Chuyến bay phải còn trên 60 phút trước giờ khởi hành. '
                    . 'Hạn đặt vé là '
                    . $bookingClosesAt->format('H:i - d/m/Y')
                    . '.',
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | KHÔNG HOÀN THÀNH CHUYẾN BAY TRƯỚC GIỜ ĐẾN
        |--------------------------------------------------------------------------
        */

        if (
            $validated['status'] === 'completed'
            && $now->lt($arrivalAt)
        ) {

            throw ValidationException::withMessages([
                'status' =>
                    'Chưa đến giờ hạ cánh dự kiến nên không thể chọn trạng thái hoàn thành.',
            ]);

        }

        return $validated;
    }

    /*
    |--------------------------------------------------------------------------
    | GIỮ NGUYÊN TẠO SƠ ĐỒ GHẾ
    |--------------------------------------------------------------------------
    */

    private function generateSeats(Flight $flight)
    {
        $flight->load('aircraft');

        $rows = $flight->aircraft->rows;

        $seatsPerRow =
            $flight->aircraft->seats_per_row;

        $seatLetters = range('A', 'Z');

        for ($row = 1; $row <= $rows; $row++) {

            for (
                $seatIndex = 0;
                $seatIndex < $seatsPerRow;
                $seatIndex++
            ) {

                $seatLetter =
                    $seatLetters[$seatIndex];

                $seatNumber =
                    $row . $seatLetter;

                /*
                 * Xác định vị trí ghế.
                 */

                if (
                    $seatIndex === 0
                    || $seatIndex === $seatsPerRow - 1
                ) {

                    $seatType = 'window';

                } elseif (
                    $seatsPerRow === 6
                    && ($seatIndex === 2 || $seatIndex === 3)
                ) {

                    $seatType = 'aisle';

                } else {

                    $seatType = 'middle';

                }

                /*
                 * Phân hạng ghế.
                 *
                 * Hàng 1 - 3: VIP.
                 * Hàng 4 trở đi: Phổ thông.
                 */

                $seatClass = $row <= 3
                    ? 'vip'
                    : 'economy';

                FlightSeat::create([

                    'flight_id' =>
                        $flight->id,

                    'seat_number' =>
                        $seatNumber,

                    'seat_type' =>
                        $seatType,

                    'seat_class' =>
                        $seatClass,

                    'status' =>
                        'available',

                ]);

            }

        }
    }
}