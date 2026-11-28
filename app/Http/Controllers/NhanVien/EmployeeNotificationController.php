<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class EmployeeNotificationController extends Controller
{
    /*
     * PHÂN LOẠI THÔNG BÁO NHÂN VIÊN.
     */

    public const SECTIONS = [

        'nhanvien.trang-chu'
            => 'Tổng quan',

        'nhanvien.tickets.index'
            => 'Tra cứu vé',

        'nhanvien.passengers.unchecked'
            => 'Hành khách chưa kiểm tra',

        'nhanvien.flights.index'
            => 'Danh sách chuyến bay',

        'nhanvien.check-ins.index'
            => 'Lịch sử check-in',

        'profile.edit'
            => 'Thông tin cá nhân',

        'nhanvien.tickets.statistics'
            => 'Thống kê vé',
    ];

    public static function section(
        Notification $notice
    ): string {

        return match ($notice->title) {

            'Có hành khách mới cần kiểm tra'
                => 'nhanvien.passengers.unchecked',

            'Hành khách đã đổi chuyến bay',
            'Hành khách đã hủy vé',
            'Có chuyến bay mới',
            'Thông tin chuyến bay thay đổi'
                => 'nhanvien.flights.index',

            'Check-in hành khách thành công'
                => 'nhanvien.check-ins.index',

            'Thông báo tài khoản nhân viên'
                => 'profile.edit',

            default => $notice->ticket_id
                ? 'nhanvien.tickets.index'
                : 'nhanvien.trang-chu',
        };
    }

    /*
     * ĐỌC THÔNG BÁO.
     *
     * one: Đánh dấu một thông báo.
     * all: Đánh dấu tất cả.
     * open: Đọc và mở đúng chức năng.
     */

    public function read(Request $request)
    {
        abort_unless(
            $request->user()?->role === 'nhanvien',
            403
        );

        $data = $request->validate([

            'mode' => [
                'required',
                'in:one,all,open',
            ],

            'notification_id' => [
                'required_unless:mode,all',
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        /*
         * Chỉ được đọc thông báo thuộc
         * tài khoản đang đăng nhập.
         */

        $query = Notification::where(
            'user_id',
            $request->user()->id
        );

        /*
         * ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC.
         */

        if ($data['mode'] === 'all') {

            $query->where(
                'status',
                'unread'
            )->update([
                'status' => 'read',
            ]);

            return back()->with(
                'vj_employee_notice_open',
                true
            );
        }

        /*
         * ĐÁNH DẤU MỘT THÔNG BÁO.
         */

        $notice = $query->findOrFail(
            $data['notification_id']
        );

        $notice->update([
            'status' => 'read',
        ]);

        if ($data['mode'] === 'one') {

            return back()->with(
                'vj_employee_notice_open',
                true
            );
        }

        /*
         * MỞ CHỨC NĂNG TƯƠNG ỨNG.
         */

        $section = self::section($notice);

        if ($section === 'nhanvien.flights.index') {

            $flight = $notice->ticket?->flight;

            if ($flight) {

                return redirect()->route(
                    $section,
                    [
                        'keyword' => $flight->flight_code,

                        'flight_date' =>
                            $flight->flight_date?->format('Y-m-d'),
                    ]
                );
            }

            return redirect()->route(
                $section,
                ['flight_date' => '']
            );
        }

        return redirect()->route($section);
    }
}
