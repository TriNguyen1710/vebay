<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý chuyến bay - Vietjet Admin</title>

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
            --background: #f3f6f9;
            --white: #ffffff;
            --text: #243746;
            --muted: #74818c;
            --border: #dfe6eb;
            --success: #198754;
            --warning: #b88700;
            --danger: #dc3545;
            --info: #1677a3;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        .admin-layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 245px 1fr;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 245px;
            padding: 26px 16px;
            display: flex;
            flex-direction: column;
            background: var(--primary-dark);
            color: white;
        }

        .logo {
            display: block;
            padding: 0 10px;
            margin-bottom: 34px;
            color: white;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--secondary);
        }

        .menu-title {
            padding: 0 11px;
            margin-bottom: 10px;
            color: #7895aa;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.3px;
        }

        .menu {
            display: grid;
            gap: 4px;
        }

        .menu-link {
            min-height: 44px;
            padding: 0 13px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cad9e4;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .menu-icon {
            width: 17px;
            height: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-icon svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }

        .menu-link.active .menu-icon {
            color: var(--secondary);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-info {
            padding: 0 11px 16px;
        }

        .admin-info strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .admin-info span {
            color: #8fa5b5;
            font-size: 10px;
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.06);
            color: white;
            cursor: pointer;
            font-size: 11px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: var(--danger);
            border-color: var(--danger);
        }

        /* MAIN */

        .main {
            grid-column: 2;
            min-width: 0;
        }

        .topbar {
            height: 70px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar-left h2 {
            margin-bottom: 3px;
            color: var(--primary);
            font-size: 19px;
        }

        .topbar-left p {
            color: var(--muted);
            font-size: 10px;
        }

        .admin-badge {
            padding: 7px 11px;
            border: 1px solid #cbdce7;
            border-radius: 5px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 10px;
            font-weight: bold;
        }

        .content {
            max-width: 1550px;
            margin: auto;
            padding: 28px 30px 45px;
        }

        .page-heading {
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
        }

        .page-heading h1 {
            margin-bottom: 6px;
            color: var(--text);
            font-size: 24px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 11px;
        }

        .page-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .btn {
            min-height: 38px;
            padding: 0 15px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-back {
            border: 1px solid var(--border);
            background: white;
            color: var(--primary);
        }

        .btn-back:hover {
            background: #f6f8fa;
        }

        .btn-add {
            border: none;
            background: var(--secondary);
            color: var(--primary-dark);
        }

        .btn-add:hover {
            background: #ffc31a;
        }

        /* ALERT */

        .alert {
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            background: #edf8f2;
            border: 1px solid #badfc9;
            border-left: 4px solid var(--success);
            color: #17643d;
        }

        .alert-error {
            background: #fff0f1;
            border: 1px solid #efc0c5;
            border-left: 4px solid var(--danger);
            color: #a52a36;
        }

        /* PANEL */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
            overflow: hidden;
        }

        .panel-header {
            min-height: 68px;
            padding: 17px 20px;
            border-bottom: 1px solid #e8edf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .panel-header h3 {
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 14px;
        }

        .panel-header p {
            color: var(--muted);
            font-size: 9px;
        }

        .count-box {
            padding: 6px 10px;
            border-radius: 5px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 10px;
            font-weight: bold;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1700px;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            color: #52616d;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #edf0f2;
            color: #435461;
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fbfcfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .flight-code {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }

        .aircraft-name {
            color: #3f5260;
            line-height: 1.5;
        }

        .route-main {
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .route-city {
            color: var(--muted);
            font-size: 9px;
            white-space: nowrap;
        }

        .date-value {
            white-space: nowrap;
            font-weight: 600;
        }

        .time-value {
            white-space: nowrap;
            color: var(--primary);
            font-weight: 700;
        }

        /* GIÁ VÉ */

        .price-group {
            min-width: 130px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            line-height: 1.8;
        }

        .price-row span {
            color: var(--muted);
            font-size: 9px;
        }

        .price-row strong {
            color: var(--primary-dark);
            font-size: 10px;
            white-space: nowrap;
        }

        .price-row.vip-price span,
        .price-row.vip-price strong {
            color: #9a7200;
        }

        /* THỐNG KÊ GHẾ */

        .seat-stats {
            min-width: 95px;
        }

        .seat-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            line-height: 1.8;
        }

        .seat-line span {
            color: var(--muted);
            font-size: 9px;
        }

        .seat-line strong {
            font-size: 10px;
        }

        .seat-total {
            color: var(--primary-dark);
        }

        .seat-booked {
            color: var(--danger);
        }

        .seat-available {
            color: var(--success);
        }

        .seat-empty {
            color: var(--muted);
            font-size: 9px;
        }

        /* BADGES */

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
        }

        .seat-none {
            background: #f1f3f5;
            color: #69747d;
        }

        .seat-full {
            background: #fff0f1;
            color: #b02a37;
        }

        .seat-low {
            background: #fff7dc;
            color: #836400;
        }

        .seat-good {
            background: #edf8f2;
            color: #17643d;
        }

        .status-open {
            background: #edf8f2;
            color: #17643d;
        }

        .status-closed {
            background: #fff7dc;
            color: #806300;
        }

        .status-completed {
            background: var(--primary-light);
            color: var(--primary);
        }

        .status-cancelled {
            background: #fff0f1;
            color: #b02a37;
        }

        /* THAO TÁC */

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .actions form {
            margin: 0;
        }

        .action-btn {
            height: 32px;
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
            line-height: 1;
        }

        .btn-seat {
            min-width: 78px;
            border: 1px solid #bfd9e4;
            background: #eef8fc;
            color: var(--info);
        }

        .btn-seat:hover {
            background: #dff1f8;
        }

        .btn-edit,
        .btn-delete {
            width: 55px;
            padding: 0;
        }

        .btn-edit {
            border: 1px solid #d3b64d;
            background: #fff7d6;
            color: #765800;
        }

        .btn-edit:hover {
            background: #ffed9e;
            border-color: #c6a62f;
        }

        .btn-delete {
            border: 1px solid #e7b8bd;
            background: #fff0f1;
            color: #b02a37;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #fddfe2;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
        }

        .bottom-actions {
            margin-top: 20px;
        }

        .bottom-back {
            color: var(--primary);
            font-size: 11px;
            font-weight: bold;
        }

        .bottom-back:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            color: #919ca4;
            font-size: 9px;
        }

        /*
        |--------------------------------------------------------------------------
        | ĐỒNG HỒ THỜI GIAN THỰC
        |--------------------------------------------------------------------------
        */

        .current-time-box {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
            padding: 14px 16px;
            background: white;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 7px;
        }

        .clock-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-light);
            border-radius: 6px;
            color: var(--primary);
        }

        .clock-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .clock-label {
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .clock-value {
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .clock-rule {
            margin-left: auto;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        .time-note {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
            white-space: nowrap;
        }

        .arrival-next-day {
            display: block;
            margin-top: 4px;
            color: #9a7200;
            font-size: 9px;
            font-weight: 600;
        }

        .status-departed {
            background: #eef4fa;
            color: #003b70;
        }

        .status-unknown {
            background: #f1f3f5;
            color: #69747d;
        }

        /*
        |--------------------------------------------------------------------------
        | TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        */

        .checkin-open {
            background: #edf8f2;
            color: #17643d;
            border: 1px solid #bddfc9;
        }

        .checkin-upcoming {
            background: #fff7dc;
            color: #806300;
            border: 1px solid #ead58e;
        }

        .checkin-closed,
        .checkin-cancelled,
        .checkin-departed {
            background: #fff0f1;
            color: #b02a37;
            border: 1px solid #efc0c5;
        }

        .checkin-completed,
        .checkin-unavailable {
            background: #f1f3f5;
            color: #69747d;
        }

        .checkin-time {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 8px;
            line-height: 1.8;
            white-space: nowrap;
        }

        .checkin-time strong {
            color: var(--primary);
        }

        .checkin-countdown {
            display: block;
            margin-top: 5px;
            color: #52616d;
            font-size: 8px;
            font-weight: 600;
            line-height: 1.6;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .admin-layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .menu {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                margin-left: 0;
            }
        }

        @media (max-width: 650px) {
            .content {
                padding: 20px 15px 35px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-actions {
                width: 100%;
            }

            .page-actions .btn {
                flex: 1;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .clock-rule {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>

</head>

<body>

@php

    $currentTime = now(\App\Models\Flight::TIMEZONE);

@endphp

<div class="admin-layout">

    {{-- SIDEBAR --}}

    <aside class="sidebar">

        <a
            href="{{ route('admin.trang-chu') }}"
            class="logo"
        >
            Viet<span>jet</span>
        </a>

        <div class="menu-title">
            QUẢN LÝ HỆ THỐNG
        </div>

        <nav class="menu">

            <a
                href="{{ route('admin.trang-chu') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                    </svg>
                </span>

                Tổng quan
            </a>

            <a
                href="{{ route('admin.airports.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 21h18"/>
                        <path d="M6 21V9l6-4 6 4v12"/>
                        <path d="M9 13h6"/>
                    </svg>
                </span>

                Quản lý sân bay
            </a>

            <a
                href="{{ route('admin.aircraft.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 16l20-5-20-5 3 5-3 5z"/>
                    </svg>
                </span>

                Quản lý máy bay
            </a>

            <a
                href="{{ route('admin.flights.index') }}"
                class="menu-link active"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="16"
                            rx="2"
                        />
                        <path d="M8 3v4M16 3v4M3 10h18"/>
                    </svg>
                </span>

                Quản lý chuyến bay
            </a>

            <a
                href="{{ route('admin.bookings.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </span>

                Quản lý vé
            </a>

            <a
                href="{{ route('admin.users.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M16 11a4 4 0 0 1 5 4"/>
                    </svg>
                </span>

                Quản lý người dùng
            </a>

            <a
                href="{{ route('admin.employees.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M16 11a4 4 0 0 1 5 4"/>
                    </svg>
                </span>

                Quản lý nhân viên
            </a>

            <a
                href="{{ route('admin.payment-reviews.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18M7 15h5"/>
                    </svg>
                </span>

                Đối soát thanh toán
            </a>

            <a
                href="{{ route('admin.check-ins.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>

                Lịch sử check-in
            </a>

            <a
                href="{{ route('admin.baggage.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="5" y="7" width="14" height="13" rx="2"/>
                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>
                        <path d="M8 11h8"/>
                    </svg>
                </span>

                Quản lý hành lý
            </a>

            <a
                href="{{ route('admin.statistics.index') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 20V10"/>
                        <path d="M10 20V4"/>
                        <path d="M16 20v-7"/>
                        <path d="M22 20V7"/>
                    </svg>
                </span>

                Thống kê chi tiết
            </a>

            <a
                href="{{ route('admin.settings.edit') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 7h10"/>
                        <path d="M18 7h2"/>
                        <circle cx="16" cy="7" r="2"/>
                        <path d="M4 12h2"/>
                        <path d="M10 12h10"/>
                        <circle cx="8" cy="12" r="2"/>
                        <path d="M4 17h7"/>
                        <path d="M15 17h5"/>
                        <circle cx="13" cy="17" r="2"/>
                    </svg>
                </span>

                Quản lý đổi giá vé
            </a>

            <a
                href="{{ route('admin.refund-settings.edit') }}"
                class="menu-link"
            >
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 7h16v10H4z"/>
                        <path d="M8 11h8"/>
                        <path d="M12 8v6"/>
                    </svg>
                </span>

                Quản lý hoàn vé
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="admin-info">

                <strong>
                    {{ auth()->user()->name }}
                </strong>

                <span>
                    Quản trị viên hệ thống
                </span>

            </div>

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

        </div>

    </aside>

    {{-- MAIN --}}

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">

                <h2>
                    Vietjet Administration
                </h2>

                <p>
                    Quản lý lịch bay và tình trạng ghế
                </p>

            </div>

            <span class="admin-badge">
                ADMIN
            </span>

            {{-- GIỮ NGUYÊN THÔNG BÁO ADMIN --}}

            @include('admin.partials.notifications')

        </header>

        <div class="content">

            <div class="page-heading">

                <div>

                    <h1>
                        Quản lý chuyến bay
                    </h1>

                    <p>
                        Theo dõi chuyến bay, giá vé,
                        ghế trống và trạng thái mở bán.
                    </p>

                </div>

                <div class="page-actions">

                    <a
                        href="{{ route('admin.trang-chu') }}"
                        class="btn btn-back"
                    >
                        ← Quay lại
                    </a>

                    <a
                        href="{{ route('admin.flights.create') }}"
                        class="btn btn-add"
                    >
                        + Thêm chuyến bay
                    </a>

                </div>

            </div>

            {{-- ĐỒNG HỒ THỜI GIAN THỰC --}}

            <div class="current-time-box">

                <div class="clock-icon">

                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>

                </div>

                <div>

                    <div class="clock-label">
                        Thời gian hiện tại (giờ Việt Nam)
                    </div>

                    <div
                        class="clock-value"
                        id="admin-current-time"
                    >
                        {{ $currentTime->format('H:i:s - d/m/Y') }}
                    </div>

                </div>

                <div class="clock-rule">

                    Đóng bán vé trước giờ khởi hành
                    <strong>60 phút</strong>.

                    <br>

                    Mở check-in trước
                    <strong>120 phút</strong>,
                    đóng check-in trước
                    <strong>40 phút</strong>.

                    <br>

                    Trạng thái CSDL được cập nhật
                    khi Scheduler chạy mỗi phút.

                </div>

            </div>

            {{-- THÔNG BÁO --}}

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            @if(session('error'))

                <div class="alert alert-error">

                    {{ session('error') }}

                </div>

            @endif

            {{-- DANH SÁCH CHUYẾN BAY --}}

            <section class="panel">

                <div class="panel-header">

                    <div>

                        <h3>
                            Danh sách chuyến bay
                        </h3>

                        <p>
                            Quản lý lịch bay, máy bay,
                            giá vé và sơ đồ ghế.
                        </p>

                    </div>

                    <span class="count-box">

                        {{ $flights->count() }} chuyến bay

                    </span>

                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>STT</th>
                                <th>Mã chuyến</th>
                                <th>Máy bay</th>
                                <th>Hành trình</th>
                                <th>Ngày bay</th>
                                <th>Giờ</th>
                                <th>Giá vé</th>
                                <th>Ghế</th>
                                <th>Tình trạng ghế</th>
                                <th>Trạng thái chuyến</th>
                                <th>Check-in</th>
                                <th>Thao tác</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($flights as $flight)

                            @php

                                /*
                                |--------------------------------------------------------------------------
                                | GIỮ NGUYÊN THỐNG KÊ GHẾ
                                |--------------------------------------------------------------------------
                                */

                                $totalSeats =
                                    $flight->flightSeats->count();

                                $bookedSeats = $flight->flightSeats
                                    ->where('status', 'booked')
                                    ->count();

                                $availableSeats = $flight->flightSeats
                                    ->where('status', 'available')
                                    ->count();

                                if ($totalSeats === 0) {

                                    $seatStatus =
                                        'Chưa tạo ghế';

                                    $seatStatusClass =
                                        'seat-none';

                                } elseif ($availableSeats === 0) {

                                    $seatStatus =
                                        'Hết ghế';

                                    $seatStatusClass =
                                        'seat-full';

                                } elseif ($availableSeats <= 20) {

                                    $seatStatus =
                                        'Sắp hết ghế';

                                    $seatStatusClass =
                                        'seat-low';

                                } else {

                                    $seatStatus =
                                        'Còn ghế';

                                    $seatStatusClass =
                                        'seat-good';

                                }

                                /*
                                |--------------------------------------------------------------------------
                                | THỜI GIAN CỦA TỪNG CHUYẾN BAY
                                |--------------------------------------------------------------------------
                                */

                                $departureAt =
                                    $flight->departureDateTime();

                                $arrivalAt =
                                    $flight->arrivalDateTime();

                                $bookingClosesAt =
                                    $flight->bookingClosesAt();

                                $checkInOpensAt =
                                    $flight->checkInOpensAt();

                                $checkInClosesAt =
                                    $flight->checkInClosesAt();

                                /*
                                |--------------------------------------------------------------------------
                                | TRẠNG THÁI CHUYẾN BAY
                                |--------------------------------------------------------------------------
                                */

                                $flightState = 'unknown';

                                $flightStateText =
                                    'Không xác định';

                                $flightStateNote = '';

                                if ($flight->status === 'cancelled') {

                                    $flightState = 'cancelled';

                                    $flightStateText =
                                        'Đã hủy';

                                } elseif (
                                    $flight->status === 'completed'
                                ) {

                                    $flightState = 'completed';

                                    $flightStateText =
                                        'Hoàn thành';

                                } elseif (
                                    in_array(
                                        $flight->status,
                                        ['open', 'closed'],
                                        true
                                    )
                                ) {

                                    if (
                                        $currentTime->gte($arrivalAt)
                                    ) {

                                        $flightState =
                                            'completed';

                                        $flightStateText =
                                            'Hoàn thành theo lịch';

                                        $flightStateNote =
                                            'Đã qua giờ đến dự kiến';

                                    } elseif (
                                        $currentTime->gte($departureAt)
                                    ) {

                                        $flightState =
                                            'departed';

                                        $flightStateText =
                                            'Đã đến giờ bay';

                                        $flightStateNote =
                                            'Đang trong thời gian bay dự kiến';

                                    } elseif (
                                        $currentTime->gte($bookingClosesAt)
                                    ) {

                                        $flightState =
                                            'closed';

                                        $flightStateText =
                                            'Đã đóng bán';

                                        $flightStateNote =
                                            'Hết thời gian đặt vé';

                                    } elseif (
                                        $flight->status === 'closed'
                                    ) {

                                        $flightState =
                                            'closed';

                                        $flightStateText =
                                            'Đã đóng bán';

                                        $flightStateNote =
                                            'Đang ở trạng thái đóng';

                                    } else {

                                        $flightState =
                                            'open';

                                        $flightStateText =
                                            'Đang mở bán';

                                        $flightStateNote =
                                            'Hạn đặt: '
                                            . $bookingClosesAt->format(
                                                'H:i - d/m/Y'
                                            );

                                    }

                                }

                                /*
                                |--------------------------------------------------------------------------
                                | TRẠNG THÁI CHECK-IN
                                |--------------------------------------------------------------------------
                                */

                                $checkInState =
                                    'unavailable';

                                $checkInText =
                                    'Không khả dụng';

                                if (
                                    $flight->status === 'cancelled'
                                ) {

                                    $checkInState =
                                        'cancelled';

                                    $checkInText =
                                        'Chuyến đã hủy';

                                } elseif (
                                    $flight->status === 'completed'
                                    || $currentTime->gte($arrivalAt)
                                ) {

                                    $checkInState =
                                        'completed';

                                    $checkInText =
                                        'Đã kết thúc';

                                } elseif (
                                    $currentTime->gte($departureAt)
                                ) {

                                    $checkInState =
                                        'departed';

                                    $checkInText =
                                        'Quá giờ bay';

                                } elseif (
                                    $currentTime->gte($checkInClosesAt)
                                ) {

                                    $checkInState =
                                        'closed';

                                    $checkInText =
                                        'Đã đóng check-in';

                                } elseif (
                                    $currentTime->gte($checkInOpensAt)
                                    && in_array(
                                        $flight->status,
                                        ['open', 'closed'],
                                        true
                                    )
                                ) {

                                    $checkInState =
                                        'open';

                                    $checkInText =
                                        'Đang mở check-in';

                                } elseif (
                                    in_array(
                                        $flight->status,
                                        ['open', 'closed'],
                                        true
                                    )
                                ) {

                                    $checkInState =
                                        'upcoming';

                                    $checkInText =
                                        'Chưa mở check-in';

                                }

                            @endphp

                            <tr
                                data-flight-row
                                data-flight-status="{{ $flight->status }}"
                                data-departure="{{ $departureAt->getTimestamp() }}"
                                data-arrival="{{ $arrivalAt->getTimestamp() }}"
                                data-booking-close="{{ $bookingClosesAt->getTimestamp() }}"
                                data-checkin-open="{{ $checkInOpensAt->getTimestamp() }}"
                                data-checkin-close="{{ $checkInClosesAt->getTimestamp() }}"
                                data-booking-close-label="{{ $bookingClosesAt->format('H:i - d/m/Y') }}"
                            >

                                {{-- STT --}}

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                {{-- MÃ CHUYẾN --}}

                                <td>

                                    <span class="flight-code">

                                        {{ $flight->flight_code }}

                                    </span>

                                </td>

                                {{-- MÁY BAY --}}

                                <td>

                                    <div class="aircraft-name">

                                        <strong>

                                            {{ $flight->aircraft->code }}

                                        </strong>

                                        <br>

                                        {{ $flight->aircraft->name }}

                                    </div>

                                </td>

                                {{-- HÀNH TRÌNH --}}

                                <td>

                                    <div class="route-main">

                                        {{ $flight->departureAirport->code }}

                                        →

                                        {{ $flight->arrivalAirport->code }}

                                    </div>

                                    <div class="route-city">

                                        {{ $flight->departureAirport->city }}

                                        →

                                        {{ $flight->arrivalAirport->city }}

                                    </div>

                                </td>

                                {{-- NGÀY BAY --}}

                                <td>

                                    <span class="date-value">

                                        {{ $departureAt->format('d/m/Y') }}

                                    </span>

                                </td>

                                {{-- GIỜ BAY --}}

                                <td>

                                    <span class="time-value">

                                        {{ $departureAt->format('H:i') }}

                                        →

                                        {{ $arrivalAt->format('H:i') }}

                                    </span>

                                    @if(
                                        $arrivalAt->toDateString()
                                        !== $departureAt->toDateString()
                                    )

                                        <span class="arrival-next-day">

                                            Đến ngày

                                            {{ $arrivalAt->format('d/m/Y') }}

                                        </span>

                                    @endif

                                </td>

                                {{-- GIỮ NGUYÊN GIÁ VÉ --}}

                                <td>

                                    <div class="price-group">

                                        <div class="price-row">

                                            <span>
                                                Phổ thông
                                            </span>

                                            <strong>

                                                {{ number_format(
                                                    $flight->price,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}đ

                                            </strong>

                                        </div>

                                        <div class="price-row vip-price">

                                            <span>
                                                VIP
                                            </span>

                                            <strong>

                                                {{ number_format(
                                                    $flight->vip_price,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}đ

                                            </strong>

                                        </div>

                                    </div>

                                </td>

                                {{-- THỐNG KÊ GHẾ --}}

                                <td>

                                    @if($totalSeats > 0)

                                        <div class="seat-stats">

                                            <div class="seat-line">

                                                <span>
                                                    Tổng
                                                </span>

                                                <strong class="seat-total">

                                                    {{ $totalSeats }}

                                                </strong>

                                            </div>

                                            <div class="seat-line">

                                                <span>
                                                    Đã đặt
                                                </span>

                                                <strong class="seat-booked">

                                                    {{ $bookedSeats }}

                                                </strong>

                                            </div>

                                            <div class="seat-line">

                                                <span>
                                                    Còn
                                                </span>

                                                <strong class="seat-available">

                                                    {{ $availableSeats }}

                                                </strong>

                                            </div>

                                        </div>

                                    @else

                                        <span class="seat-empty">
                                            Chưa tạo
                                        </span>

                                    @endif

                                </td>

                                {{-- TÌNH TRẠNG GHẾ --}}

                                <td>

                                    <span class="badge {{ $seatStatusClass }}">

                                        {{ $seatStatus }}

                                    </span>

                                </td>

                                {{-- ====================================== --}}
                                {{-- TRẠNG THÁI CHUYẾN BAY TỰ ĐỘNG --}}
                                {{-- ====================================== --}}

                                <td>

                                    <span
                                        class="badge status-{{ $flightState }}"
                                        data-flight-display-status
                                    >

                                        {{ $flightStateText }}

                                    </span>

                                    <span
                                        class="time-note"
                                        data-flight-display-note
                                    >

                                        {{ $flightStateNote }}

                                    </span>

                                    <span
                                        class="checkin-countdown"
                                        data-booking-countdown
                                    ></span>

                                </td>

                                {{-- ====================================== --}}
                                {{-- THỜI GIAN CHECK-IN --}}
                                {{-- ====================================== --}}

                                <td>

                                    <span
                                        class="badge checkin-{{ $checkInState }}"
                                        data-checkin-status
                                    >

                                        {{ $checkInText }}

                                    </span>

                                    <span class="checkin-time">

                                        Mở:

                                        <strong>

                                            {{ $checkInOpensAt->format(
                                                'H:i - d/m/Y'
                                            ) }}

                                        </strong>

                                        <br>

                                        Đóng:

                                        <strong>

                                            {{ $checkInClosesAt->format(
                                                'H:i - d/m/Y'
                                            ) }}

                                        </strong>

                                    </span>

                                    <span
                                        class="checkin-countdown"
                                        data-checkin-countdown
                                    ></span>

                                </td>

                                {{-- GIỮ NGUYÊN CÁC THAO TÁC --}}

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route(
                                                'admin.flight-seats.index',
                                                $flight->id
                                            ) }}"
                                            class="action-btn btn-seat"
                                        >
                                            Sơ đồ ghế
                                        </a>

                                        <a
                                            href="{{ route(
                                                'admin.flights.edit',
                                                $flight->id
                                            ) }}"
                                            class="action-btn btn-edit"
                                        >
                                            Sửa
                                        </a>

                                        <form
                                            action="{{ route(
                                                'admin.flights.destroy',
                                                $flight->id
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa chuyến bay này?')"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn btn-delete"
                                            >
                                                Xóa
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="12"
                                    class="empty"
                                >

                                    Chưa có chuyến bay nào.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            <div class="bottom-actions">

                <a
                    href="{{ route('admin.trang-chu') }}"
                    class="bottom-back"
                >

                    ← Quay lại trang quản trị

                </a>

            </div>

            <footer class="footer">

                <span>

                    Vietjet Administration

                </span>

                <span>

                    Quản lý chuyến bay

                </span>

            </footer>

        </div>

    </main>

</div>

{{-- =================================================== --}}
{{-- ĐỒNG HỒ VÀ TRẠNG THÁI CHUYẾN BAY THỜI GIAN THỰC --}}
{{-- =================================================== --}}

<script>

    (function () {

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN HIỆN TẠI CỦA LARAVEL
        |--------------------------------------------------------------------------
        */

        const serverNow =
            {{ $currentTime->getTimestamp() }} * 1000;

        const startedAt =
            performance.now();

        function currentServerTime() {

            return serverNow
                + performance.now()
                - startedAt;

        }

        /*
        |--------------------------------------------------------------------------
        | ĐỊNH DẠNG THỜI GIAN VIỆT NAM
        |--------------------------------------------------------------------------
        */

        const dateFormatter =
            new Intl.DateTimeFormat(
                'en-GB',
                {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                }
            );

        const timeFormatter =
            new Intl.DateTimeFormat(
                'en-GB',
                {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hourCycle: 'h23'
                }
            );

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT ĐỒNG HỒ
        |--------------------------------------------------------------------------
        */

        function updateClock() {

            const clock =
                document.getElementById(
                    'admin-current-time'
                );

            if (!clock) {

                return;

            }

            const date =
                new Date(currentServerTime());

            clock.textContent =
                timeFormatter.format(date)
                + ' - '
                + dateFormatter.format(date);

        }

        /*
        |--------------------------------------------------------------------------
        | ĐỊNH DẠNG THỜI GIAN CÒN LẠI
        |--------------------------------------------------------------------------
        */

        function formatRemainingTime(milliseconds) {

            const totalSeconds = Math.max(
                0,
                Math.ceil(milliseconds / 1000)
            );

            const days = Math.floor(
                totalSeconds / 86400
            );

            const hours = Math.floor(
                (totalSeconds % 86400) / 3600
            );

            const minutes = Math.floor(
                (totalSeconds % 3600) / 60
            );

            const seconds =
                totalSeconds % 60;

            const parts = [];

            if (days > 0) {

                parts.push(
                    days + ' ngày'
                );

            }

            if (hours > 0) {

                parts.push(
                    hours + ' giờ'
                );

            }

            if (minutes > 0) {

                parts.push(
                    minutes + ' phút'
                );

            }

            if (
                days === 0
                && hours === 0
            ) {

                parts.push(
                    seconds + ' giây'
                );

            }

            return parts.length > 0
                ? parts.join(' ')
                : '0 giây';

        }

        /*
        |--------------------------------------------------------------------------
        | LẤY DỮ LIỆU THỜI GIAN TỪNG CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        function getFlightTimes(row) {

            const departureAt =
                Number(
                    row.dataset.departure
                ) * 1000;

            const arrivalAt =
                Number(
                    row.dataset.arrival
                ) * 1000;

            const bookingClosesAt =
                Number(
                    row.dataset.bookingClose
                ) * 1000;

            const checkInOpensAt =
                Number(
                    row.dataset.checkinOpen
                ) * 1000;

            const checkInClosesAt =
                Number(
                    row.dataset.checkinClose
                ) * 1000;

            if (
                !Number.isFinite(departureAt)
                || !Number.isFinite(arrivalAt)
                || !Number.isFinite(bookingClosesAt)
                || !Number.isFinite(checkInOpensAt)
                || !Number.isFinite(checkInClosesAt)
                || departureAt <= 0
                || arrivalAt <= departureAt
                || checkInOpensAt <= 0
                || checkInClosesAt <= checkInOpensAt
                || departureAt <= checkInClosesAt
            ) {

                return null;

            }

            return {

                departureAt,

                arrivalAt,

                bookingClosesAt,

                checkInOpensAt,

                checkInClosesAt,

                status: row.dataset.flightStatus

            };

        }

        /*
        |--------------------------------------------------------------------------
        | XÁC ĐỊNH TRẠNG THÁI CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        function getFlightState(
            row,
            times,
            now
        ) {

            if (times.status === 'cancelled') {

                return {

                    state: 'cancelled',

                    text: 'Đã hủy',

                    note: '',

                    countdown: ''

                };

            }

            if (times.status === 'completed') {

                return {

                    state: 'completed',

                    text: 'Hoàn thành',

                    note: '',

                    countdown: ''

                };

            }

            if (
                times.status !== 'open'
                && times.status !== 'closed'
            ) {

                return {

                    state: 'unknown',

                    text: 'Không xác định',

                    note: '',

                    countdown: ''

                };

            }

            /*
             * Đã đến giờ hạ cánh dự kiến.
             */

            if (now >= times.arrivalAt) {

                return {

                    state: 'completed',

                    text: 'Hoàn thành theo lịch',

                    note: 'Đã qua giờ đến dự kiến',

                    countdown: ''

                };

            }

            /*
             * Đã đến giờ khởi hành.
             */

            if (now >= times.departureAt) {

                return {

                    state: 'departed',

                    text: 'Đã đến giờ bay',

                    note: 'Đang trong thời gian bay dự kiến',

                    countdown:
                        'Còn '
                        + formatRemainingTime(
                            times.arrivalAt - now
                        )
                        + ' đến giờ hạ cánh dự kiến'

                };

            }

            /*
             * Tự động đóng bán khi còn 60 phút.
             */

            if (now >= times.bookingClosesAt) {

                return {

                    state: 'closed',

                    text: 'Đã đóng bán',

                    note: 'Hết thời gian đặt vé',

                    countdown:
                        'Còn '
                        + formatRemainingTime(
                            times.departureAt - now
                        )
                        + ' khởi hành'

                };

            }

            /*
             * Giữ nguyên trạng thái đóng bán
             * do Admin thiết lập.
             */

            if (times.status === 'closed') {

                return {

                    state: 'closed',

                    text: 'Đã đóng bán',

                    note: 'Đang ở trạng thái đóng',

                    countdown: ''

                };

            }

            /*
             * Chuyến bay đang được mở bán.
             */

            return {

                state: 'open',

                text: 'Đang mở bán',

                note:
                    'Hạn đặt: '
                    + row.dataset.bookingCloseLabel,

                countdown:
                    'Còn '
                    + formatRemainingTime(
                        times.bookingClosesAt - now
                    )
                    + ' đóng bán'

            };

        }

        /*
        |--------------------------------------------------------------------------
        | XÁC ĐỊNH TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        */

        function getCheckInState(
            times,
            now
        ) {

            if (times.status === 'cancelled') {

                return {

                    state: 'cancelled',

                    text: 'Chuyến đã hủy',

                    countdown: ''

                };

            }

            if (
                times.status === 'completed'
                || now >= times.arrivalAt
            ) {

                return {

                    state: 'completed',

                    text: 'Đã kết thúc',

                    countdown: ''

                };

            }

            if (
                times.status !== 'open'
                && times.status !== 'closed'
            ) {

                return {

                    state: 'unavailable',

                    text: 'Không khả dụng',

                    countdown: ''

                };

            }

            if (now >= times.departureAt) {

                return {

                    state: 'departed',

                    text: 'Quá giờ bay',

                    countdown: ''

                };

            }

            if (now >= times.checkInClosesAt) {

                return {

                    state: 'closed',

                    text: 'Đã đóng check-in',

                    countdown: 'Hết thời gian xác nhận'

                };

            }

            if (now >= times.checkInOpensAt) {

                return {

                    state: 'open',

                    text: 'Đang mở check-in',

                    countdown:
                        'Còn '
                        + formatRemainingTime(
                            times.checkInClosesAt - now
                        )
                        + ' đóng check-in'

                };

            }

            return {

                state: 'upcoming',

                text: 'Chưa mở check-in',

                countdown:
                    'Còn '
                    + formatRemainingTime(
                        times.checkInOpensAt - now
                    )
                    + ' mở check-in'

            };

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI CHUYẾN BAY TRÊN GIAO DIỆN
        |--------------------------------------------------------------------------
        */

        function updateFlightStatus(
            row,
            result
        ) {

            const status =
                row.querySelector(
                    '[data-flight-display-status]'
                );

            const note =
                row.querySelector(
                    '[data-flight-display-note]'
                );

            const countdown =
                row.querySelector(
                    '[data-booking-countdown]'
                );

            if (status) {

                status.className =
                    'badge status-'
                    + result.state;

                status.textContent =
                    result.text;

            }

            if (note) {

                note.textContent =
                    result.note;

            }

            if (countdown) {

                countdown.textContent =
                    result.countdown;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT CHECK-IN TRÊN GIAO DIỆN
        |--------------------------------------------------------------------------
        */

        function updateCheckInStatus(
            row,
            result
        ) {

            const status =
                row.querySelector(
                    '[data-checkin-status]'
                );

            const countdown =
                row.querySelector(
                    '[data-checkin-countdown]'
                );

            if (status) {

                status.className =
                    'badge checkin-'
                    + result.state;

                status.textContent =
                    result.text;

            }

            if (countdown) {

                countdown.textContent =
                    result.countdown;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TẤT CẢ CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        function updateAllFlightStatuses() {

            const now =
                currentServerTime();

            document.querySelectorAll(
                '[data-flight-row]'
            ).forEach(function (row) {

                const times =
                    getFlightTimes(row);

                if (!times) {

                    return;

                }

                const flightResult =
                    getFlightState(
                        row,
                        times,
                        now
                    );

                const checkInResult =
                    getCheckInState(
                        times,
                        now
                    );

                updateFlightStatus(
                    row,
                    flightResult
                );

                updateCheckInStatus(
                    row,
                    checkInResult
                );

            });

        }

        /*
        |--------------------------------------------------------------------------
        | TỰ ĐỘNG CẬP NHẬT MỖI GIÂY
        |--------------------------------------------------------------------------
        */

        function updateAll() {

            updateClock();

            updateAllFlightStatuses();

        }

        updateAll();

        setInterval(
            updateAll,
            1000
        );

        document.addEventListener(
            'visibilitychange',
            function () {

                if (!document.hidden) {

                    updateAll();

                }

            }
        );

    })();

</script>

</body>

</html>