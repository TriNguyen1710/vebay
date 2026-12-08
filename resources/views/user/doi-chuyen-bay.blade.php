
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi chuyến bay - Vietjet</title>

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
            --danger: #dc3545;
            --white: #ffffff;
            --light: #f4f7fb;
            --text: #253648;
            --muted: #6c7c8d;
            --border: #dce5ed;
        }

        body {
            min-height: 100vh;
            background: var(--light);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        /* ======================================
           THANH THÔNG TIN
        ====================================== */

        .top-bar {
            background: var(--primary-dark);
            color: white;
            font-size: 12px;
        }

        .top-bar-inner {
            max-width: 1240px;
            min-height: 36px;
            padding: 0 20px;
            margin: auto;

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
            color: white;
        }

        .top-bar a:hover {
            color: var(--secondary);
        }

        /* ======================================
           HEADER VÀ MENU
        ====================================== */

        .header {
            position: relative;
            z-index: 5;
            background: white;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        .navbar {
            max-width: 1240px;
            min-height: 76px;
            padding: 0 20px;
            margin: auto;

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
            color: #344354;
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
            background: var(--danger);
            border: 0;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        /* ======================================
           BANNER MÁY BAY
        ====================================== */

        .page-banner {
            min-height: 230px;
            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(0, 31, 58, .96),
                    rgba(0, 59, 112, .56)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 37px 20px 84px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #ffd568;
        }

        .breadcrumb span {
            color: #e2ebf3;
        }

        .page-banner h1 {
            font-size: 34px;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .page-banner p {
            max-width: 720px;
            color: #e0eaf4;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ======================================
           NỘI DUNG CHÍNH
        ====================================== */

        .main {
            position: relative;
            z-index: 2;
            max-width: 1140px;
            margin: -47px auto 65px;
            padding: 0 20px;
        }

        .page-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;

            padding: 23px 25px;
            margin-bottom: 24px;

            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 7px 24px rgba(0, 33, 65, .08);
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

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 41px;
            padding: 10px 16px;
            border: 1px solid #c4d9e8;
            border-radius: 6px;

            background: white;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: #edf5fb;
        }

        /* ======================================
           TIÊU ĐỀ CÁC MỤC
        ====================================== */

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 19px;
            margin-bottom: 3px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        .section {
            margin-bottom: 27px;
        }

        /* ======================================
           VÉ HIỆN TẠI
        ====================================== */

        .current-ticket {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 21px rgba(0, 35, 68, .06);
        }

        .current-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 17px 23px;
            background: var(--primary);
            color: white;
        }

        .current-header-label {
            display: block;
            color: #d8e6f2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .current-ticket-code {
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .current-badge {
            padding: 7px 11px;
            border-radius: 5px;
            background: #e6f0f8;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }

        /* ======================================
           THÔNG TIN HÀNH TRÌNH
        ====================================== */

        .flight-content {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr)
                130px
                minmax(0, 1fr)
                190px;

            align-items: center;
            gap: 22px;
            padding: 25px;
        }

        .airport {
            min-width: 0;
        }

        .airport-label {
            display: block;
            margin-bottom: 7px;
            color: #79899a;
            font-size: 11px;
        }

        .city {
            color: var(--primary);
            font-size: 22px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .airport-name {
            color: #687b8c;
            font-size: 12px;
            line-height: 1.55;
        }

        .date {
            margin-top: 10px;
            color: #354c5f;
            font-size: 12px;
            font-weight: 700;
        }

        .time {
            display: block;
            margin-top: 3px;
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
        }

        .airport-arrival {
            text-align: right;
        }

        /* ======================================
           ĐƯỜNG BAY
        ====================================== */

        .route-center {
            text-align: center;
            min-width: 0;
        }

        .flight-code {
            margin-bottom: 12px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .route-line {
            height: 2px;
            background: #c9d9e6;
            position: relative;
        }

        .route-line::before,
        .route-line::after {
            content: "";
            position: absolute;
            top: -4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
        }

        .route-line::before {
            left: 0;
        }

        .route-line::after {
            right: 0;
        }

        .route-caption {
            display: block;
            color: #7c8e9d;
            font-size: 10px;
            margin-top: 10px;
        }

        /* ======================================
           THÔNG TIN GIÁ VÀ GHẾ
        ====================================== */

        .ticket-side {
            padding-left: 21px;
            border-left: 1px solid #e6edf3;
            text-align: right;
        }

        .side-label {
            display: block;
            margin-bottom: 5px;
            color: #8290a0;
            font-size: 11px;
        }

        .seat {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .price {
            color: #b42318;
            font-size: 21px;
            font-weight: 800;
        }

        /* ======================================
           DANH SÁCH CHUYẾN BAY MỚI
        ====================================== */

        .flight-card {
            margin-bottom: 15px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
            box-shadow: 0 4px 17px rgba(0, 35, 68, .045);
        }

        .flight-card:hover {
            border-color: #b2cddd;
            box-shadow: 0 5px 20px rgba(0, 35, 68, .08);
        }

        .new-flight-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;

            padding: 13px 23px;
            background: #f7fafd;
            border-bottom: 1px solid #e7edf3;
        }

        .new-flight-header strong {
            color: var(--primary);
            font-size: 13px;
        }

        .new-flight-header span {
            color: var(--muted);
            font-size: 11px;
        }

        .new-flight-side {
            padding-left: 21px;
            border-left: 1px solid #e6edf3;
            text-align: right;
        }

        .from-price {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 3px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 10px 17px;
            margin-top: 14px;

            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        /* ======================================
           THÔNG BÁO KHÔNG CÓ CHUYẾN
        ====================================== */

        .empty {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 43px 25px;
            text-align: center;
            box-shadow: 0 4px 17px rgba(0, 35, 68, .04);
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 54px;
            height: 54px;
            margin: 0 auto 16px;

            border: 1px solid #d7e6f1;
            border-radius: 10px;
            background: #f1f7fc;
            color: var(--primary);
        }

        .empty-icon svg {
            width: 27px;
            height: 27px;
        }

        .empty h3 {
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 7px;
        }

        .empty p {
            max-width: 540px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .empty-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 19px;
            padding: 10px 17px;

            border: 1px solid #bbd1e1;
            border-radius: 6px;
            background: white;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        .empty-back:hover {
            background: #f1f7fc;
        }

        /* ======================================
           LƯU Ý NGHIỆP VỤ
        ====================================== */

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 19px;
            margin-top: 22px;

            background: #fffaf0;
            border: 1px solid #edddae;
            border-left: 4px solid var(--secondary);
            border-radius: 8px;
        }

        .notice-mark {
            flex-shrink: 0;
            color: #946506;
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
        }

        .notice strong {
            display: block;
            color: #69512c;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .notice p {
            color: #7b6a4a;
            font-size: 12px;
            line-height: 1.75;
        }

        /* ======================================
           CÁC NÚT CUỐI TRANG
        ====================================== */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 23px;
        }

        .back-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* ======================================
           THÔNG BÁO LỖI
        ====================================== */

        .alert {
            padding: 14px 17px;
            margin-bottom: 21px;
            border: 1px solid #efc2c8;
            border-radius: 8px;
            background: #fff1f2;
            color: #942b35;
            font-size: 13px;
            line-height: 1.7;
        }

        /* ======================================
           FOOTER
        ====================================== */

        footer {
            margin-top: 60px;
            padding: 35px 20px;
            background: #031d33;
            color: white;
            text-align: center;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
        }

        .footer-logo span {
            color: var(--secondary);
        }

        footer p {
            margin-top: 6px;
            color: #b5c5d1;
            font-size: 12px;
        }

        /* ======================================
           RESPONSIVE
        ====================================== */

        @media (max-width: 1050px) {
            .flight-content {
                grid-template-columns:
                    minmax(0, 1fr)
                    110px
                    minmax(0, 1fr)
                    160px;

                gap: 14px;
                padding: 21px;
            }

            .city {
                font-size: 19px;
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
        }

        @media (max-width: 760px) {
            .flight-content {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }

            .route-center {
                grid-column: 1 / -1;
                grid-row: 2;
                max-width: 160px;
                margin: 0 auto;
                width: 100%;
            }

            .airport-arrival {
                text-align: right;
            }

            .ticket-side,
            .new-flight-side {
                grid-column: 1 / -1;
                padding: 15px 0 0;
                border-left: 0;
                border-top: 1px solid #e6edf3;
                text-align: left;
            }

            .new-flight-side {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                flex-wrap: wrap;
            }

            .new-flight-side .btn-primary {
                margin-top: 0;
            }
        }

        @media (max-width: 600px) {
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
                font-size: 27px;
            }

            .banner-inner {
                padding: 30px 16px 78px;
            }

            .main {
                padding: 0 14px;
            }

            .page-summary {
                padding: 19px 17px;
            }

            .back-btn {
                width: 100%;
            }

            .flight-content {
                padding: 18px 16px;
                gap: 15px;
            }

            .city {
                font-size: 18px;
            }

            .airport-name {
                font-size: 11px;
            }

            .date {
                font-size: 11px;
            }

            .price {
                font-size: 19px;
            }

            .current-header,
            .new-flight-header {
                padding: 14px 16px;
            }

            .empty {
                padding: 32px 18px;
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

{{-- ======================================
     THANH THÔNG TIN TRÊN CÙNG
====================================== --}}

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

{{-- ======================================
     HEADER GIỐNG TRANG LỊCH SỬ VÉ
====================================== --}}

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

            @auth

                <a href="{{ route('tickets.mine') }}"
                   class="nav-link active">
                    Lịch sử vé
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="nav-link">
                    Thông báo
                </a>

            @endauth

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

                    <button
                        type="submit"
                        class="logout-btn"
                    >
                        Đăng xuất
                    </button>
                </form>

            @else

                <a href="{{ route('dang-nhap') }}"
                   class="login-link">
                    Đăng nhập
                </a>

            @endauth

        </div>

    </nav>
</header>

{{-- ======================================
     BANNER
====================================== --}}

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

            <span>Đổi chuyến bay</span>

        </div>

        <h1>Đổi chuyến bay</h1>

        <p>
            Xem lại chuyến bay hiện tại và lựa chọn
            chuyến bay mới phù hợp với hành trình của bạn.
        </p>

    </div>
</section>

{{-- ======================================
     NỘI DUNG CHÍNH
====================================== --}}

<main class="main">

    {{-- ======================================
         KHUNG TỔNG QUAN
    ====================================== --}}

    <section class="page-summary">

        <div>

            <h2>Thông tin đổi chuyến bay</h2>

            <p>
                Chọn chuyến bay mới có cùng điểm khởi hành
                và điểm đến với vé hiện tại.
            </p>

        </div>

        <a
            href="{{ route('tickets.mine') }}"
            class="back-btn"
        >
            ← Quay lại Lịch sử vé
        </a>

    </section>

    {{-- ======================================
         THÔNG BÁO LỖI
    ====================================== --}}

    @if(session('error'))

        <div class="alert" role="alert">
            {{ session('error') }}
        </div>

    @endif

    {{-- ======================================
         CHUYẾN BAY HIỆN TẠI
         GIỮ NGUYÊN DỮ LIỆU TICKET
    ====================================== --}}

    <section class="section">

        <div class="section-heading">

            <div>
                <h2>Chuyến bay hiện tại</h2>

                <p>
                    Thông tin chuyến bay và ghế đang sử dụng.
                </p>
            </div>

        </div>

        <article class="current-ticket">

            <div class="current-header">

                <div>

                    <span class="current-header-label">
                        Mã vé
                    </span>

                    <div class="current-ticket-code">
                        {{ $ticket->ticket_code }}
                    </div>

                </div>

                <span class="current-badge">
                    Chuyến bay hiện tại
                </span>

            </div>

            <div class="flight-content">

                {{-- SÂN BAY ĐI --}}

                <div class="airport">

                    <span class="airport-label">
                        Điểm khởi hành
                    </span>

                    <div class="city">
                        {{ $ticket->flight->departureAirport->city }}
                    </div>

                    <div class="airport-name">
                        {{ $ticket->flight->departureAirport->name }}
                    </div>

                    <div class="date">
                        {{ $ticket->flight->flight_date->format('d/m/Y') }}
                    </div>

                    <span class="time">
                        {{ substr($ticket->flight->departure_time, 0, 5) }}
                    </span>

                </div>

                {{-- ĐƯỜNG BAY --}}

                <div class="route-center">

                    <div class="flight-code">
                        {{ $ticket->flight->flight_code }}
                    </div>

                    <div class="route-line"></div>

                    <span class="route-caption">
                        Chuyến bay
                    </span>

                </div>

                {{-- SÂN BAY ĐẾN --}}

                <div class="airport airport-arrival">

                    <span class="airport-label">
                        Điểm đến
                    </span>

                    <div class="city">
                        {{ $ticket->flight->arrivalAirport->city }}
                    </div>

                    <div class="airport-name">
                        {{ $ticket->flight->arrivalAirport->name }}
                    </div>

                    <div class="date">
                        Giờ đến
                    </div>

                    <span class="time">
                        {{ substr($ticket->flight->arrival_time, 0, 5) }}
                    </span>

                </div>

                {{-- GHẾ VÀ GIÁ VÉ --}}

                <div class="ticket-side">

                    <span class="side-label">
                        Ghế và hạng vé
                    </span>

                    <div class="seat">

                        Ghế {{ $ticket->flightSeat->seat_number }}

                        ·

                        {{
                            $ticket->seat_class === 'vip'
                                ? 'VIP'
                                : 'Phổ thông'
                        }}

                    </div>

                    <span class="side-label">
                        Giá vé hiện tại
                    </span>

                    <div class="price">
                        {{
                            number_format(
                                $ticket->price,
                                0,
                                ',',
                                '.'
                            )
                        }} đ
                    </div>

                </div>

            </div>

        </article>

    </section>

    {{-- ======================================
         DANH SÁCH CHUYẾN BAY MỚI
         GIỮ NGUYÊN $flights
    ====================================== --}}

    <section class="section">

        <div class="section-heading">

            <div>

                <h2>Chọn chuyến bay mới</h2>

                <p>
                    Các chuyến bay phù hợp với
                    hành trình bạn đang muốn đổi.
                </p>

            </div>

        </div>

        @forelse($flights as $flight)

            <article class="flight-card">

                {{-- HEADER CHUYẾN MỚI --}}

                <div class="new-flight-header">

                    <strong>
                        Chuyến bay {{ $flight->flight_code }}
                    </strong>

                    <span>
                        {{ $flight->flight_date->format('d/m/Y') }}
                    </span>

                </div>

                <div class="flight-content">

                    {{-- ĐIỂM KHỞI HÀNH --}}

                    <div class="airport">

                        <span class="airport-label">
                            Điểm khởi hành
                        </span>

                        <div class="city">
                            {{ $flight->departureAirport->city }}
                        </div>

                        <div class="airport-name">
                            {{ $flight->departureAirport->name }}
                        </div>

                        <div class="date">
                            {{ $flight->flight_date->format('d/m/Y') }}
                        </div>

                        <span class="time">
                            {{ substr($flight->departure_time, 0, 5) }}
                        </span>

                    </div>

                    {{-- ĐƯỜNG BAY --}}

                    <div class="route-center">

                        <div class="flight-code">
                            {{ $flight->flight_code }}
                        </div>

                        <div class="route-line"></div>

                        <span class="route-caption">
                            Chuyến bay mới
                        </span>

                    </div>

                    {{-- ĐIỂM ĐẾN --}}

                    <div class="airport airport-arrival">

                        <span class="airport-label">
                            Điểm đến
                        </span>

                        <div class="city">
                            {{ $flight->arrivalAirport->city }}
                        </div>

                        <div class="airport-name">
                            {{ $flight->arrivalAirport->name }}
                        </div>

                        <div class="date">
                            Giờ đến
                        </div>

                        <span class="time">
                            {{ substr($flight->arrival_time, 0, 5) }}
                        </span>

                    </div>

                    {{-- GIÁ VÉ VÀ NÚT CHỌN --}}

                    <div class="new-flight-side">

                        <div>

                            <div class="from-price">
                                Giá từ
                            </div>

                            <div class="price">
                                {{
                                    number_format(
                                        $flight->price,
                                        0,
                                        ',',
                                        '.'
                                    )
                                }} đ
                            </div>

                        </div>

                        <a
                            href="{{ route('ticket.change.seat', [
                                'ticket' => $ticket->id,
                                'flight' => $flight->id
                            ]) }}"
                            class="btn-primary"
                        >
                            Chọn chuyến →
                        </a>

                    </div>

                </div>

            </article>

        @empty

            {{-- ======================================
                 CHƯA CÓ CHUYẾN PHÙ HỢP
            ====================================== --}}

            <div class="empty">

                <div class="empty-icon" aria-hidden="true">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="15"
                            rx="2"
                        />

                        <path d="M7 3v4M17 3v4M3 10h18" />

                        <path d="M9 15h6" />
                    </svg>

                </div>

                <h3>
                    Chưa có chuyến bay phù hợp
                </h3>

                <p>
                    Hiện hệ thống chưa tìm thấy chuyến bay
                    khác đáp ứng điều kiện đổi vé cho
                    hành trình này. Bạn có thể quay lại
                    Lịch sử vé và kiểm tra vào thời điểm khác.
                </p>

                <a
                    href="{{ route('tickets.mine') }}"
                    class="empty-back"
                >
                    ← Quay lại Lịch sử vé
                </a>

            </div>

        @endforelse

    </section>

    {{-- ======================================
         LƯU Ý QUÁ TRÌNH ĐỔI VÉ
    ====================================== --}}

    <div class="notice">

        <span class="notice-mark">!</span>

        <div>

            <strong>
                Lưu ý khi đổi chuyến bay
            </strong>

            <p>
                Vé và ghế hiện tại của bạn vẫn được
                giữ nguyên trong quá trình lựa chọn.
                Ghế cũ chỉ được giải phóng sau khi
                đổi vé thành công.
            </p>

        </div>

    </div>

    {{-- ======================================
         QUAY LẠI
    ====================================== --}}

    <div class="bottom-actions">

        <a
            href="{{ route('tickets.mine') }}"
            class="back-link"
        >
            ← Quay lại Lịch sử vé
        </a>

    </div>

</main>

{{-- ======================================
     FOOTER
====================================== --}}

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
