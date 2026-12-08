
@php
    /*
     * Giữ nguyên chế độ nhúng vào trang thanh toán:
     * Khi buttonOnly = true, chỉ hiển thị nút gửi yêu cầu.
     */
    $buttonOnly = $paymentReviewButtonOnly ?? false;
@endphp

@if($buttonOnly)

    @if(
        auth()->check()
        && auth()->user()->role === 'user'
        && (int) $booking->user_id === (int) auth()->id()
        && $booking->payment_status !== 'paid'
        && (int) data_get(session('receipt_check'), 'booking_id', 0) === (int) $booking->id
    )
        <section
            style="margin:18px 0;padding:20px;border:1px solid #dbe4ed;border-radius:10px;background:#fff"
        >
            <strong style="color:#003b70">
                Bạn đã chuyển tiền nhưng hóa đơn chưa được xác nhận?
            </strong>

            <p style="font-size:13px;line-height:1.7;margin:10px 0">
                Gửi yêu cầu để admin kiểm tra giao dịch với đơn đặt vé.
                Bạn không cần chuyển tiền lại.
            </p>

            <a
                href="{{ route('payment-reviews.customer', $booking->id) }}"
                style="display:inline-block;padding:12px 18px;border-radius:6px;background:#003b70;color:white;font-size:13px;font-weight:bold;text-decoration:none"
            >
                Yêu cầu kiểm tra thanh toán
            </a>
        </section>
    @endif

