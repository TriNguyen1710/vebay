<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_id',
        'sender_id',
        'title',
        'message',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | PHÂN LOẠI THÔNG BÁO ADMIN
    |--------------------------------------------------------------------------
    */

    public const ADMIN_SECTIONS = [
        'admin.trang-chu' => 'Tổng quan',
        'admin.bookings.index' => 'Quản lý vé',
        'admin.users.index' => 'Quản lý người dùng',
        'admin.employees.index' => 'Quản lý nhân viên',
        'admin.payment-reviews.index' => 'Đối soát thanh toán',
        'admin.flights.index' => 'Quản lý chuyến bay',
        'admin.check-ins.index' => 'Lịch sử check-in',
        'admin.airports.index' => 'Quản lý sân bay',
        'admin.aircraft.index' => 'Quản lý máy bay',
        'admin.baggage.index' => 'Quản lý hành lý',
    ];

    public function adminSection(): string
    {
        return match (trim((string) $this->title)) {

            'Yêu cầu đối soát thanh toán mới',
            'Đối soát thanh toán được duyệt',
            'Kết quả đối soát thanh toán'
                => 'admin.payment-reviews.index',

            'Có người dùng mới',
            'Có khách hàng đăng ký tài khoản mới',
            'Thông báo người dùng'
                => 'admin.users.index',

            'Có nhân viên mới',
            'Thông báo nhân viên'
                => 'admin.employees.index',

            'Thông báo chuyến bay',
            'Chuyến bay thay đổi',
            'Chuyến bay bị hủy'
                => 'admin.flights.index',

            'Thông báo check-in',
            'Hành khách đã check-in'
                => 'admin.check-ins.index',

            'Thông báo sân bay'
                => 'admin.airports.index',

            'Thông báo máy bay'
                => 'admin.aircraft.index',

            'Thông báo hành lý'
                => 'admin.baggage.index',

            'Có đơn đặt vé mới',
            'Thanh toán thành công',
            'Khách hàng đã đổi vé',
            'Khách hàng đã hủy vé',
            'Có yêu cầu hoàn tiền mới',
            'Đơn đã tự động hủy'
                => 'admin.bookings.index',

            default => $this->ticket_id
                ? 'admin.bookings.index'
                : 'admin.trang-chu',
        };
    }

    public function adminSectionLabel(): string
    {
        return self::ADMIN_SECTIONS[$this->adminSection()]
            ?? 'Tổng quan';
    }

    /*
    |--------------------------------------------------------------------------
    | KHÁCH HÀNG NHẬN THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NHÂN VIÊN GỬI THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    public function sender()
    {
        return $this->belongsTo(
            User::class,
            'sender_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VÉ LIÊN QUAN
    |--------------------------------------------------------------------------
    */

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
