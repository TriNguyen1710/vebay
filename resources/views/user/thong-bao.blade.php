
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo của tôi - VietJet</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #003b70;
            --primary-dark: #00294f;
            --yellow: #f4b400;
            --background: #f4f7fb;
            --white: #ffffff;
            --text: #283849;
            --muted: #718094;
            --border: #e0e7ef;
            --success: #198754;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font: 14px/1.55 Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        /* =========================================
           THANH THÔNG TIN
        ========================================= */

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
            gap: 16px;
        }

        .top-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .top-bar a {
            color: #e6eff7;
        }

        .top-bar a:hover {
            color: var(--yellow);
        }

        /* =========================================
           MENU CHÍNH
        ========================================= */

        .header {
            background: white;
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 2;
        }

        .navbar {
            max-width: 1240px;
            min-height: 73px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            color: var(--primary);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .logo span {
            color: var(--yellow);
        }

        .nav-menu {
            display: flex;
            align-items: center;
        }

        .nav-link {
            display: inline-block;
            padding: 25px 14px;
            border-bottom: 3px solid transparent;
            color: #354253;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            border-bottom-color: var(--yellow);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .user-name {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logout-btn {
            border: 0;
            border-radius: 5px;
            padding: 9px 14px;
            background: #dc3545;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #b92334;
        }

        /* =========================================
           BANNER
        ========================================= */

        .page-banner {
            color: white;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 32, 60, .96),
                    rgba(0, 55, 104, .75)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 32px 20px 66px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 13px;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #ffd45c;
        }

        .breadcrumb span {
            color: #e3ebf4;
        }

        .page-banner h1 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 7px;
        }

        .page-banner p {
            max-width: 640px;
            color: #e0e9f1;
            font-size: 13px;
        }

        /* =========================================
           BỐ CỤC CHÍNH
        ========================================= */

        .main {
            max-width: 1140px;
            padding: 0 20px;
            margin: -36px auto 65px;
            position: relative;
            z-index: 1;
        }

        .page-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 21px 25px;
            margin-bottom: 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 4px 17px rgba(0, 35, 70, .06);
        }

        .page-card h2 {
            color: var(--primary);
            font-size: 19px;
            margin-bottom: 4px;
        }

        .page-card p {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-count {
            text-align: right;
        }

        .summary-count strong {
            display: block;
            color: var(--primary);
            font-size: 14px;
        }

        .summary-count span {
            color: var(--muted);
            font-size: 12px;
        }

        /* =========================================
           KHUNG THÔNG BÁO HAI CỘT
        ========================================= */

        .notification-layout {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        /* =========================================
           DANH MỤC BÊN TRÁI
        ========================================= */

        .sidebar {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .sidebar-title {
            padding: 17px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
        }

        .filter-menu {
            padding: 8px;
        }

        .filter-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            padding: 11px 12px;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: #536273;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .filter-btn:hover {
            background: #f4f7fa;
            color: var(--primary);
        }

        .filter-btn.active {
            background: #eaf2f9;
            color: var(--primary);
            font-weight: 800;
        }

        .filter-number {
            min-width: 23px;
            padding: 2px 6px;
            border-radius: 4px;
            background: #f0f2f5;
            color: #64748b;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        .filter-btn.active .filter-number {
            background: #d9e8f4;
            color: var(--primary);
        }

        .sidebar-note {
            padding: 16px 18px;
            border-top: 1px solid var(--border);
        }

        .sidebar-note h3 {
            color: var(--primary);
            font-size: 12px;
            margin-bottom: 6px;
        }

        .sidebar-note p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* =========================================
           HỘP THƯ THÔNG BÁO
        ========================================= */

        .inbox {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            min-width: 0;
            box-shadow: 0 3px 13px rgba(0, 32, 62, .025);
        }

        .inbox-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .inbox-header h2 {
            color: var(--primary);
            font-size: 16px;
            margin-bottom: 3px;
        }

        .inbox-header p {
            color: var(--muted);
            font-size: 11px;
        }

        .visible-count {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        /* =========================================
           TỪNG DÒNG THÔNG BÁO
        ========================================= */

        .notification {
            display: grid;
            grid-template-columns: 9px minmax(0, 1fr);
            gap: 13px;
            padding: 18px 22px;
            background: white;
            border-bottom: 1px solid #e9edf2;
            transition: background .2s;
        }

        .notification:last-of-type {
            border-bottom: 0;
        }

        .notification:hover {
            background: #fafbfd;
        }

        .notification.unread {
            background: #f4f9fe;
        }

        .notification.unread:hover {
            background: #eef6fd;
        }

        .notification-indicator {
            width: 8px;
            height: 8px;
            margin-top: 6px;
            border-radius: 50%;
            background: #c5ced7;
        }

        .notification.unread .notification-indicator {
            background: var(--primary);
        }

        .notification-content {
            min-width: 0;
        }

        /* TIÊU ĐỀ + NGÀY GỬI */

        .notification-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .notification-title {
            color: #364656;
            font-size: 15px;
            line-height: 1.4;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .notification.unread .notification-title {
            color: var(--primary);
            font-weight: 800;
        }

        .notification-date {
            flex-shrink: 0;
            padding-top: 2px;
            color: #8895a5;
            font-size: 11px;
            white-space: nowrap;
        }

        /* NỘI DUNG:
           KHÔNG DÙNG white-space: pre-wrap
           ĐỂ TRÁNH LỖI KHOẢNG TRẮNG LỚN */

        .notification-message {
            margin-top: 7px;
            margin-bottom: 0;
            color: #536273;
            font-size: 13px;
            line-height: 1.6;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .notification.unread .notification-message {
            color: #344c60;
        }

        /* TRẠNG THÁI + HÀNH ĐỘNG */

        .notification-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 11px;
            min-height: 27px;
        }

        .notification-state {
            color: #8190a0;
            font-size: 11px;
        }

        .notification.unread .notification-state {
            color: var(--primary);
            font-weight: bold;
        }

        .read-button {
            padding: 7px 11px;
            border: 1px solid #bed1df;
            border-radius: 5px;
            background: white;
            color: var(--primary);
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .read-button:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* =========================================
           THÔNG BÁO THÀNH CÔNG
        ========================================= */

        .alert {
            padding: 12px 15px;
            margin-bottom: 17px;
            border: 1px solid #c2e4ce;
            border-left: 3px solid var(--success);
            border-radius: 6px;
            background: #ecf8f0;
            color: #17643d;
            font-size: 12px;
        }

        /* =========================================
           DANH SÁCH RỖNG
        ========================================= */

        .empty {
            padding: 45px 22px;
            text-align: center;
        }

        .empty h3 {
            color: var(--primary);
            font-size: 17px;
            margin-bottom: 7px;
        }

        .empty p {
            color: var(--muted);
            font-size: 12px;
        }

        .filter-empty {
            padding: 40px 20px;
            text-align: center;
            border-top: 1px solid var(--border);
        }

        .filter-empty p {
            color: var(--muted);
            font-size: 12px;
        }

        .filter-empty[hidden],
        .notification[hidden] {
            display: none !important;
        }

        /* =========================================
           QUAY LẠI
        ========================================= */

        .bottom-actions {
            margin-top: 22px;
        }

        .back-button {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        .back-button:hover {
            text-decoration: underline;
        }

        /* =========================================
           FOOTER
        ========================================= */

        footer {
            background: #031d33;
            color: white;
            padding: 33px 20px;
            text-align: center;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .footer-logo span {
            color: var(--yellow);
        }

        footer p {
            color: #b9c8d5;
            font-size: 12px;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 950px) {
            .nav-menu {
                display: none;
            }

            .notification-layout {
                grid-template-columns: 195px minmax(0, 1fr);
                gap: 14px;
            }
        }

        @media (max-width: 700px) {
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
                padding: 30px 16px 65px;
            }

            .main {
                padding: 0 13px;
            }

            .page-card {
                padding: 18px;
            }

            .notification-layout {
                grid-template-columns: 1fr;
            }

            .filter-menu {
                display: flex;
                overflow-x: auto;
            }

            .filter-btn {
                width: auto;
                flex-shrink: 0;
                white-space: nowrap;
                gap: 9px;
            }

            .sidebar-note {
                display: none;
            }

            .notification {
                padding: 16px;
                gap: 10px;
            }

            .notification-top {
                flex-direction: column;
                gap: 4px;
            }

            .notification-date {
                white-space: normal;
            }

            .inbox-header {
                padding: 16px;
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

{{-- =========================================
     THANH THÔNG TIN
========================================= --}}

<div class="top-bar">
    <div class="top-bar-inner">

        <div class="top-group">
            <!-- <span>Website đặt vé máy bay trực tuyến</span>
            <span>Hỗ trợ: 1900 6868</span> -->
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

{{-- =========================================
     HEADER
========================================= --}}

<header class="header">
    <nav class="navbar">

        <a href="{{ route('trang-chu') }}" class="logo">
            Viet<span>Jet</span>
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
               class="nav-link">
                Lịch sử vé
            </a>

            <a href="{{ route('notifications.index') }}"
               class="nav-link active">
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

                <form action="{{ route('dang-xuat') }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Đăng xuất
                    </button>
                </form>
            @endauth
        </div>

    </nav>
</header>

{{-- =========================================
     BANNER
========================================= --}}

<section class="page-banner">
    <div class="banner-inner">

        <div class="breadcrumb">

            <a href="{{ route('trang-chu') }}">
                Trang chủ
            </a>

            <span>/</span>

            <span>Thông báo</span>

        </div>

        <h1>Thông báo của tôi</h1>

        <p>
            Theo dõi các cập nhật về đặt vé, thanh toán
            và những thông tin liên quan đến chuyến bay của bạn.
        </p>

    </div>
</section>

{{-- =========================================
     THỐNG KÊ DỮ LIỆU
========================================= --}}

@php
    $notificationItems =
        $notifications instanceof \Illuminate\Pagination\AbstractPaginator
            ? collect($notifications->items())
            : collect($notifications);

    $totalNotifications = $notificationItems->count();

    $unreadNotifications = $notificationItems
        ->where('status', 'unread')
        ->count();

    $readNotifications =
        $totalNotifications - $unreadNotifications;
@endphp

<main class="main">

    {{-- =========================================
         KHUNG TIÊU ĐỀ
    ========================================= --}}

    <section class="page-card">

        <div>
            <h2>Trung tâm thông báo</h2>

            <p>
                Các thông báo và nhắc nhở từ hệ thống VietJet.
            </p>
        </div>

        <div class="summary-count">
            <strong>
                {{ $totalNotifications }} thông báo
            </strong>

            <span>
                {{ $unreadNotifications }} chưa đọc
            </span>
        </div>

    </section>

    {{-- =========================================
         THÔNG BÁO THÀNH CÔNG
    ========================================= --}}

    @if(session('success'))
        <div class="alert" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="notification-layout">

        {{-- =========================================
             DANH MỤC THÔNG BÁO
        ========================================= --}}

        <aside class="sidebar">

            <div class="sidebar-title">
                Danh mục thông báo
            </div>

            <div class="filter-menu">

                <button
                    type="button"
                    class="filter-btn active"
                    data-filter="all"
                    aria-pressed="true"
                >
                    <span>Tất cả thông báo</span>

                    <span class="filter-number">
                        {{ $totalNotifications }}
                    </span>
                </button>

                <button
                    type="button"
                    class="filter-btn"
                    data-filter="unread"
                    aria-pressed="false"
                >
                    <span>Chưa đọc</span>

                    <span class="filter-number">
                        {{ $unreadNotifications }}
                    </span>
                </button>

                <button
                    type="button"
                    class="filter-btn"
                    data-filter="read"
                    aria-pressed="false"
                >
                    <span>Đã đọc</span>

                    <span class="filter-number">
                        {{ $readNotifications }}
                    </span>
                </button>

            </div>

            <div class="sidebar-note">
                <h3>Quản lý thông báo</h3>

                <p>
                    Thông báo chưa đọc được làm nổi bật.
                    Bạn có thể đánh dấu đã đọc sau khi xem nội dung.
                </p>
            </div>

        </aside>

        {{-- =========================================
             DANH SÁCH THÔNG BÁO
        ========================================= --}}

        <section class="inbox">

            <div class="inbox-header">

                <div>
                    <h2 id="list-heading">
                        Tất cả thông báo
                    </h2>

                    <p>
                        Danh sách thông báo của tài khoản bạn.
                    </p>
                </div>

                <span
                    class="visible-count"
                    id="visible-count"
                >
                    {{ $totalNotifications }} thông báo
                </span>

            </div>

            @forelse($notificationItems as $notification)

                @php
                    $isUnread =
                        $notification->status === 'unread';
                @endphp

                <article
                    class="notification {{ $isUnread ? 'unread' : 'read' }}"
                    data-notification
                    data-status="{{ $isUnread ? 'unread' : 'read' }}"
                >

                    <span
                        class="notification-indicator"
                        aria-hidden="true"
                    ></span>

                    <div class="notification-content">

                        {{-- TIÊU ĐỀ VÀ THỜI GIAN --}}

                        <div class="notification-top">

                            <h3 class="notification-title">
                                {{ $notification->title }}
                            </h3>

                            <time
                                class="notification-date"
                                datetime="{{ $notification->created_at->toIso8601String() }}"
                            >
                                {{
                                    $notification->created_at
                                        ->copy()
                                        ->timezone('Asia/Ho_Chi_Minh')
                                        ->format('H:i - d/m/Y')
                                }}
                            </time>

                        </div>

                        {{-- NỘI DUNG ĐƯỢC CĂN GỌN:
                             XÓA KHOẢNG TRẮNG THỪA
                             NHƯNG VẪN GIỮ XUỐNG DÒNG THỰC TẾ --}}

                        <p class="notification-message">{!! nl2br(e(trim((string) $notification->message))) !!}</p>

                        {{-- TRẠNG THÁI VÀ NÚT XỬ LÝ --}}

                        <div class="notification-footer">

                            @if($isUnread)

                                <span class="notification-state">
                                    Chưa đọc
                                </span>

                                <form
                                    action="{{ route('notifications.read', $notification->id) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="read-button"
                                    >
                                        Đánh dấu đã đọc
                                    </button>
                                </form>

                            @else

                                <span class="notification-state">
                                    Đã đọc
                                </span>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="empty">

                    <h3>Chưa có thông báo</h3>

                    <p>
                        Khi có thông tin mới về đặt vé,
                        thanh toán hoặc chuyến bay,
                        thông báo sẽ xuất hiện tại đây.
                    </p>

                </div>

            @endforelse

            {{-- KHÔNG CÓ THÔNG BÁO THEO BỘ LỌC --}}

            @if($totalNotifications > 0)

                <div
                    class="filter-empty"
                    id="filter-empty"
                    hidden
                >
                    <p>
                        Không có thông báo nào
                        ở trạng thái đã chọn.
                    </p>
                </div>

            @endif

        </section>

    </div>

    {{-- =========================================
         QUAY LẠI
    ========================================= --}}

    <div class="bottom-actions">

        <a
            href="{{ route('trang-chu') }}"
            class="back-button"
        >
            ← Quay lại trang chủ
        </a>

    </div>

</main>

{{-- =========================================
     FOOTER
========================================= --}}

<footer>

    <div class="footer-logo">
        Viet<span>Jet</span>
    </div>

    <p>
        Website đặt vé máy bay tích hợp nhận diện khuôn mặt.
    </p>

</footer>

{{-- =========================================
     LỌC THÔNG BÁO
     CHỈ LỌC Ở GIAO DIỆN
     KHÔNG THAY ĐỔI CƠ SỞ DỮ LIỆU
========================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const filterButtons = document.querySelectorAll(
            '[data-filter]'
        );

        const notificationItems = document.querySelectorAll(
            '[data-notification]'
        );

        const listHeading = document.getElementById(
            'list-heading'
        );

        const visibleCount = document.getElementById(
            'visible-count'
        );

        const filterEmpty = document.getElementById(
            'filter-empty'
        );

        const titles = {
            all: 'Tất cả thông báo',
            unread: 'Thông báo chưa đọc',
            read: 'Thông báo đã đọc'
        };

        function applyFilter(filter) {

            let count = 0;

            filterButtons.forEach(function (button) {

                const selected =
                    button.dataset.filter === filter;

                button.classList.toggle(
                    'active',
                    selected
                );

                button.setAttribute(
                    'aria-pressed',
                    selected ? 'true' : 'false'
                );

            });

            notificationItems.forEach(function (item) {

                const matches =
                    filter === 'all'
                    || item.dataset.status === filter;

                item.hidden = !matches;

                if (matches) {
                    count++;
                }

            });

            if (listHeading) {
                listHeading.textContent =
                    titles[filter] || titles.all;
            }

            if (visibleCount) {
                visibleCount.textContent =
                    count + ' thông báo';
            }

            if (filterEmpty) {
                filterEmpty.hidden = count > 0;
            }
        }

        filterButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    applyFilter(
                        button.dataset.filter
                    );

                }
            );

        });

    });
</script>

</body>
</html>
