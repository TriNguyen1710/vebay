<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Flight extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | QUY ĐỊNH THỜI GIAN NGHIỆP VỤ
    |--------------------------------------------------------------------------
    */

    public const TIMEZONE = 'Asia/Ho_Chi_Minh';

    public const BOOKING_HOLD_MINUTES = 30;

    public const BOOKING_CLOSE_MINUTES = 60;

    public const CHECKIN_OPEN_MINUTES = 120;

    public const CHECKIN_CLOSE_MINUTES = 40;

    protected $fillable = [
        'flight_code',
        'aircraft_id',
        'departure_airport_id',
        'arrival_airport_id',
        'flight_date',
        'departure_time',
        'arrival_time',
        'price',
        'vip_surcharge',
        'status',
    ];

    protected $casts = [
        'flight_date' => 'date',
        'price' => 'decimal:0',
        'vip_surcharge' => 'decimal:0',
    ];


    /*
    |--------------------------------------------------------------------------
    | MÁY BAY
    |--------------------------------------------------------------------------
    */

    public function aircraft()
    {
        return $this->belongsTo(
            Aircraft::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SÂN BAY ĐI
    |--------------------------------------------------------------------------
    */

    public function departureAirport()
    {
        return $this->belongsTo(
            Airport::class,
            'departure_airport_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SÂN BAY ĐẾN
    |--------------------------------------------------------------------------
    */

    public function arrivalAirport()
    {
        return $this->belongsTo(
            Airport::class,
            'arrival_airport_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GHẾ CỦA CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function flightSeats()
    {
        return $this->hasMany(
            FlightSeat::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | VÉ CỦA CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    public function tickets()
    {
        return $this->hasMany(
            Ticket::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GIÁ VÉ VIP
    |--------------------------------------------------------------------------
    */

    public function getVipPriceAttribute()
    {
        return
            $this->price
            +
            $this->vip_surcharge;
    }


    /*
    |--------------------------------------------------------------------------
    | NGÀY GIỜ KHỞI HÀNH
    |--------------------------------------------------------------------------
    */

    public function departureDateTime(): Carbon
    {
        return Carbon::parse(
            $this->flight_date->format('Y-m-d')
            . ' '
            . $this->departure_time,
            self::TIMEZONE
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NGÀY GIỜ ĐẾN
    |--------------------------------------------------------------------------
    |
    | Nếu giờ đến nhỏ hơn giờ khởi hành thì
    | chuyến bay được tính là đến vào ngày hôm sau.
    |
    */

    public function arrivalDateTime(): Carbon
    {
        $departure = $this->departureDateTime();

        $arrival = Carbon::parse(
            $this->flight_date->format('Y-m-d')
            . ' '
            . $this->arrival_time,
            self::TIMEZONE
        );

        if ($arrival->lt($departure)) {
            $arrival->addDay();
        }

        return $arrival;
    }


    /*
    |--------------------------------------------------------------------------
    | THỜI GIAN ĐÓNG ĐẶT VÉ
    |--------------------------------------------------------------------------
    |
    | Đóng đặt vé trước giờ khởi hành 60 phút.
    |
    */

    public function bookingClosesAt(): Carbon
    {
        return $this->departureDateTime()
            ->subMinutes(
                self::BOOKING_CLOSE_MINUTES
            );
    }


    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA THỜI GIAN ĐẶT VÉ
    |--------------------------------------------------------------------------
    */

    public function isWithinBookingTime(): bool
    {
        return Carbon::now(self::TIMEZONE)
            ->lt(
                $this->bookingClosesAt()
            );
    }


    /*
    |--------------------------------------------------------------------------
    | LỌC CHUYẾN BAY CÒN THỜI GIAN ĐẶT VÉ
    |--------------------------------------------------------------------------
    |
    | So sánh cả ngày và giờ khởi hành.
    | Áp dụng cho chuyến trong ngày, ngày tương lai
    | và trường hợp đặt vé qua nửa đêm.
    |
    */

    public function scopeWithinBookingTime($query)
    {
        $cutoff = Carbon::now(self::TIMEZONE)
            ->addMinutes(
                self::BOOKING_CLOSE_MINUTES
            );

        return $query->where(function ($query) use ($cutoff) {

            $query->whereDate(
                'flight_date',
                '>',
                $cutoff->toDateString()
            )

            ->orWhere(function ($query) use ($cutoff) {

                $query->whereDate(
                    'flight_date',
                    $cutoff->toDateString()
                )

                ->whereTime(
                    'departure_time',
                    '>',
                    $cutoff->format('H:i:s')
                );
            });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | THỜI GIAN MỞ CHECK-IN
    |--------------------------------------------------------------------------
    |
    | Mở check-in trước giờ khởi hành 120 phút.
    |
    */

    public function checkInOpensAt(): Carbon
    {
        return $this->departureDateTime()
            ->subMinutes(
                self::CHECKIN_OPEN_MINUTES
            );
    }


    /*
    |--------------------------------------------------------------------------
    | THỜI GIAN ĐÓNG CHECK-IN
    |--------------------------------------------------------------------------
    |
    | Đóng check-in trước giờ khởi hành 40 phút.
    |
    */

    public function checkInClosesAt(): Carbon
    {
        return $this->departureDateTime()
            ->subMinutes(
                self::CHECKIN_CLOSE_MINUTES
            );
    }


    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA KHUNG GIỜ CHECK-IN
    |--------------------------------------------------------------------------
    */

    public function isWithinCheckInTime(): bool
    {
        $now = Carbon::now(self::TIMEZONE);

        return $now->gte(
            $this->checkInOpensAt()
        )

        && $now->lt(
            $this->checkInClosesAt()
        );
    }
}