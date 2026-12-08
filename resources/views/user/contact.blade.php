
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liên hệ và hỗ trợ - VietJet</title>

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
            --light: #f4f7fb;
            --white: #ffffff;
            --text: #283849;
            --muted: #6b7280;
            --border: #dfe6ed;
        }

        body {
            min-height: 100vh;
            background: var(--light);
            color: var(--text);
            font: 14px/1.6 Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        /* =========================================
           THANH THÔNG TIN TRÊN CÙNG
        ========================================= */

        .top-bar {
            background: var(--primary-dark);
            color: white;
            font-size: 13px;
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
            color: var(--secondary);
        }

        /* =========================================
           HEADER
        ========================================= */

        .header {
            background: white;
            position: relative;
            z-index: 5;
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
            gap: 25px;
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
            padding: 27px 15px;
            border-bottom: 3px solid transparent;
            color: #293241;
            font-size: 15px;
            font-weight: 600;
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
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 9px 14px;
            background: var(--danger);
            color: white;
            border: 0;
            border-radius: 6px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #b92334;
        }

        .btn-login,
        .btn-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 9px 15px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-login {
            color: var(--primary);
            border: 1px solid var(--primary);
            background: white;
        }

        .btn-register {
            color: white;
            background: var(--primary);
            border: 1px solid var(--primary);
        }

        /* =========================================
           BANNER GIỐNG TRANG LỊCH SỬ VÉ
        ========================================= */

        .page-banner {
            min-height: 230px;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 31, 58, .95),
                    rgba(0, 59, 112, .52)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
            color: white;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 43px 20px 83px;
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
            color: #ffd356;
        }

        .breadcrumb span {
            color: #e5ebf0;
        }

        .page-banner h1 {
            font-size: 36px;
            line-height: 1.3;
            margin-bottom: 9px;
        }

        .page-banner p {
            max-width: 690px;
            color: #e3ebf3;
            font-size: 14px;
            line-height: 1.7;
        }

        /* =========================================
           NỘI DUNG CHÍNH
        ========================================= */

        .main {
            position: relative;
            z-index: 2;
            max-width: 1100px;
            margin: -48px auto 65px;
            padding: 0 20px;
        }

        .page-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;

            padding: 23px 25px;
            margin-bottom: 22px;

            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 7px 28px rgba(0, 0, 0, .08);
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

        .home-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 10px 16px;

            border: 1px solid #c3d8e8;
            border-radius: 6px;
            background: white;
            color: var(--primary);

            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .home-link:hover {
            background: #edf5fb;
        }

        /* =========================================
           BỐ CỤC HAI CỘT
        ========================================= */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 315px;
            align-items: start;
            gap: 22px;
        }

        /* =========================================
           KHUNG THÔNG TIN LIÊN HỆ
        ========================================= */

        .contact-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(0, 35, 70, .055);
        }

        .panel-header {
            padding: 22px 25px;
            background: var(--primary);
            color: white;
        }

        .panel-header h2 {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .panel-header p {
            color: #dce8f3;
            font-size: 12px;
            line-height: 1.65;
        }

        /* =========================================
           TỪNG KÊNH LIÊN HỆ
        ========================================= */

        .contact-item {
            display: grid;
            grid-template-columns: 43px minmax(0, 1fr);
            gap: 16px;

            padding: 23px 25px;
            border-bottom: 1px solid #e8edf2;
        }

        .contact-item:last-child {
            border-bottom: 0;
        }

        .contact-item-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;

            background: #eef5fb;
            border: 1px solid #dfebf4;
            border-radius: 8px;
            color: var(--primary);
        }

        .contact-item-icon svg {
            width: 20px;
            height: 20px;
        }

        .contact-label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .contact-title {
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .contact-value {
            display: inline-block;
            color: #1e3348;
            font-size: 15px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        a.contact-value:hover {
            color: #0062a5;
            text-decoration: underline;
        }

        .contact-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.65;
            margin-top: 6px;
        }

        .contact-action {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 12px;

            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        .contact-action:hover {
            text-decoration: underline;
        }

        /* =========================================
           KHUNG HỖ TRỢ BÊN PHẢI
        ========================================= */

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .support-box {
            padding: 23px 22px;
            background: var(--primary-dark);
            border-radius: 12px;
            color: white;
            box-shadow: 0 5px 20px rgba(0, 35, 70, .09);
        }

        .support-eyebrow {
            display: block;
            color: #ffd35c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .support-box h3 {
            font-size: 19px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .support-box p {
            color: #d9e6f1;
            font-size: 12px;
            line-height: 1.8;
        }

        .support-button {
            display: flex;
            justify-content: center;
            align-items: center;

            min-height: 43px;
            margin-top: 20px;
            padding: 10px 15px;

            background: var(--secondary);
            border-radius: 6px;
            color: #182d3d;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .support-button:hover {
            background: #e8a900;
        }

        /* =========================================
           TRUY CẬP NHANH
        ========================================= */

        .quick-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
        }

        .quick-panel h3 {
            padding: 17px 19px;
            color: var(--primary);
            font-size: 15px;
            border-bottom: 1px solid var(--border);
        }

        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;

            padding: 14px 19px;
            border-bottom: 1px solid #edf0f4;

            color: #3e5062;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .quick-link:last-child {
            border-bottom: 0;
        }

        .quick-link:hover {
            color: var(--primary);
            background: #f5f9fc;
        }

        .quick-link span:last-child {
            color: #8392a1;
        }

        /* =========================================
           LƯU Ý
        ========================================= */

        .support-note {
            padding: 17px 19px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .support-note h3 {
            color: var(--primary);
            font-size: 13px;
            margin-bottom: 7px;
        }

        .support-note p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* =========================================
           KHUNG CUỐI TRANG
        ========================================= */

        .bottom-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;

            margin-top: 22px;
            padding: 22px 25px;

            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .bottom-panel h3 {
            color: var(--primary);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .bottom-panel p {
            color: var(--muted);
            font-size: 12px;
        }

        .bottom-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 41px;
            padding: 10px 18px;

            background: var(--primary);
            color: white;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .bottom-button:hover {
            background: var(--primary-dark);
        }

        .back-home {
            display: inline-block;
            margin-top: 22px;
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        .back-home:hover {
            text-decoration: underline;
        }

        /* =========================================
           FOOTER
        ========================================= */

        footer {
            padding: 35px 20px;
            background: #031d33;
            color: white;
            text-align: center;
        }

        .footer-logo {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .footer-logo span {
            color: var(--secondary);
        }

        footer p {
            color: #aebdca;
            font-size: 13px;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 1050px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) 285px;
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

            .sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            .support-note {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 650px) {
            .top-bar {
                display: none;
            }

            .navbar {
                min-height: 66px;
            }

            .logo {
                font-size: 24px;
            }

            .user-name {
                display: none;
            }

            .btn-login,
            .btn-register {
                padding: 8px 10px;
                font-size: 11px;
            }

            .page-banner {
                min-height: 210px;
            }

            .banner-inner {
                padding: 32px 16px 79px;
            }

            .page-banner h1 {
                font-size: 27px;
            }

            .page-banner p {
                font-size: 12px;
            }

            .main {
                padding: 0 14px;
            }

            .page-summary {
                padding: 19px 17px;
            }

            .page-summary h2 {
                font-size: 18px;
            }

            .home-link {
                width: 100%;
            }

            .panel-header {
                padding: 18px;
            }

            .contact-item {
                padding: 19px 17px;
                grid-template-columns: 37px minmax(0, 1fr);
                gap: 12px;
            }

            .contact-item-icon {
                width: 37px;
                height: 37px;
            }

            .contact-title {
                font-size: 15px;
            }

            .sidebar {
                display: flex;
                flex-direction: column;
            }

            .bottom-panel {
                padding: 20px 17px;
            }

            .bottom-button {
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

            @auth
                <a href="{{ route('tickets.mine') }}"
                   class="nav-link">
                    Lịch sử vé
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="nav-link">
                    Thông báo
                </a>
            @endauth

            <a href="{{ route('contact') }}"
               class="nav-link active"
               aria-current="page">
                Liên hệ
            </a>

        </div>

        <div class="nav-actions">

            @guest
                <a href="{{ route('dang-nhap') }}"
                   class="btn-login">
                    Đăng nhập
                </a>

                <a href="{{ route('dang-ky') }}"
                   class="btn-register">
                    Đăng ký
                </a>
            @else
                <span class="user-name">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('dang-xuat') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                            class="logout-btn">
                        Đăng xuất
                    </button>
                </form>
            @endguest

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

            <span>Liên hệ</span>
        </div>

        <h1>Liên hệ và hỗ trợ</h1>

        <p>
            Thông tin liên hệ và các kênh hỗ trợ dành
            cho khách hàng sử dụng website đặt vé máy bay VietJet.
        </p>

    </div>

</section>

{{-- =========================================
     NỘI DUNG CHÍNH
========================================= --}}

<main class="main">

    {{-- =========================================
         KHUNG GIỚI THIỆU
    ========================================= --}}

    <section class="page-summary">

        <div>
            <h2>Trung tâm hỗ trợ khách hàng</h2>

            <p>
                Hỗ trợ thông tin đặt vé, chuyến bay,
                hành lý và quá trình sử dụng website.
            </p>
        </div>

        <a href="{{ route('trang-chu') }}"
           class="home-link">
            ← Quay lại trang chủ
        </a>

    </section>

    {{-- =========================================
         THÔNG TIN HỖ TRỢ + TRUY CẬP NHANH
    ========================================= --}}

    <div class="content-grid">

        {{-- CỘT THÔNG TIN LIÊN HỆ --}}

        <section class="contact-panel">

            <div class="panel-header">
                <h2>Thông tin liên hệ</h2>

                <p>
                    Lựa chọn kênh liên hệ phù hợp
                    để được hỗ trợ và giải đáp thông tin.
                </p>
            </div>

            {{-- SỐ ĐIỆN THOẠI --}}

            <div class="contact-item">

                <div class="contact-item-icon"
                     aria-hidden="true">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2
                                 19.8 19.8 0 0 1-8.6-3.1
                                 19.5 19.5 0 0 1-6-6
                                 19.8 19.8 0 0 1-3.1-8.7
                                 A2 2 0 0 1 4.1 2h3
                                 a2 2 0 0 1 2 1.7
                                 c.12.96.35 1.9.68 2.8
                                 a2 2 0 0 1-.45 2.1
                                 L8.1 9.9
                                 a16 16 0 0 0 6 6
                                 l1.3-1.3
                                 a2 2 0 0 1 2.1-.45
                                 c.9.33 1.84.56 2.8.68
                                 A2 2 0 0 1 22 16.9z"/>
                    </svg>

                </div>

                <div>
                    <span class="contact-label">
                        Kênh hỗ trợ qua điện thoại
                    </span>

                    <h3 class="contact-title">
                        Tổng đài hỗ trợ
                    </h3>

                    <a href="tel:19006868"
                       class="contact-value">
                        1900 6868
                    </a>

                    <p class="contact-description">
                        Liên hệ tổng đài khi bạn cần
                        được hỗ trợ trực tiếp về thông tin
                        đặt vé và chuyến bay.
                    </p>

                   
                </div>

            </div>

            {{-- EMAIL --}}

            <div class="contact-item">

                <div class="contact-item-icon"
                     aria-hidden="true">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="5"
                              width="18"
                              height="14"
                              rx="2"/>

                        <path d="m3 7 9 6 9-6"/>
                    </svg>

                </div>

                <div>
                    <span class="contact-label">
                        Kênh hỗ trợ qua email
                    </span>

                    <h3 class="contact-title">
                        Email hỗ trợ
                    </h3>

                    <a href="mailto:hotro@vietjet.vn"
                       class="contact-value">
                        hotro@vietjet.vn
                    </a>

                    <p class="contact-description">
                        Gửi nội dung cần hỗ trợ
                        và các thông tin liên quan
                        đến yêu cầu của bạn qua email.
                    </p>

                    
                </div>

            </div>

            {{-- THỜI GIAN HỖ TRỢ --}}

            <div class="contact-item">

                <div class="contact-item-icon"
                     aria-hidden="true">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12"
                                cy="12"
                                r="9"/>

                        <path d="M12 7v5l4 2"/>
                    </svg>

                </div>

                <div>
                    <span class="contact-label">
                        Lịch hỗ trợ khách hàng
                    </span>

                    <h3 class="contact-title">
                        Thời gian hỗ trợ
                    </h3>

                    <span class="contact-value">
                        08:00 – 22:00
                    </span>

                    <p class="contact-description">
                        Thứ Hai đến Chủ Nhật.
                        Bạn có thể liên hệ trong
                        khung thời gian hỗ trợ trên.
                    </p>
                </div>

            </div>

        </section>

        {{-- =========================================
             CỘT BÊN PHẢI
        ========================================= --}}

        <aside class="sidebar">

            {{-- HỖ TRỢ ĐẶT VÉ --}}

            <section class="support-box">

                <span class="support-eyebrow">
                    DỊCH VỤ ĐẶT VÉ
                </span>

                <h3>
                    Bạn cần đặt vé máy bay?
                </h3>

                <p>
                    Truy cập chức năng tìm kiếm
                    chuyến bay để lựa chọn hành trình,
                    ngày bay và ghế ngồi phù hợp.
                </p>

                <a href="{{ route('flights.search.form') }}"
                   class="support-button">
                    Tìm chuyến bay →
                </a>

            </section>

            {{-- TRUY CẬP NHANH --}}

            <section class="quick-panel">

                <h3>Truy cập nhanh</h3>

                <a href="{{ route('trang-chu') }}"
                   class="quick-link">

                    <span>Trang chủ</span>
                    <span>→</span>
                </a>

                <a href="{{ route('flights.search.form') }}"
                   class="quick-link">

                    <span>Tìm kiếm chuyến bay</span>
                    <span>→</span>
                </a>

                @auth

                    <a href="{{ route('tickets.mine') }}"
                       class="quick-link">

                        <span>Lịch sử vé</span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('notifications.index') }}"
                       class="quick-link">

                        <span>Thông báo của tôi</span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="quick-link">

                        <span>Thông tin cá nhân</span>
                        <span>→</span>
                    </a>

                @endauth

            </section>

            {{-- LƯU Ý HỖ TRỢ --}}

            <section class="support-note">

                <h3>Thông tin cần chuẩn bị</h3>

                <p>
                    Khi cần hỗ trợ về vé đã đặt,
                    bạn nên chuẩn bị mã đặt vé
                    và mô tả nội dung cần giải đáp
                    để quá trình trao đổi thuận tiện hơn.
                </p>

            </section>

        </aside>

    </div>

    {{-- =========================================
         HỖ TRỢ KHÁCH HÀNG ĐÃ ĐẶT VÉ
    ========================================= --}}

    <section class="bottom-panel">

        <div>
            <h3>
                Bạn đã đặt vé trên hệ thống?
            </h3>

            <p>
                Truy cập lịch sử vé để kiểm tra
                thông tin đơn đặt, trạng thái thanh toán
                và hành trình của bạn.
            </p>
        </div>

        @auth
            <a href="{{ route('tickets.mine') }}"
               class="bottom-button">
                Xem lịch sử vé →
            </a>
        @else
            <a href="{{ route('dang-nhap') }}"
               class="bottom-button">
                Đăng nhập để xem vé →
            </a>
        @endauth

    </section>

    <a href="{{ route('trang-chu') }}"
       class="back-home">
        ← Quay lại trang chủ
    </a>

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

</body>
</html>
