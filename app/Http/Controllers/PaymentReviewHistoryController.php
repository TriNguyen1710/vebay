<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentReviewHistoryController extends Controller
{
    public function index(Request $request)
    {
        // Chỉ khách hàng mới được truy cập.
        abort_unless(
            $request->user()->role === 'user',
            403
        );

        // Lọc theo trạng thái.
        $data = $request->validate([
            'status' => [
                'nullable',
                'in:pending,approved,rejected'
            ],
        ]);

        $status = $data['status'] ?? null;

        // Chỉ lấy yêu cầu của người đang đăng nhập.
        $query = DB::table('payment_review_requests')
            ->where(
                'user_id',
                $request->user()->id
            );

        // Đếm theo từng trạng thái.
        $counts = (clone $query)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Danh sách yêu cầu, mới nhất trước.
        $reviews = (clone $query)
            ->when(
                $status,
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'user.payment-reviews.mine',
            compact(
                'reviews',
                'counts',
                'status'
            )
        );
    }
}
