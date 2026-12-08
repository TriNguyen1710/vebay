
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hủy vé máy bay - Vietjet</title>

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
            --danger-dark: #b4232f;
            --background: #f4f7fb;
            --white: #ffffff;
            --text: #253648;
            --muted: #718096;
            --border: #dce5ed;
            --success: #198754;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font: 14px/1.6 Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* ========================================
           THANH THÔNG TIN TRÊN CÙNG
        ======================================== */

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
            color: #e6edf5;
        }

        .top-bar a:hover {
            color: var(--secondary);
        }

        /* ========================================
           HEADER VÀ MENU VIETJET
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
            border: 0;
            border-radius: 6px;
            background: var(--danger);
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: var(--danger-dark);
        }

        .login-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        /* ========================================
           BANNER MÁY BAY
        ======================================== */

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
            padding: 37px 20px 85px;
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
            margin-bottom: 9px;
            font-size: 34px;
            line-height: 1.3;
        }

        .page-banner p {
            max-width: 720px;
            color: #e1ebf4;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ========================================
           NỘI DUNG CHÍNH
        ======================================== */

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
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 22px;
            padding: 23px 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 7px 24px rgba(0, 33, 65, .07);
        }

        .page-summary h2 {
            color: var(--primary);
            font-size: 20px;
            margin-bottom: 5px;
        }

        .page-summary p {
            color: var(--muted);
            font-size: 12px;
        }

        .back-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 10px 16px;
            background: white;
            border: 1px solid #c5d9e8;
            border-radius: 6px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .back-top:hover {
            background: #edf5fb;
        }

        /* ========================================
           BỐ CỤC HAI CỘT
        ======================================== */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 405px;
            align-items: start;
            gap: 22px;
        }

        .left-column {
            min-width: 0;
        }

        .card {
            margin-bottom: 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 35, 68, .045);
        }

        .card-header {
            padding: 20px 23px;
            border-bottom: 1px solid #e8edf2;
        }

        .card-header h2 {
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 5px;
        }

        .card-header p {
            color: var(--muted);
            font-size: 12px;
        }

        .card-body {
            padding: 23px;
        }

        /* ========================================
           THÔNG TIN VÉ
        ======================================== */

        .ticket-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .ticket-heading h3 {
            color: var(--primary);
            font-size: 15px;
        }

        .ticket-code {
            padding: 7px 11px;
            border: 1px solid #d0e2ef;
            border-radius: 6px;
            background: #f1f7fc;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .ticket-summary {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .ticket-top {
            padding: 14px 19px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .ticket-top-logo {
            font-size: 18px;
            font-weight: 800;
        }

        .ticket-top-logo span {
            color: var(--secondary);
        }

        .ticket-top-text {
            color: #dbe8f2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
        }

        /* ========================================
           HÀNH TRÌNH BAY
        ======================================== */

        .flight-route {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 95px minmax(0, 1fr);
            align-items: center;
            gap: 10px;
            padding: 22px 19px;
            border-bottom: 1px solid #e8edf2;
        }

        .airport {
            min-width: 0;
        }

        .airport-arrival {
            text-align: right;
        }

        .airport-label {
            display: block;
            margin-bottom: 6px;
            color: #8493a2;
            font-size: 10px;
            font-weight: 700;
        }

        .airport-city {
            color: var(--primary);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .airport-time {
            color: #42586c;
            font-size: 13px;
            font-weight: 800;
        }

        .flight-middle {
            text-align: center;
        }

        .flight-symbol {
            color: var(--primary);
            font-size: 19px;
            margin-bottom: 7px;
        }

        .flight-line {
            position: relative;
            height: 2px;
            margin-bottom: 8px;
            background: #c5d5e1;
        }

        .flight-line::before,
        .flight-line::after {
            content: '';
            position: absolute;
            top: -3px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }

        .flight-line::before {
            left: 0;
        }

        .flight-line::after {
            right: 0;
        }

        .flight-code {
            color: #657b8e;
            font-size: 11px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* ========================================
           CHI TIẾT VÉ
        ======================================== */

        .ticket-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 22px;
            row-gap: 5px;
            padding: 18px 20px;
            background: #fafcfe;
        }

        .detail-item {
            padding: 8px 0;
            min-width: 0;
        }

        .detail-label {
            display: block;
            margin-bottom: 5px;
            color: #8390a0;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .detail-value {
            color: #294259;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .detail-value.price {
            color: #b42318;
        }

        .seat-tag {
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        /* ========================================
           KHUNG SỐ TIỀN HOÀN
        ======================================== */

        .refund-panel {
            margin-bottom: 20px;
            padding: 21px 23px;
            background: #fffaec;
            border: 1px solid #eadba8;
            border-left: 4px solid var(--secondary);
            border-radius: 10px;
        }

        .refund-label {
            display: block;
            color: #64522c;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .refund-amount {
            display: block;
            margin-bottom: 10px;
            color: #b42318;
            font-size: 29px;
            line-height: 1.3;
            font-weight: 800;
        }

        .refund-percentage {
            color: #846620;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .refund-help {
            color: #796b4c;
            font-size: 12px;
            line-height: 1.7;
        }

        /* ========================================
           FORM NGÂN HÀNG
        ======================================== */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #364b5c;
            font-size: 13px;
            font-weight: 700;
        }

        .required {
            color: var(--danger);
        }

        .form-group input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            background: white;
            border: 1px solid #d3dfe8;
            border-radius: 7px;
            outline: none;
            color: #273b4b;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 59, 112, .08);
        }

        .form-group input::placeholder {
            color: #9aa7b4;
        }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 11px;
        }

        .error-summary {
            padding: 14px 16px;
            margin-bottom: 20px;
            background: #fff1f2;
            border: 1px solid #efc3ca;
            border-radius: 7px;
            color: #962a36;
            font-size: 12px;
            line-height: 1.7;
        }

        /* ========================================
           THÔNG BÁO QUY TRÌNH
        ======================================== */

        .notice {
            padding: 15px 17px;
            margin-bottom: 18px;
            background: #f1f7fc;
            border: 1px solid #d5e4f0;
            border-left: 3px solid var(--primary);
            border-radius: 7px;
            color: #476175;
            font-size: 12px;
            line-height: 1.75;
        }

        .notice strong {
            color: var(--primary);
        }

        .warning-box {
            padding: 15px 17px;
            margin-bottom: 18px;
            background: #fff7f7;
            border: 1px solid #f0d1d5;
            border-left: 3px solid var(--danger);
            border-radius: 7px;
        }

        .warning-title {
            color: #9e2b37;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .warning-box p {
            color: #79545b;
            font-size: 12px;
            line-height: 1.75;
        }

        /* ========================================
           NÚT THAO TÁC
        ======================================== */

        .actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 17px;
            border-top: 1px solid #e7edf2;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
            cursor: pointer;
        }

        .btn-back {
            background: white;
            color: var(--primary);
            border-color: #bfd4e3;
        }

        .btn-back:hover {
            background: #f0f6fb;
        }

        .btn-cancel {
            color: white;
            background: var(--danger);
        }

        .btn-cancel:hover {
            background: var(--danger-dark);
        }

        /* ========================================
           FOOTER
        ======================================== */

        .footer {
            padding: 34px 20px;
            background: #031d33;
            color: white;
            text-align: center;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .footer-logo span {
            color: var(--secondary);
        }

        .footer p {
            color: #b7c5d1;
            font-size: 12px;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 1050px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) 370px;
                gap: 17px;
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

            .left-column {
                display: grid;
                grid-template-columns: 1fr 1fr;
                align-items: start;
                gap: 16px;
            }

            .left-column .card,
            .left-column .refund-panel {
                margin-bottom: 0;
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

            .back-top {
                width: 100%;
            }

            .left-column {
                display: block;
            }

            .left-column .card,
            .left-column .refund-panel {
                margin-bottom: 18px;
            }

            .card-header,
            .card-body {
                padding: 18px 16px;
            }

            .flight-route {
                grid-template-columns: 1fr 65px 1fr;
                gap: 7px;
                padding: 17px 13px;
            }

            .airport-city {
                font-size: 17px;
            }

            .airport-label,
            .flight-code {
                font-size: 10px;
            }

            .ticket-details {
                padding: 15px;
                gap: 6px 12px;
            }

            .refund-amount {
                font-size: 25px;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .btn {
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

            <a href="{{ route('trang-chu') }}" class="nav-link">
                Trang chủ
            </a>

            <a href="{{ route('flights.search.form') }}" class="nav-link">
                Đặt vé
            </a>

            @auth
                <a href="{{ route('tickets.mine') }}" class="nav-link active">
                    Lịch sử vé
                </a>

                <a href="{{ route('notifications.index') }}" class="nav-link">
                    Thông báo
                </a>
            @endauth

            <a href="{{ route('contact') }}" class="nav-link">
                Liên hệ
            </a>

        </div>

        <div class="nav-actions">

            @auth

                <span class="user-name">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('dang-xuat') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Đăng xuất
                    </button>
                </form>

            @else

                <a href="{{ route('dang-nhap') }}" class="login-link">
                    Đăng nhập
                </a>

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

            <span>Hủy vé</span>

        </div>

        <h1>Yêu cầu hủy vé</h1>

        <p>
            Kiểm tra thông tin chuyến bay, số tiền
            dự kiến hoàn và tài khoản ngân hàng
            trước khi xác nhận hủy vé.
        </p>

    </div>
</section>

{{-- ========================================
     NỘI DUNG CHÍNH
======================================== --}}

<main class="main">

    {{-- KHUNG GIỚI THIỆU --}}

    <section class="page-summary">

        <div>

            <h2>Xác nhận thông tin hủy vé</h2>

            <p>
                Yêu cầu chỉ áp dụng cho vé đang chọn.
                Nếu đơn có nhiều hành khách,
                các vé còn lại không bị hủy.
            </p>

        </div>

        <a href="{{ route('tickets.mine') }}"
           class="back-top">
            ← Quay lại Lịch sử vé
        </a>

    </section>

    {{-- ========================================
         BỐ CỤC HAI CỘT
    ======================================== --}}

    <div class="content-grid">

        {{-- ========================================
             CỘT TRÁI: VÉ VÀ SỐ TIỀN HOÀN
        ======================================== --}}

        <div class="left-column">

            <section class="card">

                <div class="card-header">
                    <h2>Thông tin vé cần hủy</h2>

                    <p>
                        Kiểm tra kỹ thông tin hành khách
                        và chuyến bay trước khi tiếp tục.
                    </p>
                </div>

                <div class="card-body">

                    <div class="ticket-heading">

                        <h3>Chi tiết vé máy bay</h3>

                        <span class="ticket-code">
                            {{ $ticket->ticket_code }}
                        </span>

                    </div>

                    <div class="ticket-summary">

                        {{-- HEADER VÉ --}}

                        <div class="ticket-top">

                            <div class="ticket-top-logo">
                                Viet<span>jet</span>
                            </div>

                            <div class="ticket-top-text">
                                ELECTRONIC TICKET
                            </div>

                        </div>

                        {{-- ========================================
                             HÀNH TRÌNH
                        ======================================== --}}

                        <div class="flight-route">

                            <div class="airport">

                                <span class="airport-label">
                                    Điểm khởi hành
                                </span>

                                <div class="airport-city">
                                    {{ $ticket->flight->departureAirport->city }}
                                </div>

                                <div class="airport-time">
                                    {{ substr($ticket->flight->departure_time, 0, 5) }}
                                </div>

                            </div>

                            <div class="flight-middle">

                                <div class="flight-symbol">
                                    ✈
                                </div>

                                <div class="flight-line"></div>

                                <div class="flight-code">
                                    {{ $ticket->flight->flight_code }}
                                </div>

                            </div>

                            <div class="airport airport-arrival">

                                <span class="airport-label">
                                    Điểm đến
                                </span>

                                <div class="airport-city">
                                    {{ $ticket->flight->arrivalAirport->city }}
                                </div>

                                <div class="airport-time">
                                    {{ substr($ticket->flight->arrival_time, 0, 5) }}
                                </div>

                            </div>

                        </div>

                        {{-- ========================================
                             CHI TIẾT VÉ
                        ======================================== --}}

                        <div class="ticket-details">

                            <div class="detail-item">

                                <span class="detail-label">
                                    Mã vé
                                </span>

                                <span class="detail-value">
                                    {{ $ticket->ticket_code }}
                                </span>

                            </div>

                            <div class="detail-item">

                                <span class="detail-label">
                                    Hành khách
                                </span>

                                <span class="detail-value">
                                    {{ $ticket->passenger_name }}
                                </span>

                            </div>

                            <div class="detail-item">

                                <span class="detail-label">
                                    Số ghế
                                </span>

                                <span class="seat-tag">
                                    {{ $ticket->flightSeat->seat_number }}
                                </span>

                            </div>

                            <div class="detail-item">

                                <span class="detail-label">
                                    Ngày bay
                                </span>

                                <span class="detail-value">
                                    {{ $ticket->flight->flight_date->format('d/m/Y') }}
                                </span>

                            </div>

                            <div class="detail-item">

                                <span class="detail-label">
                                    Hạng ghế
                                </span>

                                <span class="detail-value">
                                    {{
                                        $ticket->seat_class === 'vip'
                                            ? 'VIP'
                                            : 'Phổ thông'
                                    }}
                                </span>

                            </div>

                            <div class="detail-item">

                                <span class="detail-label">
                                    Giá vé
                                </span>

                                <span class="detail-value price">
                                    {{
                                        number_format(
                                            $ticket->price,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }} đ
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </section>

            {{-- ========================================
                 SỐ TIỀN DỰ KIẾN HOÀN
                 GIỮ NGUYÊN BIẾN TỪ CONTROLLER
            ======================================== --}}

            <section class="refund-panel">

                <span class="refund-label">
                    Số tiền dự kiến hoàn
                </span>

                <strong class="refund-amount">
                    {{
                        number_format(
                            $refundAmount,
                            0,
                            ',',
                            '.'
                        )
                    }} đ
                </strong>

                <div class="refund-percentage">

                    Tỷ lệ hoàn tiền hiện tại:

                    <strong>
                        {{
                            rtrim(
                                rtrim(
                                    number_format(
                                        (float) $refundPercentage,
                                        2,
                                        '.',
                                        ''
                                    ),
                                    '0'
                                ),
                                '.'
                            )
                        }}%
                    </strong>

                </div>

                <p class="refund-help">
                    Số tiền được tính từ giá vé
                    và tỷ lệ hoàn tiền do Admin thiết lập.
                    Đây chỉ là số tiền dự kiến,
                    chưa phải giao dịch hoàn tiền thực tế.
                </p>

            </section>

        </div>

        {{-- ========================================
             CỘT PHẢI: THÔNG TIN HOÀN TIỀN
        ======================================== --}}

        <section class="card">

            <div class="card-header">

                <h2>Thông tin nhận hoàn tiền</h2>

                <p>
                    Nhập chính xác tài khoản ngân hàng
                    để Admin xử lý yêu cầu hoàn tiền.
                </p>

            </div>

            <div class="card-body">

                {{-- ========================================
                     HIỂN THỊ LỖI
                ======================================== --}}

                @if($errors->any())

                    <div class="error-summary">

                        <strong>
                            Vui lòng kiểm tra lại thông tin:
                        </strong>

                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach

                    </div>

                @endif

                @if(session('error'))

                    <div class="error-summary">
                        {{ session('error') }}
                    </div>

                @endif

                {{-- ========================================
                     FORM HỦY VÉ
                     GIỮ NGUYÊN ROUTE VÀ CÁC INPUT
                ======================================== --}}

                <form
                    action="{{ route('ticket.cancel.submit', $ticket->id) }}"
                    method="POST"
                    onsubmit="return confirm('Bạn chắc chắn muốn hủy vé này? Ghế sẽ được giải phóng ngay.');"
                >
                    @csrf

                    {{-- TÊN NGÂN HÀNG --}}

                    <div class="form-group">

                        <label for="refund_bank_name">

                            Tên ngân hàng
                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            id="refund_bank_name"
                            name="refund_bank_name"
                            value="{{ old('refund_bank_name') }}"
                            placeholder="Ví dụ: Vietcombank, MB Bank, BIDV..."
                            maxlength="100"
                            autocomplete="off"
                            required
                        >

                        @error('refund_bank_name')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- SỐ TÀI KHOẢN --}}

                    <div class="form-group">

                        <label for="refund_account_number">

                            Số tài khoản ngân hàng
                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            id="refund_account_number"
                            name="refund_account_number"
                            value="{{ old('refund_account_number') }}"
                            placeholder="Nhập số tài khoản nhận tiền"
                            maxlength="50"
                            inputmode="numeric"
                            autocomplete="off"
                            required
                        >

                        @error('refund_account_number')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- TÊN CHỦ TÀI KHOẢN --}}

                    <div class="form-group">

                        <label for="refund_account_name">

                            Tên chủ tài khoản
                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            id="refund_account_name"
                            name="refund_account_name"
                            value="{{ old('refund_account_name') }}"
                            placeholder="Nhập đúng họ và tên chủ tài khoản"
                            maxlength="100"
                            autocomplete="off"
                            required
                        >

                        @error('refund_account_name')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- ========================================
                         THÔNG BÁO QUY TRÌNH
                    ======================================== --}}

                    <div class="notice">

                        Sau khi gửi yêu cầu, vé sẽ chuyển sang
                        trạng thái <strong>Đã hủy</strong>.

                        Ghế sẽ được mở lại và thông tin hoàn tiền
                        được gửi đến Admin.

                        Trạng thái hoàn tiền sẽ hiển thị là
                        <strong>Chờ Admin xác nhận</strong>
                        cho đến khi được xử lý.

                    </div>

                    {{-- ========================================
                         CẢNH BÁO TRƯỚC KHI HỦY
                    ======================================== --}}

                    <div class="warning-box">

                        <div class="warning-title">
                            Lưu ý trước khi hủy vé
                        </div>

                        <p>
                            Việc hủy vé sẽ giải phóng ghế đang chọn.
                            Bạn nên kiểm tra chính xác mã vé
                            và tên hành khách trước khi tiếp tục.

                            Với đơn nhiều hành khách,
                            thao tác này chỉ áp dụng
                            cho vé đang được hiển thị.
                        </p>

                    </div>

                    {{-- ========================================
                         NÚT XÁC NHẬN HỦY VÉ
                    ======================================== --}}

                    <div class="actions">

                        <a
                            href="{{ route('tickets.mine') }}"
                            class="btn btn-back"
                        >
                            Quay lại
                        </a>

                        <button
                            type="submit"
                            class="btn btn-cancel"
                        >
                            Xác nhận hủy vé
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </div>

</main>

{{-- ========================================
     FOOTER
======================================== --}}

<footer class="footer">

    <div class="footer-logo">
        Viet<span>jet</span>
    </div>

    <p>
        Website đặt vé máy bay tích hợp nhận diện khuôn mặt.
    </p>

</footer>

</body>
</html>
