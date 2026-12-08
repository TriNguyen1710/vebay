
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chọn hành lý - Vietjet</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #003b70;
            --primary-dark: #00294f;
            --primary-light: #edf5fb;
            --secondary: #f4b400;
            --white: #ffffff;
            --background: #f4f7fb;
            --text: #253647;
            --muted: #68798c;
            --border: #dce5ed;
            --success: #198754;
            --danger: #dc3545;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        button,
        input {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =====================================
           THANH THÔNG TIN VIETJET
        ===================================== */

        .top-info {
            background: var(--primary-dark);
            color: white;
            font-size: 12px;
        }

        .top-info-inner {
            max-width: 1240px;
            min-height: 36px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .top-info-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .top-info a {
            color: white;
        }

        .top-info a:hover {
            color: #ffd568;
        }

        /* =====================================
           HEADER VÀ MENU
        ===================================== */

        .site-header {
            position: relative;
            z-index: 4;
            background: white;
            box-shadow: 0 3px 15px rgba(0, 32, 61, .08);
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

        .brand {
            color: var(--primary);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand span {
            color: var(--secondary);
        }

        .nav-menu,
        .nav-actions {
            display: flex;
            align-items: center;
        }

        .nav-actions {
            gap: 13px;
        }

        .nav-link {
            display: inline-block;
            color: #344354;
            font-size: 14px;
            font-weight: 600;
            padding: 26px 14px;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            border-bottom-color: var(--secondary);
        }

        .user-name {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 9px 14px;
            background: var(--danger);
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .login-link {
            color: var(--primary);
            font-weight: 700;
        }

        /* =====================================
           BANNER MÁY BAY
        ===================================== */

        .page-banner {
            min-height: 232px;
            color: white;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 31, 58, .96),
                    rgba(0, 59, 112, .58)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 38px 20px 90px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #ffd568;
        }

        .breadcrumb span {
            color: #e0e9f3;
        }

        .page-banner h1 {
            font-size: 34px;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .page-banner p {
            max-width: 660px;
            color: #e1ebf3;
            font-size: 14px;
        }

        /* =====================================
           NỘI DUNG CHÍNH
        ===================================== */

        .content {
            width: min(1100px, calc(100% - 40px));
            position: relative;
            z-index: 2;
            margin: -49px auto 0;
            padding-bottom: 54px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 23px 27px;
            margin-bottom: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(0, 34, 65, .075);
        }

        .eyebrow {
            display: block;
            margin-bottom: 5px;
            color: #a27700;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .page-heading h2 {
            color: var(--primary);
            font-size: 21px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 3px;
        }

        .step-pill {
            padding: 11px 15px;
            background: #f4f9fd;
            border: 1px solid #d8e7f3;
            border-radius: 7px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        /* =====================================
           KHUNG CHỌN HÀNH LÝ
        ===================================== */

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 22px;
            box-shadow: 0 5px 22px rgba(0, 35, 69, .055);
        }

        .card-header {
            position: relative;
            padding: 22px 26px 19px;
            border-bottom: 1px solid #e8edf3;
        }

        .card-header::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20px;
            bottom: 20px;
            width: 4px;
            background: var(--secondary);
            border-radius: 0 3px 3px 0;
        }

        .card-header h2 {
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 4px;
        }

        .card-header p {
            color: var(--muted);
            font-size: 12px;
        }

        .card-body {
            padding: 26px;
        }

        /* =====================================
           HÀNH LÝ XÁCH TAY
        ===================================== */

        .carry-on-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 19px 22px;
            border: 1px solid #d8e7f3;
            border-radius: 9px;
            background: #f3f8fc;
        }

        .carry-on-title {
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .carry-on-text {
            color: #61778a;
            font-size: 12px;
        }

        .carry-on-weight {
            color: var(--primary);
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* =====================================
           CHIỀU ĐI VÀ CHIỀU VỀ
        ===================================== */

        .trip-section {
            margin-bottom: 26px;
        }

        .trip-section:last-child {
            margin-bottom: 0;
        }

        .trip-title {
            margin-bottom: 14px;
            padding-left: 10px;
            border-left: 3px solid var(--primary);
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        /* =====================================
           DANH SÁCH GÓI HÀNH LÝ
        ===================================== */

        .packages {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .package-option {
            position: relative;
            display: block;
            min-width: 0;
        }

        .package-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .package-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 17px;
            height: 100%;
            min-height: 154px;
            padding: 21px 19px;
            background: white;
            border: 1px solid #d6e1ea;
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .package-card::after {
            content: '';
            position: absolute;
            top: 18px;
            right: 18px;
            width: 17px;
            height: 17px;
            background: white;
            border: 2px solid #b3c1ce;
            border-radius: 50%;
        }

        .package-card:hover {
            border-color: #8bb1cf;
            background: #fbfdff;
        }

        .package-option input:checked + .package-card {
            padding: 20px 18px;
            background: #f3f8fd;
            border: 2px solid var(--primary);
            box-shadow: 0 3px 12px rgba(0, 59, 112, .06);
        }

        .package-option input:checked + .package-card::after {
            border-color: var(--primary);
            background: radial-gradient(
                circle at center,
                var(--primary) 0 4px,
                white 5px
            );
        }

        .package-option input:focus-visible + .package-card {
            outline: 3px solid #98c6ed;
            outline-offset: 3px;
        }

        .package-name {
            padding-right: 20px;
            margin-bottom: 6px;
            color: var(--primary-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
        }

        .package-weight {
            color: #697d8d;
            font-size: 12px;
        }

        .package-price {
            margin-top: auto;
            color: #b42318;
            font-size: 19px;
            font-weight: 800;
        }

        .package-free .package-price {
            color: var(--success);
        }

        .empty {
            padding: 20px;
            border: 1px dashed #cbd5df;
            border-radius: 8px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        /* =====================================
           TÓM TẮT PHÍ HÀNH LÝ
        ===================================== */

        .summary {
            margin-top: 23px;
            padding: 18px 21px;
            background: #fffaec;
            border: 1px solid #f0dfa8;
            border-left: 4px solid var(--secondary);
            border-radius: 8px;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 7px 0;
            border-bottom: 1px solid #eee4c6;
            font-size: 13px;
        }

        .summary-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .summary-label {
            color: #685c42;
        }

        .summary-value {
            color: #293e51;
            font-weight: 800;
            text-align: right;
        }

        .summary-row:last-child .summary-value {
            color: #b42318;
            font-size: 17px;
        }

        /* =====================================
           NÚT QUAY LẠI / TIẾP TỤC
        ===================================== */

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 23px;
            padding-top: 20px;
            border-top: 1px solid #dfe6ec;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 11px 20px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 800;
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border-color: #bad0e1;
        }

        .btn-secondary:hover {
            background: #f1f7fc;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        /* =====================================
           NHIỀU HÀNH KHÁCH
        ===================================== */

        .passenger-card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .passenger-name {
            color: var(--primary);
            font-size: 18px;
            font-weight: 800;
        }

        .passenger-number {
            display: inline-block;
            padding: 6px 11px;
            background: #f2f7fb;
            border: 1px solid #d7e5f0;
            border-radius: 6px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        .passenger-note {
            margin-bottom: 21px;
            padding: 16px 19px;
            background: #f2f8fc;
            border: 1px solid #d4e6f2;
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            color: #435b70;
            font-size: 13px;
            line-height: 1.7;
        }

        .passenger-baggage-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 21px;
            padding: 15px 19px;
            background: #f7f9fb;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
        }

        .passenger-baggage-total strong {
            color: #b42318;
            font-size: 18px;
        }

        .total-group-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 22px;
            padding: 21px 23px;
            background: #fff9e8;
            border: 1px solid #f0dfa8;
            border-left: 4px solid var(--secondary);
            border-radius: 9px;
        }

        .total-group-box span {
            color: #62543b;
            font-size: 14px;
            font-weight: 700;
        }

        .total-group-box strong {
            color: #b42318;
            font-size: 22px;
            font-weight: 800;
        }

        /* =====================================
           LỖI
        ===================================== */

        .alert-error {
            margin-bottom: 20px;
            padding: 15px 17px;
            background: #fff1f2;
            border: 1px solid #f0c5cc;
            border-radius: 8px;
            color: #992d39;
            font-size: 13px;
        }

        .alert-error ul {
            margin-top: 7px;
            padding-left: 20px;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .site-footer {
            padding: 31px 20px;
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

        .site-footer p {
            margin-top: 4px;
            color: #b5c3d0;
            font-size: 12px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 950px) {
            .nav-menu {
                display: none;
            }
        }

        @media (max-width: 760px) {
            .packages {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-heading {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .top-info {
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
                padding: 30px 16px 79px;
            }

            .content {
                width: calc(100% - 28px);
            }

            .card-header,
            .card-body {
                padding: 19px 17px;
            }

            .packages {
                grid-template-columns: 1fr;
            }

            .package-card {
                min-height: 130px;
            }

            .carry-on-box,
            .total-group-box,
            .passenger-baggage-total {
                flex-direction: column;
                align-items: flex-start;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .btn,
            .step-pill {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="page">

    {{-- =====================================
         THANH THÔNG TIN
    ===================================== --}}

    <div class="top-info">
        <div class="top-info-inner">

            <div class="top-info-group">
                <span>Website đặt vé máy bay trực tuyến</span>
                <span>Hỗ trợ: 1900 6868</span>
            </div>

            <div class="top-info-group">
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

    {{-- =====================================
         MENU CHÍNH
    ===================================== --}}

    <header class="site-header">
        <nav class="navbar">

            <a href="{{ route('trang-chu') }}" class="brand">
                Viet<span>Jet</span>
            </a>

            <div class="nav-menu">

                <a href="{{ route('trang-chu') }}" class="nav-link">
                    Trang chủ
                </a>

                <a href="{{ route('flights.search.form') }}"
                   class="nav-link active">
                    Đặt vé
                </a>

                @auth
                    <a href="{{ route('tickets.mine') }}" class="nav-link">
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

    {{-- =====================================
         BANNER
    ===================================== --}}

    <section class="page-banner">

        <div class="banner-inner">

            <div class="breadcrumb">
                <a href="{{ route('trang-chu') }}">Trang chủ</a>
                <span>/</span>
                <a href="{{ route('flights.search.form') }}">Đặt vé</a>
                <span>/</span>
                <span>Chọn hành lý</span>
            </div>

            <h1>Chọn hành lý</h1>

            <p>
                Lựa chọn hành lý ký gửi phù hợp cho từng hành khách
                trước khi tiếp tục xác thực khuôn mặt.
            </p>

        </div>

    </section>

    <main class="content">

        {{-- =====================================
             GIỚI THIỆU TRANG
        ===================================== --}}

        <section class="page-heading">

            <div>
                <span class="eyebrow">Dịch vụ bổ sung</span>

                <h2>Thông tin hành lý</h2>

                <p>
                    Chọn gói hành lý phù hợp.
                    Bạn có thể không mua thêm hành lý ký gửi.
                </p>
            </div>

            <div class="step-pill">
                Bước tiếp theo: Quét khuôn mặt
            </div>

        </section>

        {{-- =====================================
             HIỂN THỊ LỖI
        ===================================== --}}

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">

                <strong>Vui lòng kiểm tra lại thông tin:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- =====================================
             HÀNH LÝ XÁCH TAY MIỄN PHÍ
        ===================================== --}}

        @if($carryOn)

            <section class="card">

                <div class="card-header">
                    <h2>Hành lý xách tay</h2>
                    <p>
                        Hành lý xách tay đã được bao gồm
                        miễn phí trong vé.
                    </p>
                </div>

                <div class="card-body">

                    <div class="carry-on-box">

                        <div>
                            <div class="carry-on-title">
                                Hành lý xách tay miễn phí
                            </div>

                            <div class="carry-on-text">
                                Mỗi hành khách đều có hành lý xách tay
                                miễn phí. Bạn không cần thanh toán thêm.
                            </div>
                        </div>

                        <div class="carry-on-weight">
                            {{ $carryOn->weight }} kg
                        </div>

                    </div>

                </div>

            </section>

        @endif

        {{-- =====================================
             FORM CHỌN HÀNH LÝ
             GIỮ NGUYÊN ROUTE BAGGAGE.STORE
        ===================================== --}}

        <form
            action="{{ route('baggage.store') }}"
            method="POST"
            id="baggageForm"
        >
            @csrf

            @if($passengerCount === 1)

                {{-- =====================================
                     MỘT HÀNH KHÁCH
                     HỖ TRỢ MỘT CHIỀU / KHỨ HỒI
                ===================================== --}}

                @php
                    if ($tripType === 'round_trip') {
                        $singleLegs = [
                            [
                                'title' => 'Hành lý chiều đi',
                                'field' => 'outbound_baggage_package_id',
                                'saved' => $outboundBaggage['package_id'] ?? '',
                            ],
                            [
                                'title' => 'Hành lý chiều về',
                                'field' => 'return_baggage_package_id',
                                'saved' => $returnBaggage['package_id'] ?? '',
                            ],
                        ];
                    } else {
                        $singleLegs = [
                            [
                                'title' => 'Hành lý ký gửi',
                                'field' => 'baggage_package_id',
                                'saved' => $singleBaggage['package_id'] ?? '',
                            ],
                        ];
                    }
                @endphp

                <section class="card">

                    <div class="card-header">

                        <h2>Hành lý ký gửi</h2>

                        <p>
                            Không bắt buộc.
                            Bạn có thể chọn "Không mua thêm".
                        </p>

                    </div>

                    <div class="card-body">

                        @foreach($singleLegs as $leg)

                            <div class="trip-section">

                                <div class="trip-title">
                                    {{ $leg['title'] }}
                                </div>

                                <div class="packages">

                                    {{-- KHÔNG MUA THÊM --}}

                                    <label class="package-option">

                                        <input
                                            type="radio"
                                            name="{{ $leg['field'] }}"
                                            value=""
                                            data-price="0"
                                            data-summary="Không mua thêm"
                                            @checked(
                                                old(
                                                    $leg['field'],
                                                    $leg['saved']
                                                ) == ''
                                            )
                                        >

                                        <div class="package-card package-free">

                                            <div>
                                                <div class="package-name">
                                                    Không mua thêm
                                                </div>

                                                <div class="package-weight">
                                                    Không có hành lý ký gửi
                                                </div>
                                            </div>

                                            <div class="package-price">
                                                0đ
                                            </div>

                                        </div>

                                    </label>

                                    {{-- CÁC GÓI HÀNH LÝ TỪ CSDL --}}

                                    @foreach($checkedPackages as $package)

                                        <label class="package-option">

                                            <input
                                                type="radio"
                                                name="{{ $leg['field'] }}"
                                                value="{{ $package->id }}"
                                                data-price="{{ $package->price }}"
                                                data-summary="{{ $package->name }} - {{ $package->weight }}kg"
                                                @checked(
                                                    old(
                                                        $leg['field'],
                                                        $leg['saved']
                                                    ) == $package->id
                                                )
                                            >

                                            <div class="package-card">

                                                <div>
                                                    <div class="package-name">
                                                        {{ $package->name }}
                                                    </div>

                                                    <div class="package-weight">
                                                        {{ $package->weight }} kg ký gửi
                                                    </div>
                                                </div>

                                                <div class="package-price">
                                                    {{ number_format($package->price, 0, ',', '.') }}đ
                                                </div>

                                            </div>

                                        </label>

                                    @endforeach

                                </div>

                            </div>

                        @endforeach

                        {{-- KHÔNG CÓ GÓI HÀNH LÝ --}}

                        @if($checkedPackages->isEmpty())

                            <div class="empty">
                                Hiện chưa có gói hành lý ký gửi nào
                                đang được mở bán. Bạn vẫn có thể
                                tiếp tục mà không mua hành lý ký gửi.
                            </div>

                        @endif

                        {{-- =====================================
                             TÓM TẮT MỘT HÀNH KHÁCH
                        ===================================== --}}

                        <div class="summary">

                            @if($tripType === 'round_trip')

                                <div class="summary-row">

                                    <span class="summary-label">
                                        Hành lý chiều đi
                                    </span>

                                    <span
                                        class="summary-value"
                                        id="outboundSummary"
                                    >
                                        Không mua thêm
                                    </span>

                                </div>

                                <div class="summary-row">

                                    <span class="summary-label">
                                        Hành lý chiều về
                                    </span>

                                    <span
                                        class="summary-value"
                                        id="returnSummary"
                                    >
                                        Không mua thêm
                                    </span>

                                </div>

                            @else

                                <div class="summary-row">

                                    <span class="summary-label">
                                        Hành lý ký gửi
                                    </span>

                                    <span
                                        class="summary-value"
                                        id="singleSummary"
                                    >
                                        Không mua thêm
                                    </span>

                                </div>

                            @endif

                            <div class="summary-row">

                                <span class="summary-label">
                                    Phí hành lý
                                </span>

                                <span
                                    class="summary-value"
                                    id="totalBaggagePrice"
                                >
                                    0đ
                                </span>

                            </div>

                        </div>

                    </div>

                </section>

            @else

                {{-- =====================================
                     NHIỀU HÀNH KHÁCH: 2 - 5 NGƯỜI
                ===================================== --}}

                <div class="passenger-note">

                    Bạn đang đặt vé cho

                    <strong>
                        {{ $passengerCount }} hành khách
                    </strong>.

                    Mỗi người được chọn gói hành lý ký gửi riêng.

                    @if($tripType === 'round_trip')
                        Với vé khứ hồi, hãy chọn riêng
                        hành lý chiều đi và chiều về
                        cho từng người.
                    @endif

                </div>

                @for($i = 0; $i < $passengerCount; $i++)

                    @php
                        $person = $passengers[$i] ?? [];

                        $savedBaggage = $passengerBaggage[$i] ?? [];

                        $selectedOutbound = old(
                            "baggage.$i.outbound_package_id",
                            $savedBaggage['outbound']['package_id'] ?? ''
                        );

                        $selectedReturn = old(
                            "baggage.$i.return_package_id",
                            $savedBaggage['return']['package_id'] ?? ''
                        );

                        $selectedOneWay = old(
                            "baggage.$i.package_id",
                            $savedBaggage['one_way']['package_id'] ?? ''
                        );

                        if ($tripType === 'round_trip') {
                            $passengerLegs = [
                                [
                                    'title' => 'Hành lý chiều đi',
                                    'field' => "baggage[$i][outbound_package_id]",
                                    'selected' => $selectedOutbound,
                                ],
                                [
                                    'title' => 'Hành lý chiều về',
                                    'field' => "baggage[$i][return_package_id]",
                                    'selected' => $selectedReturn,
                                ],
                            ];
                        } else {
                            $passengerLegs = [
                                [
                                    'title' => 'Hành lý ký gửi',
                                    'field' => "baggage[$i][package_id]",
                                    'selected' => $selectedOneWay,
                                ],
                            ];
                        }
                    @endphp

                    <section class="card">

                        <div class="card-header">

                            <div class="passenger-card-title">

                                <h2 class="passenger-name">

                                    Hành khách {{ $i + 1 }}:

                                    {{ $person['full_name'] ?? 'Chưa có tên' }}

                                </h2>

                                <span class="passenger-number">
                                    Người {{ $i + 1 }}
                                    / {{ $passengerCount }}
                                </span>

                            </div>

                            <p style="margin-top: 8px;">
                                Chọn hành lý ký gửi cho hành khách này.
                            </p>

                        </div>

                        <div class="card-body">

                            @foreach($passengerLegs as $leg)

                                <div class="trip-section">

                                    <div class="trip-title">
                                        {{ $leg['title'] }}
                                    </div>

                                    <div class="packages">

                                        {{-- KHÔNG MUA THÊM --}}

                                        <label class="package-option">

                                            <input
                                                type="radio"
                                                name="{{ $leg['field'] }}"
                                                value=""
                                                data-price="0"
                                                data-summary="Không mua thêm"
                                                data-passenger="{{ $i }}"
                                                @checked($leg['selected'] == '')
                                            >

                                            <div class="package-card package-free">

                                                <div>
                                                    <div class="package-name">
                                                        Không mua thêm
                                                    </div>

                                                    <div class="package-weight">
                                                        Không có hành lý ký gửi
                                                    </div>
                                                </div>

                                                <div class="package-price">
                                                    0đ
                                                </div>

                                            </div>

                                        </label>

                                        {{-- GÓI HÀNH LÝ TRONG CSDL --}}

                                        @foreach($checkedPackages as $package)

                                            <label class="package-option">

                                                <input
                                                    type="radio"
                                                    name="{{ $leg['field'] }}"
                                                    value="{{ $package->id }}"
                                                    data-price="{{ $package->price }}"
                                                    data-summary="{{ $package->name }} - {{ $package->weight }}kg"
                                                    data-passenger="{{ $i }}"
                                                    @checked(
                                                        $leg['selected'] == $package->id
                                                    )
                                                >

                                                <div class="package-card">

                                                    <div>
                                                        <div class="package-name">
                                                            {{ $package->name }}
                                                        </div>

                                                        <div class="package-weight">
                                                            {{ $package->weight }} kg ký gửi
                                                        </div>
                                                    </div>

                                                    <div class="package-price">
                                                        {{ number_format($package->price, 0, ',', '.') }}đ
                                                    </div>

                                                </div>

                                            </label>

                                        @endforeach

                                    </div>

                                </div>

                            @endforeach

                            @if($checkedPackages->isEmpty())

                                <div class="empty">
                                    Hiện chưa có gói hành lý ký gửi nào
                                    đang mở bán. Bạn có thể tiếp tục
                                    mà không mua thêm.
                                </div>

                            @endif

                            {{-- TỔNG PHÍ TỪNG HÀNH KHÁCH --}}

                            <div class="passenger-baggage-total">

                                <span>
                                    Tổng phí hành lý hành khách
                                    {{ $i + 1 }}
                                </span>

                                <strong id="passengerTotal{{ $i }}">
                                    0đ
                                </strong>

                            </div>

                        </div>

                    </section>

                @endfor

                {{-- TỔNG PHÍ CẢ NHÓM --}}

                <div class="total-group-box">

                    <span>
                        Tổng phí hành lý của
                        {{ $passengerCount }} hành khách
                    </span>

                    <strong id="totalBaggagePrice">
                        0đ
                    </strong>

                </div>

            @endif

            {{-- =====================================
                 NÚT THAO TÁC
            ===================================== --}}

            <div class="actions">

                <a
                    href="{{ route('passenger.create') }}"
                    class="btn btn-secondary"
                >
                    Quay lại
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Tiếp tục quét khuôn mặt →
                </button>

            </div>

        </form>

    </main>

</div>

{{-- =====================================
     FOOTER
===================================== --}}

<footer class="site-footer">

    <div class="footer-logo">
        Viet<span>Jet</span>
    </div>

    <p>
        Website đặt vé máy bay tích hợp nhận diện khuôn mặt.
    </p>

</footer>

{{-- =====================================
     JAVASCRIPT TÍNH PHÍ HÀNH LÝ
     GIỮ NGUYÊN XỬ LÝ CŨ
===================================== --}}

<script>

    /*
    |--------------------------------------------------------------------------
    | ĐỊNH DẠNG TIỀN
    |--------------------------------------------------------------------------
    */

    function formatMoney(value) {
        return new Intl.NumberFormat('vi-VN')
            .format(value) + 'đ';
    }

    /*
    |--------------------------------------------------------------------------
    | CẬP NHẬT TỔNG TIỀN HÀNH LÝ
    |--------------------------------------------------------------------------
    */

    function updateSummary() {

        let total = 0;

        /*
         * LUỒNG MỘT HÀNH KHÁCH
         */

        const single = document.querySelector(
            'input[name="baggage_package_id"]:checked'
        );

        if (single) {

            total += Number(
                single.dataset.price || 0
            );

            const summary = document.getElementById(
                'singleSummary'
            );

            if (summary) {
                summary.textContent =
                    single.dataset.summary;
            }

        }

        const outbound = document.querySelector(
            'input[name="outbound_baggage_package_id"]:checked'
        );

        if (outbound) {

            total += Number(
                outbound.dataset.price || 0
            );

            const summary = document.getElementById(
                'outboundSummary'
            );

            if (summary) {
                summary.textContent =
                    outbound.dataset.summary;
            }

        }

        const returnBaggage = document.querySelector(
            'input[name="return_baggage_package_id"]:checked'
        );

        if (returnBaggage) {

            total += Number(
                returnBaggage.dataset.price || 0
            );

            const summary = document.getElementById(
                'returnSummary'
            );

            if (summary) {
                summary.textContent =
                    returnBaggage.dataset.summary;
            }

        }

        /*
         * LUỒNG NHIỀU HÀNH KHÁCH
         */

        const passengerCount = @json($passengerCount);

        if (passengerCount > 1) {

            total = 0;

            for (
                let i = 0;
                i < passengerCount;
                i++
            ) {

                let passengerTotal = 0;

                const selectedPackages =
                    document.querySelectorAll(
                        'input[data-passenger="' +
                        i +
                        '"]:checked'
                    );

                selectedPackages.forEach(
                    function (input) {

                        passengerTotal += Number(
                            input.dataset.price || 0
                        );

                    }
                );

                const passengerTotalElement =
                    document.getElementById(
                        'passengerTotal' + i
                    );

                if (passengerTotalElement) {

                    passengerTotalElement.textContent =
                        formatMoney(passengerTotal);

                }

                total += passengerTotal;

            }

        }

        /*
         * TỔNG PHÍ HÀNH LÝ
         */

        const totalElement = document.getElementById(
            'totalBaggagePrice'
        );

        if (totalElement) {

            totalElement.textContent =
                formatMoney(total);

        }

    }

    /*
    |--------------------------------------------------------------------------
    | CẬP NHẬT KHI CHỌN GÓI HÀNH LÝ
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        'input[type="radio"]'
    ).forEach(function (input) {

        input.addEventListener(
            'change',
            updateSummary
        );

    });

    /*
    |--------------------------------------------------------------------------
    | KHỞI TẠO TỔNG TIỀN
    |--------------------------------------------------------------------------
    */

    updateSummary();

</script>

</body>
</html>
