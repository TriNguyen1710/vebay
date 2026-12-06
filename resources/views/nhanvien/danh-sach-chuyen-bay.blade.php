<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Danh sách chuyến bay - Vietjet Nhân viên</title>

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
            --danger: #dc3545;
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

        button,
        input,
        select {
            font-family: inherit;
        }

        .employee-layout {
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
            margin-bottom: 7px;
            color: white;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--secondary);
        }

        .employee-label {
            padding: 0 11px;
            margin-bottom: 31px;
            color: #8ca5b6;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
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

        .employee-info {
            padding: 0 11px 16px;
        }

        .employee-info strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .employee-info span {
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

        .employee-badge {
            padding: 7px 11px;
            border: 1px solid #cbdce7;
            border-radius: 5px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 10px;
            font-weight: bold;
        }

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 28px 30px 45px;
        }

        .page-heading {
            margin-bottom: 20px;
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
            max-width: 760px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .back-btn {
            min-height: 38px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: var(--primary);
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: #f6f8fa;
        }

        /* FILTER */

        .filter-card {
            margin-bottom: 16px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
        }

        .filter-header {
            margin-bottom: 14px;
        }

        .filter-header h3 {
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 13px;
        }

        .filter-header p {
            color: var(--muted);
            font-size: 9px;
        }

        .filter-form {
            display: grid;
            grid-template-columns:
                minmax(230px, 1fr)
                170px
                170px
                190px
                auto
                auto;
            gap: 10px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            height: 43px;
            padding: 0 12px;
            border: 1px solid #d5dee5;
            border-radius: 6px;
            background: white;
            color: #394b58;
            font-size: 10px;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 59, 112, 0.06);
        }

        .search-btn,
        .reset-btn {
            min-height: 43px;
            padding: 0 17px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .search-btn {
            border: none;
            background: var(--secondary);
            color: var(--primary-dark);
            cursor: pointer;
        }

        .search-btn:hover {
            background: #ffc31a;
        }

        .reset-btn {
            border: 1px solid var(--border);
            background: white;
            color: var(--primary);
        }

        .reset-btn:hover {
            background: #f6f8fa;
        }

        /* SUMMARY */

        .summary-grid {
            margin-bottom: 16px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .summary-card {
            padding: 17px 18px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
        }

        .summary-title {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .summary-value {
            color: var(--primary);
            font-size: 24px;
            font-weight: 800;
        }

        .summary-note {
            margin-top: 5px;
            color: #9aa4aa;
            font-size: 8px;
        }

        /* PANEL */

        .panel {
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
            overflow: hidden;
        }

        .panel-header {
            min-height: 64px;
            padding: 16px 19px;
            border-bottom: 1px solid #e8edf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .panel-header h3 {
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 13px;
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
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1600px;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 12px 11px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            color: #52616d;
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 13px 11px;
            border-bottom: 1px solid #edf0f2;
            color: #435461;
            font-size: 9px;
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
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .route-city {
            display: block;
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .route-code {
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .flight-date {
            font-weight: 700;
            white-space: nowrap;
        }

        .flight-time {
            white-space: nowrap;
        }

        .departure-time {
            color: var(--primary-dark);
            font-weight: 800;
        }

        .aircraft-code {
            display: block;
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-weight: 800;
        }

        .aircraft-name {
            color: var(--muted);
            font-size: 8px;
        }

        .passenger-count {
            color: var(--primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .passenger-count small {
            color: var(--muted);
            font-size: 8px;
            font-weight: 600;
        }

        .checked-count,
        .unchecked-count {
            min-width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 9px;
            font-weight: 800;
        }

        .checked-count {
            background: #edf8f2;
            color: #17643d;
        }

        .unchecked-count {
            background: #fff8df;
            color: #765d00;
        }

        .unchecked-count.zero {
            background: #edf8f2;
            color: #17643d;
        }

        /* BADGES */

        .badge {
            padding: 5px 8px;
            display: inline-flex;
            align-items: center;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-open {
            background: #edf8f2;
            color: #17643d;
        }

        .status-closed {
            background: #f0f2f4;
            color: #68747c;
        }

        .status-cancelled {
            background: #fff0f1;
            color: #b02a37;
        }

        .status-completed {
            background: var(--primary-light);
            color: var(--primary);
        }

        /* CẢNH BÁO GIỜ KHỞI HÀNH */

        .time-urgent {
            background: #fff0f1;
            color: #a92733;
        }

        .time-soon {
            background: #fff8df;
            color: #765d00;
        }

        .time-normal {
            background: #edf8f2;
            color: #17643d;
        }

        .time-departed {
            background: #f0f2f4;
            color: #68747c;
        }

        .time-detail {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        /* BUTTON */

        .view-btn {
            min-height: 31px;
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            background: var(--primary);
            color: white;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
        }

        .view-btn:hover {
            background: var(--primary-dark);
        }

        /* EMPTY */

        .empty {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .empty h3 {
            margin-bottom: 7px;
            color: var(--primary-dark);
            font-size: 14px;
        }

        .empty p {
            margin-bottom: 13px;
            color: var(--muted);
            font-size: 9px;
        }

        .empty a {
            color: var(--primary);
            font-size: 9px;
            font-weight: bold;
        }

        /* FOOTER */

        .bottom-back {
            margin-top: 20px;
        }

        .bottom-back a {
            color: var(--primary);
            font-size: 10px;
            font-weight: bold;
        }

        .bottom-back a:hover {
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
            gap: 10px;
            margin-bottom: 16px;
            padding: 13px 16px;
            background: white;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 7px;
        }

        .current-time-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .current-time-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .current-time-label {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 4px;
        }

        .current-time-value {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .time-rule {
            margin-left: auto;
            color: #65717c;
            font-size: 10px;
            line-height: 1.7;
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
            background: #fff8df;
            color: #7a6000;
            border: 1px solid #ead58e;
        }

        .checkin-closed,
        .checkin-departed,
        .checkin-cancelled {
            background: #fff0f1;
            color: #b02a37;
            border: 1px solid #efc0c5;
        }

        .checkin-completed {
            background: #f0f2f4;
            color: #68747c;
            border: 1px solid #dfe6eb;
        }

        .checkin-schedule {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 8px;
            line-height: 1.7;
            white-space: nowrap;
        }

        .checkin-schedule strong {
            color: var(--primary);
            font-weight: 700;
        }

        .checkin-countdown {
            display: block;
            margin-top: 5px;
            color: #65717c;
            font-size: 8px;
            line-height: 1.6;
            white-space: nowrap;
        }

        .arrival-next-day {
            display: block;
            margin-top: 4px;
            color: #9b7200;
            font-size: 8px;
            font-weight: 600;
            white-space: nowrap;
        }

        /*
        |--------------------------------------------------------------------------
        | TRẠNG THÁI ĐẶT VÉ THEO THỜI GIAN
        |--------------------------------------------------------------------------
        */

        .booking-time-closed {
            display: block;
            margin-top: 5px;
            color: #b02a37;
            font-size: 8px;
            font-weight: 700;
            white-space: nowrap;
        }

        .booking-time-open {
            display: block;
            margin-top: 5px;
            color: #17643d;
            font-size: 8px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .search-btn,
            .reset-btn {
                width: 100%;
            }
        }

        @media (max-width: 900px) {

            .employee-layout {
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
        }

        @media (max-width: 700px) {

            .content {
                padding: 20px 15px 35px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .panel-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .time-rule {
                margin-left: 0;
                width: 100%;
            }
        }

    </style>

</head>

<body>

@php

    /*
    |--------------------------------------------------------------------------
    | THỜI GIAN HIỆN TẠI THEO GIỜ VIỆT NAM
    |--------------------------------------------------------------------------
    */

    $currentTime = now(
        \App\Models\Flight::TIMEZONE
    );

@endphp

<div class="employee-layout">

    {{-- SIDEBAR --}}

    <aside class="sidebar">

        <a
            href="{{ route('nhanvien.trang-chu') }}"
            class="logo"
        >
            Viet<span>jet</span>
        </a>

        <div class="employee-label">
            Khu vực nhân viên sân bay
        </div>

        <div class="menu-title">
            NGHIỆP VỤ
        </div>

        <nav class="menu">

            <a
                href="{{ route('nhanvien.trang-chu') }}"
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
                href="{{ route('nhanvien.tickets.index') }}"
                class="menu-link"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="M4 5h16v14H4z"/>
                        <path d="M8 9h8"/>
                        <path d="M8 13h5"/>
                    </svg>

                </span>

                Tra cứu vé

            </a>

            <a
                href="{{ route('nhanvien.passengers.unchecked') }}"
                class="menu-link"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M16 11a4 4 0 0 1 5 4"/>
                    </svg>

                </span>

                Hành khách chưa kiểm tra

            </a>

            <a
                href="{{ route('nhanvien.flights.index') }}"
                class="menu-link active"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="M2 16l20-5-20-5 3 5-3 5z"/>
                    </svg>

                </span>

                Danh sách chuyến bay

            </a>

        </nav>

        <a
            href="{{ route('profile.edit') }}"
            class="menu-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
            @if(request()->routeIs('profile.edit'))
                aria-current="page"
            @endif
        >

            <span class="menu-icon" aria-hidden="true">

                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                </svg>

            </span>

            <span>Thông tin cá nhân</span>

        </a>

        <a
            href="{{ route('nhanvien.tickets.statistics') }}"
            class="menu-link"
        >

            <span class="menu-icon">

                <svg viewBox="0 0 24 24">
                    <path d="M4 20V11"/>
                    <path d="M10 20V5"/>
                    <path d="M16 20V14"/>
                    <path d="M22 20V8"/>
                </svg>

            </span>

            Thống kê vé

        </a>

        <div class="sidebar-bottom">

            <div class="employee-info">

                <strong>
                    {{ auth()->user()->name }}
                </strong>

                <span>
                    Nhân viên sân bay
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
                    Vietjet Airport Operations
                </h2>

                <p>
                    Theo dõi chuyến bay và tình trạng hành khách
                </p>

            </div>

            {{-- GIỮ NGUYÊN THÔNG BÁO NHÂN VIÊN --}}

            <div
                data-vj-staff-notice-layout="1"
                style="
                    display:flex;
                    align-items:center;
                    justify-content:flex-end;
                    gap:12px;
                    flex-shrink:0;
                "
            >

                <span class="employee-badge">
                    NHÂN VIÊN
                </span>

                @include('nhanvien.partials.notifications')

            </div>

        </header>

        <div class="content">

            <div class="page-heading">

                <div>

                    <h1>
                        Danh sách chuyến bay
                    </h1>

                    <p>
                        Theo dõi số lượng hành khách thực tế,
                        tình trạng kiểm tra và thời gian còn lại
                        trước giờ khởi hành của từng chuyến.
                    </p>

                </div>

                <a
                    href="{{ route('nhanvien.trang-chu') }}"
                    class="back-btn"
                >
                    ← Quay lại trang nhân viên
                </a>

            </div>

            {{-- ĐỒNG HỒ THỜI GIAN THỰC --}}

            <div class="current-time-box">

                <div class="current-time-icon">

                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>

                </div>

                <div>

                    <div class="current-time-label">
                        Thời gian hiện tại (giờ Việt Nam)
                    </div>

                    <div
                        class="current-time-value"
                        id="employee-current-time"
                    >
                        {{ $currentTime->format('H:i:s - d/m/Y') }}
                    </div>

                </div>

                <div class="time-rule">

                    Mở check-in trước giờ khởi hành
                    <strong>120 phút</strong>.

                    <br>

                    Đóng check-in trước giờ khởi hành
                    <strong>40 phút</strong>.

                </div>

            </div>

            {{-- GIỮ NGUYÊN BỘ LỌC CHUYẾN BAY --}}

            <section class="filter-card">

                <div class="filter-header">

                    <h3>
                        Tìm kiếm chuyến bay
                    </h3>

                    <p>
                        Chọn ngày để xem đúng các chuyến của ngày đó,
                        sau đó có thể lọc tiếp theo buổi.
                    </p>

                </div>

                <form
                    action="{{ route('nhanvien.flights.index') }}"
                    method="GET"
                    class="filter-form"
                >

                    <input
                        type="text"
                        name="keyword"
                        value="{{ $keyword ?? '' }}"
                        placeholder="Mã chuyến, sân bay hoặc thành phố..."
                    >

                    <input
                        type="date"
                        name="flight_date"
                        value="{{ $flightDate ?? '' }}"
                    >

                    <select name="time_period">

                        <option value="">
                            -- Cả ngày --
                        </option>

                        <option
                            value="morning"
                            {{ ($timePeriod ?? '') === 'morning' ? 'selected' : '' }}
                        >
                            Buổi sáng
                        </option>

                        <option
                            value="afternoon"
                            {{ ($timePeriod ?? '') === 'afternoon' ? 'selected' : '' }}
                        >
                            Buổi chiều
                        </option>

                        <option
                            value="evening"
                            {{ ($timePeriod ?? '') === 'evening' ? 'selected' : '' }}
                        >
                            Buổi tối
                        </option>

                    </select>

                    <select name="status">

                        <option value="">
                            -- Tất cả trạng thái --
                        </option>

                        <option
                            value="open"
                            {{ ($status ?? '') === 'open' ? 'selected' : '' }}
                        >
                            Đang mở
                        </option>

                        <option
                            value="closed"
                            {{ ($status ?? '') === 'closed' ? 'selected' : '' }}
                        >
                            Đã đóng
                        </option>

                        <option
                            value="cancelled"
                            {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}
                        >
                            Đã hủy
                        </option>

                        <option
                            value="completed"
                            {{ ($status ?? '') === 'completed' ? 'selected' : '' }}
                        >
                            Hoàn thành
                        </option>

                    </select>

                    <button
                        type="submit"
                        class="search-btn"
                    >
                        Lọc chuyến
                    </button>

                    <a
                        href="{{ route('nhanvien.flights.index') }}"
                        class="reset-btn"
                    >
                        Hôm nay
                    </a>

                </form>

            </section>

            {{-- GIỮ NGUYÊN THỐNG KÊ --}}

            @php

                $totalFlights = $flights->count();

                $openFlights = $flights
                    ->where('status', 'open')
                    ->count();

                $totalUnchecked = $flights
                    ->sum('unchecked_passengers_count');

            @endphp

            <div class="summary-grid">

                <div class="summary-card">

                    <div class="summary-title">
                        Tổng chuyến đang hiển thị
                    </div>

                    <div class="summary-value">
                        {{ $totalFlights }}
                    </div>

                    <div class="summary-note">
                        Theo điều kiện lọc hiện tại
                    </div>

                </div>

                <div class="summary-card">

                    <div class="summary-title">
                        Chuyến đang mở
                    </div>

                    <div class="summary-value">
                        {{ $openFlights }}
                    </div>

                    <div class="summary-note">
                        Theo trạng thái chuyến bay trong hệ thống
                    </div>

                </div>

                <div class="summary-card">

                    <div class="summary-title">
                        Hành khách chưa kiểm tra
                    </div>

                    <div class="summary-value">
                        {{ $totalUnchecked }}
                    </div>

                    <div class="summary-note">
                        Tổng hành khách chưa được xác nhận
                    </div>

                </div>

            </div>

            {{-- DANH SÁCH CHUYẾN BAY --}}

            <section class="panel">

                <div class="panel-header">

                    <div>

                        <h3>
                            Danh sách chuyến bay
                        </h3>

                        <p>
                            Theo dõi số hành khách và mở danh sách
                            chi tiết của từng chuyến bay.
                        </p>

                    </div>

                    <span class="count-box">
                        {{ $flights->count() }} chuyến
                    </span>

                </div>

                @if($flights->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>
                                    <th>STT</th>
                                    <th>Mã chuyến</th>
                                    <th>Hành trình</th>
                                    <th>Ngày bay</th>
                                    <th>Giờ bay</th>
                                    <th>Máy bay</th>
                                    <th>Hành khách</th>
                                    <th>Đã kiểm tra</th>
                                    <th>Chưa kiểm tra</th>
                                    <th>Thời gian</th>
                                    <th>Check-in</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>

                            </thead>

                            <tbody>

                            @foreach($flights as $flight)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | THỜI GIAN CHUYẾN BAY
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
                                     * Thời gian còn lại trước khi khởi hành.
                                     */

                                    $remainingSeconds =
                                        $departureAt->getTimestamp()
                                        - $currentTime->getTimestamp();

                                    $remainingMinutes = max(
                                        0,
                                        (int) ceil(
                                            $remainingSeconds / 60
                                        )
                                    );

                                    /*
                                    |--------------------------------------------------------------------------
                                    | CẢNH BÁO THỜI GIAN KHỞI HÀNH
                                    |--------------------------------------------------------------------------
                                    */

                                    $timeWarning = 'normal';

                                    $timeWarningText = 'Bình thường';

                                    $timeWarningDetail = '';

                                    if ($flight->status === 'cancelled') {

                                        $timeWarning = 'departed';

                                        $timeWarningText = 'Đã hủy';

                                    } elseif ($flight->status === 'completed') {

                                        $timeWarning = 'departed';

                                        $timeWarningText = 'Hoàn thành';

                                    } elseif ($remainingSeconds <= 0) {

                                        $timeWarning = 'departed';

                                        $timeWarningText = 'Đã qua giờ';

                                    } elseif ($remainingSeconds <= 3600) {

                                        $timeWarning = 'urgent';

                                        $timeWarningText = 'Sắp khởi hành';

                                        $timeWarningDetail =
                                            'Còn khoảng '
                                            . $remainingMinutes
                                            . ' phút';

                                    } elseif ($remainingSeconds <= 10800) {

                                        $timeWarning = 'soon';

                                        $timeWarningText = 'Còn dưới 3 giờ';

                                        $hours = intdiv(
                                            $remainingMinutes,
                                            60
                                        );

                                        $minutes =
                                            $remainingMinutes % 60;

                                        $timeWarningDetail =
                                            'Còn '
                                            . $hours
                                            . ' giờ '
                                            . $minutes
                                            . ' phút';

                                    }

                                    /*
                                    |--------------------------------------------------------------------------
                                    | TRẠNG THÁI CHECK-IN
                                    |--------------------------------------------------------------------------
                                    |
                                    | Chỉ tính theo từng chuyến bay.
                                    |
                                    | Không cập nhật flight.status.
                                    | Không cập nhật ticket_status.
                                    | Không tự động xác nhận hành khách.
                                    |
                                    */

                                    $checkInState = 'upcoming';

                                    $checkInText = 'Chưa mở check-in';

                                    $checkInDetail = '';

                                    if ($flight->status === 'cancelled') {

                                        $checkInState = 'cancelled';

                                        $checkInText =
                                            'Chuyến bay đã hủy';

                                    } elseif (
                                        $flight->status === 'completed'
                                    ) {

                                        $checkInState = 'completed';

                                        $checkInText =
                                            'Chuyến bay hoàn thành';

                                    } elseif (
                                        $currentTime->gte($departureAt)
                                    ) {

                                        $checkInState = 'departed';

                                        $checkInText = 'Quá giờ bay';

                                    } elseif (
                                        $currentTime->gte($checkInClosesAt)
                                    ) {

                                        $checkInState = 'closed';

                                        $checkInText = 'Đã đóng check-in';

                                    } elseif (
                                        $currentTime->gte($checkInOpensAt)
                                    ) {

                                        $checkInState = 'open';

                                        $checkInText = 'Đang mở check-in';

                                        $minutesUntilClose = max(
                                            0,
                                            (int) ceil(
                                                (
                                                    $checkInClosesAt->getTimestamp()
                                                    - $currentTime->getTimestamp()
                                                ) / 60
                                            )
                                        );

                                        $checkInDetail =
                                            'Còn '
                                            . $minutesUntilClose
                                            . ' phút đóng check-in';

                                    } else {

                                        $minutesUntilOpen = max(
                                            0,
                                            (int) ceil(
                                                (
                                                    $checkInOpensAt->getTimestamp()
                                                    - $currentTime->getTimestamp()
                                                ) / 60
                                            )
                                        );

                                        $hoursUntilOpen = intdiv(
                                            $minutesUntilOpen,
                                            60
                                        );

                                        $minutesOpen =
                                            $minutesUntilOpen % 60;

                                        $checkInDetail =
                                            'Còn '
                                            . (
                                                $hoursUntilOpen > 0
                                                ? $hoursUntilOpen . ' giờ '
                                                : ''
                                            )
                                            . $minutesOpen
                                            . ' phút mở check-in';

                                    }

                                    /*
                                    |--------------------------------------------------------------------------
                                    | THỜI GIAN ĐẶT VÉ
                                    |--------------------------------------------------------------------------
                                    |
                                    | Chuyến bay chỉ còn được đặt vé
                                    | khi chưa đến mốc 60 phút trước giờ bay.
                                    |
                                    */

                                    $bookingTimeOpen =
                                        $flight->status === 'open'
                                        && $currentTime->lt(
                                            $bookingClosesAt
                                        );

                                @endphp

                                <tr
                                    data-flight-row
                                    data-flight-status="{{ $flight->status }}"
                                    data-departure="{{ $departureAt->getTimestamp() }}"
                                    data-booking-close="{{ $bookingClosesAt->getTimestamp() }}"
                                    data-checkin-open="{{ $checkInOpensAt->getTimestamp() }}"
                                    data-checkin-close="{{ $checkInClosesAt->getTimestamp() }}"
                                >

                                    {{-- STT --}}

                                    <td>

                                        {{ $loop->iteration }}

                                    </td>

                                    {{-- MÃ CHUYẾN BAY --}}

                                    <td>

                                        <span class="flight-code">

                                            {{ $flight->flight_code }}

                                        </span>

                                    </td>

                                    {{-- HÀNH TRÌNH --}}

                                    <td>

                                        <span class="route-city">

                                            {{ $flight->departureAirport->city ?? '---' }}

                                            →

                                            {{ $flight->arrivalAirport->city ?? '---' }}

                                        </span>

                                        <span class="route-code">

                                            {{ $flight->departureAirport->code ?? '---' }}

                                            →

                                            {{ $flight->arrivalAirport->code ?? '---' }}

                                        </span>

                                    </td>

                                    {{-- NGÀY BAY --}}

                                    <td>

                                        <span class="flight-date">

                                            {{ $departureAt->format('d/m/Y') }}

                                        </span>

                                    </td>

                                    {{-- GIỜ BAY --}}

                                    <td>

                                        <span class="flight-time">

                                            <span class="departure-time">

                                                {{ $departureAt->format('H:i') }}

                                            </span>

                                            -

                                            {{ $arrivalAt->format('H:i') }}

                                        </span>

                                        {{-- CHUYẾN BAY QUA NỬA ĐÊM --}}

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

                                    {{-- MÁY BAY --}}

                                    <td>

                                        <span class="aircraft-code">

                                            {{ $flight->aircraft->code ?? '---' }}

                                        </span>

                                        @if($flight->aircraft)

                                            <span class="aircraft-name">

                                                {{ $flight->aircraft->name ?? '' }}

                                            </span>

                                        @endif

                                    </td>

                                    {{-- TỔNG HÀNH KHÁCH --}}

                                    <td>

                                        <span class="passenger-count">

                                            {{ $flight->total_passengers_count }}

                                            /

                                            {{ $flight->total_seats_count }}

                                            <small>
                                                khách
                                            </small>

                                        </span>

                                    </td>

                                    {{-- ĐÃ KIỂM TRA --}}

                                    <td>

                                        <span class="checked-count">

                                            {{ $flight->checked_passengers_count }}

                                        </span>

                                    </td>

                                    {{-- CHƯA KIỂM TRA --}}

                                    <td>

                                        <span
                                            class="unchecked-count
                                            {{ $flight->unchecked_passengers_count == 0
                                                ? 'zero'
                                                : '' }}"
                                        >

                                            {{ $flight->unchecked_passengers_count }}

                                        </span>

                                    </td>

                                    {{-- THỜI GIAN CÒN LẠI --}}

                                    <td>

                                        <span
                                            class="badge time-{{ $timeWarning }}"
                                            data-flight-time-status
                                        >

                                            {{ $timeWarningText }}

                                        </span>

                                        <span
                                            class="time-detail"
                                            data-flight-time-detail
                                        >

                                            {{ $timeWarningDetail }}

                                        </span>

                                    </td>

                                    {{-- ===================================== --}}
                                    {{-- TRẠNG THÁI VÀ THỜI GIAN CHECK-IN --}}
                                    {{-- ===================================== --}}

                                    <td>

                                        <span
                                            class="badge checkin-{{ $checkInState }}"
                                            data-checkin-status
                                        >

                                            {{ $checkInText }}

                                        </span>

                                        <span class="checkin-schedule">

                                            Mở:

                                            <strong>

                                                {{ $checkInOpensAt->format('H:i - d/m/Y') }}

                                            </strong>

                                            <br>

                                            Đóng:

                                            <strong>

                                                {{ $checkInClosesAt->format('H:i - d/m/Y') }}

                                            </strong>

                                        </span>

                                        <span
                                            class="checkin-countdown"
                                            data-checkin-countdown
                                        >

                                            {{ $checkInDetail }}

                                        </span>

                                    </td>

                                    {{-- TRẠNG THÁI CHUYẾN BAY --}}

                                    <td>

                                        @if($flight->status === 'open')

                                            <span class="badge status-open">

                                                Đang mở

                                            </span>

                                        @elseif($flight->status === 'closed')

                                            <span class="badge status-closed">

                                                Đã đóng

                                            </span>

                                        @elseif($flight->status === 'cancelled')

                                            <span class="badge status-cancelled">

                                                Đã hủy

                                            </span>

                                        @elseif($flight->status === 'completed')

                                            <span class="badge status-completed">

                                                Hoàn thành

                                            </span>

                                        @else

                                            <span class="badge status-closed">

                                                {{ $flight->status }}

                                            </span>

                                        @endif

                                        {{-- THỜI GIAN ĐÓNG ĐẶT VÉ --}}

                                        @if($flight->status === 'open')

                                            <span
                                                class="{{ $bookingTimeOpen
                                                    ? 'booking-time-open'
                                                    : 'booking-time-closed' }}"
                                                data-booking-time-status
                                            >

                                                @if($bookingTimeOpen)

                                                    Còn thời gian đặt vé

                                                @else

                                                    Hết hạn đặt vé

                                                @endif

                                            </span>

                                            <span class="time-detail">

                                                Hạn đặt:

                                                {{ $bookingClosesAt->format('H:i - d/m/Y') }}

                                            </span>

                                        @endif

                                    </td>

                                    {{-- THAO TÁC --}}

                                    <td>

                                        <a
                                            href="{{ route(
                                                'nhanvien.flights.passengers',
                                                $flight->id
                                            ) }}"
                                            class="view-btn"
                                        >

                                            Xem hành khách

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty">

                        <div class="empty-icon">

                            <svg viewBox="0 0 24 24">
                                <path d="M2 16l20-5-20-5 3 5-3 5z"/>
                            </svg>

                        </div>

                        <h3>

                            Không tìm thấy chuyến bay

                        </h3>

                        <p>

                            Không có chuyến bay phù hợp
                            với ngày và điều kiện lọc hiện tại.

                        </p>

                        <a href="{{ route(
                            'nhanvien.flights.index',
                            ['flight_date' => '']
                        ) }}">

                            Hiện tất cả chuyến bay

                        </a>

                    </div>

                @endif

            </section>

            <div class="bottom-back">

                <a href="{{ route('nhanvien.trang-chu') }}">

                    ← Quay lại trang nhân viên

                </a>

            </div>

            <footer class="footer">

                <span>
                    Vietjet Airport Operations
                </span>

                <span>
                    Danh sách chuyến bay
                </span>

            </footer>

        </div>

    </main>

</div>

{{-- ========================================================= --}}
{{-- CẬP NHẬT THỜI GIAN VÀ TRẠNG THÁI CHUYẾN BAY --}}
{{-- ========================================================= --}}

<script>

    (function () {

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN HIỆN TẠI CỦA LARAVEL
        |--------------------------------------------------------------------------
        */

        const serverNow =
            {{ $currentTime->getTimestamp() }} * 1000;

        const startedAt = performance.now();

        function currentServerTime() {

            return serverNow
                + (performance.now() - startedAt);

        }

        /*
        |--------------------------------------------------------------------------
        | ĐỊNH DẠNG THỜI GIAN VIỆT NAM
        |--------------------------------------------------------------------------
        */

        const dateFormatter = new Intl.DateTimeFormat(
            'en-GB',
            {
                timeZone: 'Asia/Ho_Chi_Minh',
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            }
        );

        const timeFormatter = new Intl.DateTimeFormat(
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

            const clock = document.getElementById(
                'employee-current-time'
            );

            if (!clock) {
                return;
            }

            const date = new Date(
                currentServerTime()
            );

            clock.textContent =
                timeFormatter.format(date)
                + ' - '
                + dateFormatter.format(date);

        }

        /*
        |--------------------------------------------------------------------------
        | ĐỊNH DẠNG KHOẢNG THỜI GIAN CÒN LẠI
        |--------------------------------------------------------------------------
        */

        function formatRemainingTime(
            milliseconds
        ) {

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

            if (days === 0 && hours === 0) {

                parts.push(
                    seconds + ' giây'
                );

            }

            if (parts.length === 0) {

                return '0 giây';

            }

            return parts.join(' ');

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT CẢNH BÁO GIỜ KHỞI HÀNH
        |--------------------------------------------------------------------------
        */

        function updateDepartureStatus(
            row,
            now,
            departureAt,
            flightStatus
        ) {

            const statusElement =
                row.querySelector(
                    '[data-flight-time-status]'
                );

            const detailElement =
                row.querySelector(
                    '[data-flight-time-detail]'
                );

            if (!statusElement || !detailElement) {

                return;

            }

            const remaining =
                departureAt - now;

            let state = 'normal';

            let text = 'Bình thường';

            let detail = '';

            if (flightStatus === 'cancelled') {

                state = 'departed';

                text = 'Đã hủy';

            } else if (
                flightStatus === 'completed'
            ) {

                state = 'departed';

                text = 'Hoàn thành';

            } else if (remaining <= 0) {

                state = 'departed';

                text = 'Đã qua giờ';

            } else if (
                remaining <= 60 * 60 * 1000
            ) {

                state = 'urgent';

                text = 'Sắp khởi hành';

                detail =
                    'Còn '
                    + formatRemainingTime(remaining);

            } else if (
                remaining <= 180 * 60 * 1000
            ) {

                state = 'soon';

                text = 'Còn dưới 3 giờ';

                detail =
                    'Còn '
                    + formatRemainingTime(remaining);

            }

            statusElement.className =
                'badge time-' + state;

            statusElement.textContent = text;

            detailElement.textContent = detail;

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        */

        function updateCheckInStatus(
            row,
            now,
            departureAt,
            checkInOpensAt,
            checkInClosesAt,
            flightStatus
        ) {

            const statusElement =
                row.querySelector(
                    '[data-checkin-status]'
                );

            const countdownElement =
                row.querySelector(
                    '[data-checkin-countdown]'
                );

            if (!statusElement || !countdownElement) {

                return;

            }

            let state = 'upcoming';

            let text =
                'Chưa mở check-in';

            let detail = '';

            /*
             * Chuyến bay đã hủy.
             */

            if (flightStatus === 'cancelled') {

                state = 'cancelled';

                text = 'Chuyến bay đã hủy';

            /*
             * Chuyến bay đã hoàn thành.
             */

            } else if (
                flightStatus === 'completed'
            ) {

                state = 'completed';

                text =
                    'Chuyến bay hoàn thành';

            /*
             * Đã đến giờ khởi hành.
             */

            } else if (
                now >= departureAt
            ) {

                state = 'departed';

                text = 'Quá giờ bay';

            /*
             * Đã đến giờ đóng check-in.
             */

            } else if (
                now >= checkInClosesAt
            ) {

                state = 'closed';

                text = 'Đã đóng check-in';

                detail =
                    'Không thể tiếp tục xác nhận';

            /*
             * Đang trong thời gian check-in.
             */

            } else if (
                now >= checkInOpensAt
            ) {

                state = 'open';

                text = 'Đang mở check-in';

                detail =
                    'Còn '
                    + formatRemainingTime(
                        checkInClosesAt - now
                    )
                    + ' đóng check-in';

            /*
             * Chưa đến thời gian mở check-in.
             */

            } else {

                state = 'upcoming';

                text = 'Chưa mở check-in';

                detail =
                    'Còn '
                    + formatRemainingTime(
                        checkInOpensAt - now
                    )
                    + ' mở check-in';

            }

            statusElement.className =
                'badge checkin-' + state;

            statusElement.textContent = text;

            countdownElement.textContent = detail;

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT THỜI GIAN ĐẶT VÉ
        |--------------------------------------------------------------------------
        |
        | Chỉ hiển thị trạng thái thời gian đặt vé.
        | Không tự sửa trạng thái chuyến bay trong CSDL.
        |
        */

        function updateBookingTimeStatus(
            row,
            now,
            bookingClosesAt,
            flightStatus
        ) {

            const bookingStatus =
                row.querySelector(
                    '[data-booking-time-status]'
                );

            if (!bookingStatus) {

                return;

            }

            if (
                flightStatus !== 'open'
                || now >= bookingClosesAt
            ) {

                bookingStatus.className =
                    'booking-time-closed';

                bookingStatus.textContent =
                    'Hết hạn đặt vé';

            } else {

                bookingStatus.className =
                    'booking-time-open';

                bookingStatus.textContent =
                    'Còn thời gian đặt vé';

            }

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TOÀN BỘ CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        function updateFlightStatuses() {

            const now =
                currentServerTime();

            document.querySelectorAll(
                '[data-flight-row]'
            ).forEach(function (row) {

                const departureAt =
                    Number(
                        row.dataset.departure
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

                const flightStatus =
                    row.dataset.flightStatus;

                /*
                 * Kiểm tra dữ liệu ngày giờ hợp lệ.
                 */

                if (
                    !Number.isFinite(departureAt)
                    || !Number.isFinite(bookingClosesAt)
                    || !Number.isFinite(checkInOpensAt)
                    || !Number.isFinite(checkInClosesAt)
                    || departureAt <= 0
                    || checkInOpensAt <= 0
                    || checkInClosesAt <= checkInOpensAt
                    || departureAt <= checkInClosesAt
                ) {

                    return;

                }

                /*
                 * Cập nhật cảnh báo giờ khởi hành.
                 */

                updateDepartureStatus(
                    row,
                    now,
                    departureAt,
                    flightStatus
                );

                /*
                 * Cập nhật trạng thái check-in.
                 */

                updateCheckInStatus(
                    row,
                    now,
                    departureAt,
                    checkInOpensAt,
                    checkInClosesAt,
                    flightStatus
                );

                /*
                 * Cập nhật thời gian đặt vé.
                 */

                updateBookingTimeStatus(
                    row,
                    now,
                    bookingClosesAt,
                    flightStatus
                );

            });

        }

        /*
        |--------------------------------------------------------------------------
        | TỰ ĐỘNG CẬP NHẬT MỖI GIÂY
        |--------------------------------------------------------------------------
        */

        function updateAllTimeStatuses() {

            updateClock();

            updateFlightStatuses();

        }

        updateAllTimeStatuses();

        setInterval(
            updateAllTimeStatuses,
            1000
        );

        document.addEventListener(
            'visibilitychange',
            function () {

                if (!document.hidden) {

                    updateAllTimeStatuses();

                }

            }
        );

    })();

</script>

</body>

</html>