@else

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Yêu cầu kiểm tra thanh toán - Vietjet</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #003b70;
            --primary-dark: #00294f;
            --secondary: #f4b400;
            --success: #198754;
            --danger: #dc3545;
            --background: #f4f7fb;
            --white: #ffffff;
            --text: #253648;
            --muted: #718096;
            --border: #dce5ee;
        }

        body {
            background: var(--background);
            color: var(--text);
            font: 14px/1.6 Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* ========================================
           THANH THÔNG TIN VIETJET
        ======================================== */

        .top-bar {
            background: var(--primary-dark);
            color: white;
            font-size: 12px;
        }

        .top-bar-inner {
            max-width: 1240px;
            min-height: 36px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .top-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .top-bar a {
            color: #e7eef6;
        }

        .top-bar a:hover {
            color: #ffdc68;
        }

        /* ========================================
           HEADER
        ======================================== */

        .header {
            position: relative;
            z-index: 5;
            background: white;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        .navbar {
            max-width: 1240px;
            min-height: 76px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .logo {
            color: var(--primary);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .logo span {
            color: var(--secondary);
        }

        .nav-menu {
            display: flex;
            align-items: center;
        }

        .nav-link {
            display: inline-block;
            padding: 27px 14px;
            color: #293241;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            border-bottom-color: var(--secondary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 9px 14px;
            border: none;
            border-radius: 6px;
            background: var(--danger);
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #b92334;
        }

        /* ========================================
           BANNER
        ======================================== */

        .page-banner {
            min-height: 230px;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 31, 58, .96),
                    rgba(0, 59, 112, .56)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
            color: white;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 37px 20px 85px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #ffd568;
        }

        .breadcrumb span {
            color: #e3ebf4;
        }

        .page-banner h1 {
            margin-bottom: 9px;
            font-size: 34px;
            line-height: 1.3;
        }

        .page-banner p {
            max-width: 700px;
            color: #e2ebf4;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ========================================
           BỐ CỤC CHÍNH
        ======================================== */

        .main {
            position: relative;
            z-index: 2;
            width: min(1140px, calc(100% - 40px));
            margin: -48px auto 65px;
        }

        .page-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
            padding: 22px 25px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 6px 23px rgba(0, 32, 64, .08);
        }

        .page-summary h2 {
            color: var(--primary);
            font-size: 20px;
            margin-bottom: 4px;
        }

        .page-summary p {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .outline-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid #c6d9e7;
            border-radius: 6px;
            color: var(--primary);
            background: white;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .outline-btn:hover {
            background: #eef5fb;
        }

        /* ========================================
           THÔNG BÁO PHẢN HỒI
        ======================================== */

        .alert {
            margin-bottom: 18px;
            padding: 14px 18px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success {
            background: #edf8f2;
            border-color: #c9e8d6;
            color: #17643d;
        }

        .alert-error {
            background: #fff1f2;
            border-color: #f1c7cd;
            color: #9b2732;
        }

        /* ========================================
           BỐ CỤC FORM VÀ THÔNG TIN
        ======================================== */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 35, 68, .045);
        }

        .card-heading {
            padding: 20px 24px;
            border-bottom: 1px solid #e8edf2;
        }

        .card-heading h2 {
            color: var(--primary);
            font-size: 18px;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        .card-body {
            padding: 24px;
        }

        /* ========================================
           KHUNG GỬI YÊU CẦU
        ======================================== */

        .form-section-title {
            display: block;
            margin-bottom: 17px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #344a5e;
            font-size: 13px;
            font-weight: 700;
        }

        .required {
            color: var(--danger);
        }

        .upload-area {
            padding: 20px;
            border: 1px dashed #a9c4d8;
            border-radius: 9px;
            background: #f7fbfe;
        }

        .upload-title {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .upload-description {
            color: #71869a;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 14px;
        }

        input[type="file"] {
            display: block;
            width: 100%;
            padding: 9px;
            border: 1px solid #d4e1ec;
            border-radius: 7px;
            background: white;
            color: #34495b;
            font-size: 12px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            padding: 10px 14px;
            margin-right: 12px;
            background: #eaf2f9;
            border: 1px solid #d0e0ec;
            border-radius: 5px;
            color: var(--primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        input[type="file"]:hover::file-selector-button {
            background: #dcecf8;
        }

        .file-note {
            margin-top: 10px;
            color: #77899b;
            font-size: 11px;
        }

        .receipt-kept {
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid #cde5d8;
            border-radius: 7px;
            background: #f0faf4;
            color: #196b43;
            font-size: 12px;
            line-height: 1.7;
        }

        textarea {
            width: 100%;
            min-height: 140px;
            padding: 14px 16px;
            border: 1px solid #cddce8;
            border-radius: 8px;
            background: white;
            color: var(--text);
            font-size: 13px;
            line-height: 1.7;
            resize: vertical;
        }

        textarea:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 59, 112, .08);
        }

        textarea::placeholder {
            color: #93a0af;
        }

        .input-note {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .important-note {
            display: flex;
            gap: 12px;
            padding: 15px 17px;
            margin-bottom: 23px;
            border: 1px solid #eadcae;
            border-left: 3px solid var(--secondary);
            border-radius: 7px;
            background: #fffaec;
        }

        .important-note-mark {
            flex-shrink: 0;
            color: #986c0d;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.2;
        }

        .important-note p {
            color: #77633c;
            font-size: 12px;
            line-height: 1.75;
        }

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
            padding-top: 19px;
            border-top: 1px solid #e9eef3;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: white;
            border-color: #c9dce9;
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: #edf5fb;
        }

        /* ========================================
           KHUNG ĐANG CHỜ XỬ LÝ
        ======================================== */

        .pending-box {
            padding: 20px;
            border: 1px solid #d0e1ef;
            border-radius: 9px;
            background: #f3f8fc;
        }

        .pending-box h3 {
            color: var(--primary);
            font-size: 15px;
            margin-bottom: 8px;
        }

        .pending-box p {
            color: #587186;
            font-size: 12px;
            line-height: 1.8;
        }

        /* ========================================
           THÔNG TIN ĐƠN - BÊN PHẢI
        ======================================== */

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .booking-card-heading {
            padding: 19px 21px;
            background: var(--primary);
            color: white;
        }

        .booking-card-heading h2 {
            font-size: 17px;
            margin-bottom: 4px;
        }

        .booking-card-heading p {
            color: #d6e4f0;
            font-size: 11px;
        }

        .booking-summary {
            padding: 7px 20px 12px;
        }

        .booking-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .booking-row:last-child {
            border-bottom: 0;
        }

        .booking-row-label {
            color: #718196;
            font-size: 12px;
        }

        .booking-row-value {
            color: #263d51;
            font-size: 13px;
            font-weight: 800;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .booking-row-value.primary {
            color: var(--primary);
        }

        .booking-row-value.amount {
            color: #b42318;
            font-size: 17px;
        }

        .payment-state {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            background: #fff3df;
            color: #935e0a;
            font-size: 11px;
            font-weight: 800;
            text-align: center;
        }

        .payment-state.paid {
            background: #e8f6ed;
            color: #176b43;
        }

        /* ========================================
           HƯỚNG DẪN
        ======================================== */

        .guide-card {
            padding: 20px;
        }

        .guide-card h3 {
            color: var(--primary);
            font-size: 15px;
            margin-bottom: 17px;
        }

        .guide-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 20px;
        }

        .guide-step:last-child {
            padding-bottom: 0;
        }

        .step-number {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            border: 1px solid #d8e6f0;
            border-radius: 6px;
            background: #edf5fb;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        .guide-step h4 {
            color: #314a5e;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .guide-step p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.65;
        }

        /* ========================================
           LỊCH SỬ YÊU CẦU
        ======================================== */

        .history {
            margin-top: 23px;
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 20px 24px;
            border-bottom: 1px solid #e8edf2;
        }

        .history-header h2 {
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 4px;
        }

        .history-header p {
            color: var(--muted);
            font-size: 12px;
        }

        .history-count {
            padding: 7px 11px;
            border: 1px solid #d4e3ed;
            border-radius: 6px;
            background: #f2f7fb;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }

        .history-item {
            padding: 21px 24px;
            border-bottom: 1px solid #e9edf2;
        }

        .history-item:last-child {
            border-bottom: 0;
        }

        .history-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .history-code {
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        .history-date {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 15px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 5px;
            background: #edf2f7;
            color: #52677b;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status.pending {
            background: #fff3df;
            color: #95630c;
        }

        .status.approved {
            background: #e9f7ef;
            color: #167346;
        }

        .status.rejected {
            background: #fdeeee;
            color: #b42318;
        }

        .history-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 15px;
        }

        .history-note {
            min-width: 0;
            padding: 15px 17px;
            border: 1px solid #e2eaf1;
            border-radius: 8px;
            background: #f8fafc;
        }

        .history-note.admin {
            background: #f5f9fd;
        }

        .history-note-title {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }

        .history-note p {
            color: #44586b;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .history-note p.placeholder {
            color: #8b99a6;
            font-style: italic;
        }

        .history-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .bill-link {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        .bill-link:hover {
            text-decoration: underline;
        }

        .review-date {
            color: var(--muted);
            font-size: 11px;
        }

        .empty-history {
            padding: 45px 20px;
            text-align: center;
        }

        .empty-history h3 {
            color: var(--primary);
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty-history p {
            color: var(--muted);
            font-size: 12px;
        }

        /* ========================================
           FOOTER
        ======================================== */

        footer {
            padding: 34px 20px;
            background: #031d33;
            color: white;
            text-align: center;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .footer-logo span {
            color: var(--secondary);
        }

        footer p {
            color: #b6c4d0;
            font-size: 12px;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 1000px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) 280px;
                gap: 16px;
            }

            .nav-link {
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        @media (max-width: 850px) {
            .nav-menu {
                display: none;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 650px) {
            .top-bar {
                display: none;
            }

            .navbar {
                min-height: 66px;
            }

            .user-name {
                display: none;
            }

            .page-banner h1 {
                font-size: 26px;
            }

            .banner-inner {
                padding: 30px 16px 78px;
            }

            .main {
                width: calc(100% - 28px);
            }

            .page-summary {
                padding: 19px 17px;
            }

            .summary-links,
            .outline-btn {
                width: 100%;
            }

            .card-heading,
            .card-body {
                padding: 19px 17px;
            }

            .sidebar {
                display: flex;
            }

            .history-header,
            .history-item {
                padding: 18px 17px;
            }

            .history-grid {
                grid-template-columns: 1fr;
            }

            .history-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn {
                width: 100%;
            }
        }

/* =========================================
   ĐỒNG BỘ HEADER - NAVBAR VIETJET
========================================= */

/* THANH THÔNG TIN TRÊN CÙNG */

.top-bar {
    background: #00294f;
    color: #ffffff;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    line-height: 1.5;
}

.top-bar-inner {
    max-width: 1240px;
    min-height: 36px;
    margin: auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.top-left,
.top-right,
.top-group,
.top-bar-group {
    display: flex;
    align-items: center;
    gap: 20px;
}

.top-bar a {
    color: #ffffff;
    opacity: 1;
    text-decoration: none;
}

.top-bar a:hover {
    color: #f4b400;
}

/* HEADER */

.header {
    background: #ffffff;
    border-bottom: none;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    font-family: Arial, Helvetica, sans-serif;
    line-height: 1.5;
}

/* THANH MENU */

.navbar {
    max-width: 1240px;
    min-height: 76px;
    margin: auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

/* LOGO VIETJET */

.navbar .logo {
    color: #003b70;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -1px;
    white-space: nowrap;
    text-decoration: none;
}

.navbar .logo span {
    color: #f4b400;
}

/* DANH SÁCH CHỨC NĂNG */

.navbar .nav-menu {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* TRANG CHỦ - ĐẶT VÉ - LỊCH SỬ VÉ
   THÔNG BÁO - LIÊN HỆ */

.navbar .nav-link {
    display: inline-block;
    color: #293241;
    padding: 27px 13px;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
    white-space: nowrap;
    text-decoration: none;
    border-bottom: 3px solid transparent;
    transition: color 0.2s, border-color 0.2s;
}

/* HIỆU ỨNG KHI RÊ CHUỘT
   VÀ TRANG ĐANG ĐƯỢC CHỌN */

.navbar .nav-link:hover,
.navbar .nav-link.active {
    color: #003b70;
    border-bottom-color: #f4b400;
}

/* KHU VỰC TÀI KHOẢN */

.navbar .nav-actions,
.navbar .user-area {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* TÊN KHÁCH HÀNG */

.navbar .user-name {
    color: #003b70;
    font-size: 13px;
    font-weight: bold;
    white-space: nowrap;
}

/* NÚT ĐĂNG NHẬP VÀ ĐĂNG KÝ */

.navbar .btn-login,
.navbar .btn-register {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 16px;
    min-height: 0;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    line-height: 1.5;
    white-space: nowrap;
    text-decoration: none;
}

.navbar .btn-login {
    border: 1px solid #003b70;
    background: #ffffff;
    color: #003b70;
}

.navbar .btn-register {
    border: 1px solid #003b70;
    background: #003b70;
    color: #ffffff;
}

/* NÚT ĐĂNG XUẤT */

.navbar .logout-btn {
    padding: 9px 13px;
    border: none;
    border-radius: 7px;
    background: #e2231a;
    color: #ffffff;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.navbar .logout-btn:hover {
    background: #bf1c14;
}

/* RESPONSIVE */

@media (max-width: 1000px) {
    .navbar .nav-menu {
        display: none;
    }
}

@media (max-width: 600px) {
    .top-bar {
        display: none;
    }

    .navbar {
        min-height: 65px;
        gap: 12px;
    }

    .navbar .logo {
        font-size: 24px;
    }

    .navbar .user-name {
        display: none;
    }

    .navbar .btn-login,
    .navbar .btn-register {
        padding: 8px 10px;
        font-size: 11px;
    }
}

    </style>
</head>

<body>

@php
    /*
     * Giữ nguyên danh sách trạng thái và logic
     * kiểm tra yêu cầu chờ xử lý của file gốc.
     */
    $statusLabels = [
        'pending' => 'Chờ xử lý',
        'approved' => 'Đã duyệt',
        'rejected' => 'Đã từ chối',
    ];

    $hasPendingReview = $reviews->contains('status', 'pending');
@endphp

{{-- ========================================
     THANH THÔNG TIN
======================================== --}}

<div class="top-bar">
    <div class="top-bar-inner">

        <div class="top-group">
            <span>Website đặt vé máy bay trực tuyến</span>
            <span>Hỗ trợ: 1900 6868</span>
        </div>

        <div class="top-group">
            @auth
                <a href="{{ route('profile.edit') }}">
                    Thông tin cá nhân
                </a>

                <a href="{{ route('notifications.index') }}">
                    Thông báo
                </a>
            @endauth
        </div>

    </div>
</div>

{{-- ========================================
     MENU CHÍNH
======================================== --}}

<header class="header">
    <nav class="navbar">

        <a href="{{ route('trang-chu') }}" class="logo">
            Viet<span>jet</span>
        </a>

        <div class="nav-menu">

            <a href="{{ route('trang-chu') }}"
               class="nav-link">
                Trang chủ
            </a>

            <a href="{{ route('flights.search.form') }}"
               class="nav-link">
                Đặt vé
            </a>

            <a href="{{ route('tickets.mine') }}"
               class="nav-link active">
                Lịch sử vé
            </a>

            <a href="{{ route('notifications.index') }}"
               class="nav-link">
                Thông báo
            </a>

            <a href="{{ route('contact') }}"
               class="nav-link">
                Liên hệ
            </a>

        </div>

        <div class="nav-actions">

            @auth
                <span class="user-name">
                    {{ auth()->user()->name }}
                </span>

                <form
                    action="{{ route('dang-xuat') }}"
                    method="POST"
                >
                    @csrf

                    <button type="submit"
                            class="logout-btn">
                        Đăng xuất
                    </button>
                </form>
            @endauth

        </div>

    </nav>
</header>

{{-- ========================================
     BANNER MÁY BAY
======================================== --}}

<section class="page-banner">

    <div class="banner-inner">

        <div class="breadcrumb">

            <a href="{{ route('trang-chu') }}">
                Trang chủ
            </a>

            <span>/</span>

            <a href="{{ route('tickets.mine') }}">
                Lịch sử vé
            </a>

            <span>/</span>

            <span>Kiểm tra thanh toán</span>

        </div>

        <h1>Yêu cầu kiểm tra thanh toán</h1>

        <p>
            Gửi hóa đơn chuyển khoản và lời nhắn
            để quản trị viên kiểm tra thanh toán
            cho đơn đặt vé của bạn.
        </p>

    </div>

</section>

{{-- ========================================
     NỘI DUNG CHÍNH
======================================== --}}

<main class="main">

    {{-- KHUNG ĐẦU TRANG --}}

    <section class="page-summary">

        <div>

            <h2>Kiểm tra thanh toán đơn đặt vé</h2>

            <p>
                Gửi yêu cầu, theo dõi trạng thái
                và xem kết quả xử lý từ Admin.
            </p>

        </div>

        <div class="summary-links">

            <a
                href="{{ route('payment-reviews.mine') }}"
                class="outline-btn"
            >
                Lịch sử yêu cầu
            </a>

            <a
                href="{{ route('tickets.mine') }}"
                class="outline-btn"
            >
                ← Lịch sử vé
            </a>

        </div>

    </section>

    {{-- THÔNG BÁO THÀNH CÔNG --}}

    @if(session('success'))

        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>

    @endif

    {{-- THÔNG BÁO LỖI --}}

    @if($errors->any())

        <div class="alert alert-error" role="alert">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    {{-- ========================================
         FORM + TÓM TẮT ĐƠN
    ======================================== --}}

    <div class="content-grid">

        {{-- CỘT FORM --}}

        <section class="card">

            <div class="card-heading">

                <h2>Thông tin kiểm tra thanh toán</h2>

                <p>
                    Cung cấp ảnh hóa đơn và nội dung cần hỗ trợ
                    cho đơn đặt vé của bạn.
                </p>

            </div>

            <div class="card-body">

                {{-- TRƯỜNG HỢP ĐÃ THANH TOÁN --}}

                @if($booking->payment_status === 'paid')

                    <div class="alert alert-success">

                        Đơn đặt vé đã được ghi nhận thanh toán.
                        Bạn có thể xem vé điện tử của mình.

                    </div>

                    <div class="form-actions">

                        <a
                            class="btn btn-primary"
                            href="{{ route('ticket.show', $booking->id) }}"
                        >
                            Xem vé điện tử →
                        </a>

                        <a
                            class="btn btn-secondary"
                            href="{{ route('tickets.mine') }}"
                        >
                            Lịch sử vé
                        </a>

                    </div>

                @else

                    {{-- GIỮ NGUYÊN LƯU Ý NGHIỆP VỤ --}}

                    <div class="important-note">

                        <span class="important-note-mark">!</span>

                        <p>
                            Gửi yêu cầu không gia hạn thời gian giữ ghế.
                            Nếu đơn đã hết hạn hoặc đã hủy, Admin cần
                            xử lý ghế hoặc hoàn tiền riêng.
                            <strong>Bạn không cần chuyển tiền lại.</strong>
                        </p>

                    </div>

                    {{-- CHỈ HIỆN FORM KHI CHƯA CÓ YÊU CẦU CHỜ --}}

                    @if(!$hasPendingReview)

                        <form
                            method="POST"
                            action="{{ route('payment-reviews.store', $booking->id) }}"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <div class="form-section-title">
                                Thông tin yêu cầu
                            </div>

                            {{-- GIỮ HÓA ĐƠN CŨ NẾU CÓ --}}

                            @if($hasReceipt)

                                <div class="receipt-kept">
                                    Hệ thống đang giữ hóa đơn bạn vừa tải.
                                    Bạn có thể sử dụng hóa đơn này
                                    hoặc chọn một ảnh khác bên dưới.
                                </div>

                            @endif

                            {{-- ẢNH HÓA ĐƠN --}}

                            <div class="form-group">

                                <label
                                    class="form-label"
                                    for="receipt"
                                >
                                    {{
                                        $hasReceipt
                                        ? 'Chọn hóa đơn khác nếu cần'
                                        : 'Ảnh hóa đơn chuyển khoản'
                                    }}

                                    @if(!$hasReceipt)
                                        <span class="required">*</span>
                                    @endif
                                </label>

                                <div class="upload-area">

                                    <div class="upload-title">
                                        Tải ảnh hóa đơn chuyển khoản
                                    </div>

                                    <p class="upload-description">
                                        Chọn ảnh hóa đơn giao dịch
                                        để Admin có thể kiểm tra
                                        thông tin thanh toán.
                                    </p>

                                    <input
                                        id="receipt"
                                        name="receipt"
                                        type="file"
                                        accept="image/jpeg,image/png"
                                        @required(!$hasReceipt)
                                    >

                                    <p class="file-note">
                                        Định dạng JPG hoặc PNG,
                                        dung lượng tối đa 5MB.
                                    </p>

                                </div>

                            </div>

                            {{-- LỜI NHẮN --}}

                            <div class="form-group">

                                <label
                                    for="message"
                                    class="form-label"
                                >
                                    Lời nhắn cho Admin
                                    <span class="required">*</span>
                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    required
                                    minlength="3"
                                    maxlength="1000"
                                    placeholder="Ví dụ: Tôi đã chuyển tiền nhưng ghi nhầm nội dung. Nhờ Admin kiểm tra giúp."
                                >{{ old('message') }}</textarea>

                                <p class="input-note">
                                    Vui lòng mô tả rõ nội dung cần kiểm tra.
                                    Tối đa 1.000 ký tự.
                                </p>

                            </div>

                            {{-- NÚT GỬI --}}

                            <div class="form-actions">

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    Gửi yêu cầu kiểm tra thanh toán →
                                </button>

                                <a
                                    class="btn btn-secondary"
                                    href="{{ route('tickets.mine') }}"
                                >
                                    Quay lại Lịch sử vé
                                </a>

                            </div>

                        </form>

                    @else

                        {{-- ĐÃ CÓ YÊU CẦU CHỜ --}}

                        <div
                            class="pending-box"
                            role="status"
                        >

                            <h3>
                                Yêu cầu đang chờ Admin xử lý
                            </h3>

                            <p>
                                Hệ thống đã ghi nhận yêu cầu của bạn.
                                Kết quả sẽ được hiển thị trong
                                lịch sử bên dưới và phần thông báo.
                            </p>

                            <p style="margin-top:8px;">
                                Bạn không cần gửi lại yêu cầu
                                hoặc chuyển tiền thêm lần nữa.
                            </p>

                        </div>

                        <div class="form-actions">

                            <a
                                class="btn btn-primary"
                                href="{{ route('payment-reviews.customer', $booking->id) }}"
                            >
                                Làm mới kết quả
                            </a>

                            <a
                                class="btn btn-secondary"
                                href="{{ route('tickets.mine') }}"
                            >
                                Lịch sử vé
                            </a>

                        </div>

                    @endif

                @endif

            </div>

        </section>

        {{-- ========================================
             CỘT THÔNG TIN BÊN PHẢI
        ======================================== --}}

        <aside class="sidebar">

            {{-- TÓM TẮT ĐƠN --}}

            <section class="card">

                <div class="booking-card-heading">

                    <h2>Tóm tắt đơn đặt vé</h2>

                    <p>
                        Thông tin thanh toán của đơn đặt vé
                    </p>

                </div>

                <div class="booking-summary">

                    <div class="booking-row">

                        <span class="booking-row-label">
                            Mã đặt vé
                        </span>

                        <span class="booking-row-value primary">
                            {{ $booking->booking_code }}
                        </span>

                    </div>

                    <div class="booking-row">

                        <span class="booking-row-label">
                            Số tiền đơn
                        </span>

                        <span class="booking-row-value amount">
                            {{
                                number_format(
                                    $booking->total_amount,
                                    0,
                                    ',',
                                    '.'
                                )
                            }} đ
                        </span>

                    </div>

                    <div class="booking-row">

                        <span class="booking-row-label">
                            Thanh toán
                        </span>

                        <span>

                            <span class="payment-state {{ $booking->payment_status === 'paid' ? 'paid' : '' }}">

                                {{
                                    $booking->payment_status === 'paid'
                                        ? 'Đã thanh toán'
                                        : 'Chưa xác minh'
                                }}

                            </span>

                        </span>

                    </div>

                    <div class="booking-row">

                        <span class="booking-row-label">
                            Số yêu cầu
                        </span>

                        <span class="booking-row-value">
                            {{ $reviews->count() }} yêu cầu
                        </span>

                    </div>

                </div>

            </section>

            {{-- HƯỚNG DẪN --}}

            <section class="card">

                <div class="guide-card">

                    <h3>Quy trình kiểm tra</h3>

                    <div class="guide-step">

                        <span class="step-number">1</span>

                        <div>
                            <h4>Gửi hóa đơn</h4>

                            <p>
                                Tải ảnh chuyển khoản
                                và nhập lời nhắn cho Admin.
                            </p>
                        </div>

                    </div>

                    <div class="guide-step">

                        <span class="step-number">2</span>

                        <div>
                            <h4>Kiểm tra thông tin</h4>

                            <p>
                                Admin xem hóa đơn
                                và nội dung yêu cầu.
                            </p>
                        </div>

                    </div>

                    <div class="guide-step">

                        <span class="step-number">3</span>

                        <div>
                            <h4>Nhận kết quả</h4>

                            <p>
                                Theo dõi trạng thái
                                và phản hồi trong lịch sử.
                            </p>
                        </div>

                    </div>

                </div>

            </section>

        </aside>

    </div>

    {{-- ========================================
         LỊCH SỬ YÊU CẦU CỦA ĐƠN NÀY
    ======================================== --}}

    <section class="card history">

        <div class="history-header">

            <div>
                <h2>Các yêu cầu của đơn này</h2>

                <p>
                    Theo dõi lịch sử gửi hóa đơn,
                    trạng thái và kết quả kiểm tra.
                </p>
            </div>

            <span class="history-count">
                {{ $reviews->count() }} yêu cầu
            </span>

        </div>

        @forelse($reviews as $review)

            @php
                $reviewStatus = in_array(
                    $review->status,
                    ['pending', 'approved', 'rejected'],
                    true
                )
                    ? $review->status
                    : '';
            @endphp

            <article class="history-item">

                <div class="history-top">

                    <span class="history-code">
                        Yêu cầu #{{ $review->id }}
                    </span>

                    <span class="status {{ $reviewStatus }}">
                        {{
                            $statusLabels[$review->status]
                            ?? $review->status
                        }}
                    </span>

                </div>

                <p class="history-date">

                    Gửi ngày

                    {{
                        \Carbon\Carbon::parse(
                            $review->created_at,
                            config('app.timezone')
                        )
                        ->timezone('Asia/Ho_Chi_Minh')
                        ->format('d/m/Y H:i:s')
                    }}

                </p>

                <div class="history-grid">

                    {{-- LỜI NHẮN KHÁCH HÀNG --}}

                    <div class="history-note">

                        <span class="history-note-title">
                            Lời nhắn của bạn
                        </span>

                        <p>{!! nl2br(e(trim((string) $review->message))) !!}</p>

                    </div>

                    {{-- PHẢN HỒI ADMIN --}}

                    <div class="history-note admin">

                        <span class="history-note-title">
                            Phản hồi từ Admin
                        </span>

                        @if(!empty($review->reviewer_note))

                            <p>{!! nl2br(e(trim((string) $review->reviewer_note))) !!}</p>

                        @else

                            <p class="placeholder">
                                Chưa có kết quả kiểm tra.
                            </p>

                        @endif

                    </div>

                </div>

                <div class="history-footer">

                    <a
                        class="bill-link"
                        href="{{ route('payment-reviews.image', $review->id) }}"
                        target="_blank"
                        rel="noopener"
                    >
                        Xem ảnh hóa đơn →
                    </a>

                    @if($review->reviewed_at)

                        <span class="review-date">

                            Xử lý lúc

                            {{
                                \Carbon\Carbon::parse(
                                    $review->reviewed_at,
                                    config('app.timezone')
                                )
                                ->timezone('Asia/Ho_Chi_Minh')
                                ->format('d/m/Y H:i:s')
                            }}

                        </span>

                    @endif

                </div>

            </article>

        @empty

            <div class="empty-history">

                <h3>Chưa có yêu cầu nào</h3>

                <p>
                    Các yêu cầu kiểm tra thanh toán
                    của đơn đặt vé này sẽ hiển thị tại đây.
                </p>

            </div>

        @endforelse

    </section>

</main>

{{-- ========================================
     FOOTER
======================================== --}}

<footer>

    <div class="footer-logo">
        Viet<span>jet</span>
    </div>

    <p>
        Website đặt vé máy bay tích hợp nhận diện khuôn mặt.
    </p>

</footer>

</body>
</html>

@endif
