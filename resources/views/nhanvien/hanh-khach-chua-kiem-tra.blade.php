<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hành khách chưa kiểm tra - Vietjet</title>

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
            --warning-bg: #fff8df;
            --warning-border: #ead99a;
            --warning-text: #755c00;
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

        button, input, select {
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
            font-size: 29px;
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

        .disabled-link {
            opacity: 0.45;
            pointer-events: none;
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
            max-width: 750px;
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

        /* ALERT */

        .alert {
            margin-bottom: 16px;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 10px;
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
                minmax(230px, 1.3fr)
                minmax(150px, 0.6fr)
                minmax(260px, 1fr);
            gap: 10px;
            align-items: end;
        }

        .form-group {
            min-width: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #53636e;
            font-size: 9px;
            font-weight: bold;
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

        .filter-actions {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 6px;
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
            cursor: pointer;
        }

        .reset-btn:hover {
            background: #f6f8fa;
        }

        /* SUMMARY */

        .summary {
            margin-bottom: 16px;
            padding: 13px 15px;
            border: 1px solid #d4e3ed;
            border-left: 4px solid var(--primary);
            border-radius: 6px;
            background: var(--primary-light);
            color: #526b7a;
            font-size: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 28px;
        }

        .summary strong {
            color: var(--primary);
            font-size: 13px;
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
            background: #fff8df;
            color: #7a6000;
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
            min-width: 1750px;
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

        .ticket-code {
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .passenger-name {
            display: block;
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .phone {
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .flight-code {
            color: var(--primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .route {
            color: var(--primary-dark);
            font-weight: 700;
            white-space: nowrap;
        }

        .date,
        .time {
            white-space: nowrap;
        }

        .date {
            font-weight: 700;
        }

        .seat-number {
            min-width: 32px;
            padding: 5px 8px;
            display: inline-flex;
            justify-content: center;
            border: 1px solid #cedde7;
            border-radius: 4px;
            background: #f7fafc;
            color: var(--primary);
            font-weight: 800;
        }

        .baggage-weight {
            color: var(--primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .baggage-price {
            color: #9b7200;
            font-weight: 800;
            white-space: nowrap;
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

        .badge-vip {
            background: #fff8df;
            color: #856700;
            border: 1px solid #ead58e;
        }

        .badge-economy {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid #c8dce8;
        }

        .status-unchecked {
            background: #fff8df;
            color: #7a6000;
        }

        /* ACTIONS */

        .actions {
            min-width: 135px;
            display: grid;
            gap: 6px;
        }

        .face-btn {
            width: 100%;
            min-height: 31px;
            padding: 0 9px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: white;
        }

        .face-btn:hover {
            background: var(--primary-dark);
        }

        .face-unavailable {
            width: 100%;
            min-height: 31px;
            padding: 0 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            background: #e8ecef;
            color: #7b858d;
            font-size: 8px;
            font-weight: bold;
            cursor: not-allowed;
            white-space: nowrap;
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
            background: #edf8f2;
            color: var(--success);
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
            color: var(--muted);
            font-size: 9px;
        }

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

        /* ĐỒNG HỒ THỜI GIAN THỰC */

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

        /* THỜI GIAN ĐẶT VÉ */

        .booking-date {
            display: block;
            color: #435461;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .booking-time {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .booking-code-small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .flight-time-detail {
            display: block;
            margin-top: 4px;
            font-size: 8px;
            color: var(--muted);
            white-space: nowrap;
        }

        /* TRẠNG THÁI CHECK-IN */

        .status-checkin-open {
            background: #edf8f2;
            color: #17643d;
            border: 1px solid #bddfc9;
        }

        .status-checkin-upcoming {
            background: #fff8df;
            color: #7a6000;
            border: 1px solid #ead58e;
        }

        .status-checkin-closed,
        .status-checkin-departed {
            background: #fff0f1;
            color: #b02a37;
            border: 1px solid #efc0c5;
        }

        .status-checkin-unavailable {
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
        }

        .checkin-locked-btn {
            width: 100%;
            min-height: 31px;
            padding: 0 10px;
            border-radius: 5px;
            border: 1px solid #d5dee5;
            background: #eef1f4;
            color: #74818c;
            font-size: 8px;
            font-weight: bold;
            white-space: nowrap;
            cursor: not-allowed;
        }

        .checkin-locked-btn.upcoming {
            border-color: #ead58e;
            background: #fff8df;
            color: #7a6000;
        }

        .checkin-locked-btn.closed,
        .checkin-locked-btn.departed {
            border-color: #efc0c5;
            background: #fff0f1;
            color: #b02a37;
        }

        .checkin-action-note {
            color: var(--muted);
            font-size: 8px;
            line-height: 1.6;
            white-space: nowrap;
        }

        .checkin-link[hidden],
        .checkin-locked-btn[hidden] {
            display: none !important;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {

            .filter-form {
                grid-template-columns: 1fr 1fr;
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

            .main {
                margin-left: 0;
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

            .topbar {
                height: auto;
                padding: 16px;
                gap: 15px;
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

    $currentTime = now(
        \App\Models\Flight::TIMEZONE
    );

    $today = $currentTime->toDateString();

    $selectedFlightDate = request(
        'flight_date',
        $flightDate ?? $today
    );

    $selectedFlightDate = is_string($selectedFlightDate)
        ? trim($selectedFlightDate)
        : '';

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
                class="menu-link active"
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
                class="menu-link"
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
                    Kiểm tra và hỗ trợ hành khách trước chuyến bay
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
                        Hành khách chưa kiểm tra
                    </h1>

                    <p>
                        Danh sách hành khách có vé đã thanh toán
                        nhưng chưa được nhân viên xác nhận.
                        Mặc định hiển thị hành khách có chuyến bay hôm nay.
                        Nhân viên có thể kiểm tra bằng nhận diện khuôn mặt
                        hoặc xác nhận thông tin thủ công.
                    </p>

                </div>

                <a
                    href="{{ route('nhanvien.trang-chu') }}"
                    class="back-btn"
                >
                    ← Quay lại trang nhân viên
                </a>

            </div>

            {{-- THỜI GIAN HIỆN TẠI --}}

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

            {{-- ALERT --}}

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

            @if($errors->any())

                <div class="alert alert-error">

                    @foreach($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif

            {{-- BỘ LỌC HÀNH KHÁCH --}}

            <section class="filter-card">

                <div class="filter-header">

                    <h3>
                        Tìm kiếm và lọc hành khách
                    </h3>

                    <p>
                        Tìm bằng mã vé, mã đặt vé, tên hành khách,
                        CCCD, ngày bay và chuyến bay.
                    </p>

                </div>

                <form
                    id="passenger-filter-form"
                    action="{{ route('nhanvien.passengers.unchecked') }}"
                    method="GET"
                    class="filter-form"
                >

                    {{-- TỪ KHÓA --}}

                    <div class="form-group">

                        <label for="keyword">
                            Từ khóa
                        </label>

                        <input
                            type="text"
                            id="keyword"
                            name="keyword"
                            value="{{ $keyword ?? '' }}"
                            placeholder="Mã vé, mã đặt vé, tên, CCCD..."
                        >

                    </div>

                    {{-- NGÀY BAY --}}

                    <div class="form-group">

                        <label for="flight_date">
                            Ngày bay
                        </label>

                        <input
                            type="date"
                            id="flight_date"
                            name="flight_date"
                            value="{{ $selectedFlightDate }}"
                        >

                    </div>

                    {{-- CHUYẾN BAY --}}

                    <div class="form-group">

                        <label for="flight_id">
                            Chuyến bay
                        </label>

                        <select
                            id="flight_id"
                            name="flight_id"
                        >

                            <option value="">
                                -- Tất cả chuyến bay --
                            </option>

                            @foreach($flights as $flight)

                                <option
                                    value="{{ $flight->id }}"
                                    data-flight-date="{{ \Carbon\Carbon::parse(
                                        $flight->flight_date
                                    )->format('Y-m-d') }}"
                                    {{ (string) ($flightId ?? '') === (string) $flight->id
                                        ? 'selected'
                                        : '' }}
                                >

                                    {{ $flight->flight_code }}

                                    -

                                    {{ optional($flight->departureAirport)->code }}

                                    →

                                    {{ optional($flight->arrivalAirport)->code }}

                                    -

                                    {{ \Carbon\Carbon::parse(
                                        $flight->flight_date
                                    )->format('d/m/Y') }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- NÚT THAO TÁC --}}

                    <div class="filter-actions">

                        <button
                            type="submit"
                            class="search-btn"
                        >
                            Tìm kiếm
                        </button>

                        <a
                            href="{{ route('nhanvien.passengers.unchecked') }}"
                            class="reset-btn"
                        >
                            Hôm nay
                        </a>

                        <a
                            href="{{ route(
                                'nhanvien.passengers.unchecked',
                                ['flight_date' => '']
                            ) }}"
                            class="reset-btn"
                        >
                            Tất cả ngày
                        </a>

                        <a
                            href="{{ route('nhanvien.passengers.unchecked') }}"
                            class="reset-btn"
                        >
                            Đặt lại bộ lọc
                        </a>

                    </div>

                </form>

            </section>

            {{-- THỐNG KÊ THEO NGÀY BAY --}}

            <div class="summary">

                <span>

                    Ngày bay đang hiển thị:

                    <strong>

                        @if($selectedFlightDate !== '')

                            {{ \Carbon\Carbon::parse(
                                $selectedFlightDate
                            )->format('d/m/Y') }}

                        @else

                            Tất cả ngày

                        @endif

                    </strong>

                </span>

                <span>

                    Tổng hành khách chưa kiểm tra:

                    <strong>
                        {{ $tickets->count() }}
                    </strong>

                </span>

            </div>

            {{-- DANH SÁCH HÀNH KHÁCH --}}

            <section class="panel">

                <div class="panel-header">

                    <div>

                        <h3>
                            Danh sách hành khách cần kiểm tra
                        </h3>

                        <p>
                            Chọn xác nhận hành khách để thực hiện
                            kiểm tra trước khi hoàn tất xác nhận.
                        </p>

                    </div>

                    <span class="count-box">
                        {{ $tickets->count() }} chưa kiểm tra
                    </span>

                </div>

                @if($tickets->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th>Mã vé</th>
                                    <th>Thời gian đặt vé</th>
                                    <th>Hành khách</th>
                                    <th>CCCD / Hộ chiếu</th>
                                    <th>Chuyến bay</th>
                                    <th>Hành trình</th>
                                    <th>Ngày bay</th>
                                    <th>Giờ bay</th>
                                    <th>Ghế</th>
                                    <th>Hạng</th>
                                    <th>Hành lý ký gửi</th>
                                    <th>Phí hành lý</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>

                                </tr>

                            </thead>

                            <tbody>

                            @foreach($tickets as $ticket)

                                @php

                                    $departureAt = null;

                                    $arrivalAt = null;

                                    $checkInOpensAt = null;

                                    $checkInClosesAt = null;

                                    if ($ticket->flight) {

                                        $departureAt =
                                            $ticket->flight->departureDateTime();

                                        $arrivalAt =
                                            $ticket->flight->arrivalDateTime();

                                        $checkInOpensAt =
                                            $ticket->flight->checkInOpensAt();

                                        $checkInClosesAt =
                                            $ticket->flight->checkInClosesAt();

                                    }

                                    $checkInEligible =
                                        $ticket->flight !== null
                                        && $ticket->booking !== null
                                        && $ticket->booking->payment_status === 'paid'
                                        && $ticket->booking->booking_status === 'confirmed'
                                        && $ticket->ticket_status === 'active';

                                    $checkInState = 'unavailable';

                                    $checkInText =
                                        'Không đủ điều kiện';

                                    $checkInActionText =
                                        'Không thể check-in';

                                    $checkInActionNote =
                                        'Vé chưa đủ điều kiện xác nhận.';

                                    $canCheckIn = false;

                                    if ($checkInEligible) {

                                        if (
                                            $currentTime->gte($departureAt)
                                        ) {

                                            $checkInState = 'departed';

                                            $checkInText =
                                                'Quá giờ bay';

                                            $checkInActionText =
                                                'Quá giờ bay';

                                            $checkInActionNote =
                                                'Đã đến giờ khởi hành.';

                                        } elseif (
                                            $currentTime->gte($checkInClosesAt)
                                        ) {

                                            $checkInState = 'closed';

                                            $checkInText =
                                                'Quá hạn check-in';

                                            $checkInActionText =
                                                'Quá hạn check-in';

                                            $checkInActionNote =
                                                'Đã hết thời gian xác nhận.';

                                        } elseif (
                                            $currentTime->gte($checkInOpensAt)
                                        ) {

                                            $checkInState = 'open';

                                            $checkInText =
                                                'Chưa check-in';

                                            $checkInActionText =
                                                'Xác nhận hành khách';

                                            $checkInActionNote =
                                                'Đang trong thời gian check-in.';

                                            $canCheckIn = true;

                                        } else {

                                            $checkInState = 'upcoming';

                                            $checkInText =
                                                'Chưa mở check-in';

                                            $checkInActionText =
                                                'Chưa mở check-in';

                                            $checkInActionNote =
                                                'Mở lúc '
                                                . $checkInOpensAt->format(
                                                    'H:i - d/m/Y'
                                                );

                                        }

                                    }

                                @endphp

                                <tr
                                    data-checkin-row
                                    data-checkin-eligible="{{ $checkInEligible ? '1' : '0' }}"
                                    data-checkin-open="{{ $checkInOpensAt?->getTimestamp() ?? '' }}"
                                    data-checkin-close="{{ $checkInClosesAt?->getTimestamp() ?? '' }}"
                                    data-checkin-departure="{{ $departureAt?->getTimestamp() ?? '' }}"
                                    data-checkin-open-label="{{ $checkInOpensAt?->format('H:i - d/m/Y') ?? '' }}"
                                >

                                    {{-- MÃ VÉ --}}

                                    <td>

                                        <span class="ticket-code">
                                            {{ $ticket->ticket_code }}
                                        </span>

                                        <span class="booking-code-small">

                                            Mã đặt:

                                            {{ $ticket->booking->booking_code ?? '---' }}

                                        </span>

                                    </td>

                                    {{-- THỜI GIAN ĐẶT VÉ --}}

                                    <td>

                                        @if($ticket->booking && $ticket->booking->created_at)

                                            <span class="booking-date">

                                                {{ $ticket->booking->created_at
                                                    ->copy()
                                                    ->timezone('Asia/Ho_Chi_Minh')
                                                    ->format('d/m/Y') }}

                                            </span>

                                            <span class="booking-time">

                                                {{ $ticket->booking->created_at
                                                    ->copy()
                                                    ->timezone('Asia/Ho_Chi_Minh')
                                                    ->format('H:i:s') }}

                                            </span>

                                        @else

                                            ---

                                        @endif

                                    </td>

                                    {{-- HÀNH KHÁCH --}}

                                    <td>

                                        <span class="passenger-name">
                                            {{ $ticket->passenger_name }}
                                        </span>

                                        @if($ticket->phone)

                                            <span class="phone">
                                                SĐT: {{ $ticket->phone }}
                                            </span>

                                        @endif

                                    </td>

                                    {{-- CCCD / HỘ CHIẾU --}}

                                    <td>

                                        {{ $ticket->identity_number ?? '---' }}

                                    </td>

                                    {{-- CHUYẾN BAY --}}

                                    <td>

                                        <span class="flight-code">

                                            {{ optional($ticket->flight)->flight_code ?? '---' }}

                                        </span>

                                    </td>

                                    {{-- HÀNH TRÌNH --}}

                                    <td>

                                        <span class="route">

                                            {{ optional(
                                                optional($ticket->flight)->departureAirport
                                            )->code ?? '---' }}

                                            →

                                            {{ optional(
                                                optional($ticket->flight)->arrivalAirport
                                            )->code ?? '---' }}

                                        </span>

                                    </td>

                                    {{-- NGÀY BAY --}}

                                    <td>

                                        @if($departureAt)

                                            <span class="date">

                                                {{ $departureAt->format('d/m/Y') }}

                                            </span>

                                        @else

                                            ---

                                        @endif

                                    </td>

                                    {{-- GIỜ BAY --}}

                                    <td>

                                        @if($departureAt && $arrivalAt)

                                            <span class="time">

                                                Đi: {{ $departureAt->format('H:i') }}

                                            </span>

                                            <span class="flight-time-detail">

                                                Đến: {{ $arrivalAt->format('H:i') }}

                                                @if(
                                                    $arrivalAt->toDateString()
                                                    !== $departureAt->toDateString()
                                                )

                                                    ({{ $arrivalAt->format('d/m/Y') }})

                                                @endif

                                            </span>

                                        @else

                                            ---

                                        @endif

                                    </td>

                                    {{-- GHẾ --}}

                                    <td>

                                        <span class="seat-number">

                                            {{ optional(
                                                $ticket->flightSeat
                                            )->seat_number ?? '---' }}

                                        </span>

                                    </td>

                                    {{-- HẠNG GHẾ --}}

                                    <td>

                                        @if($ticket->seat_class === 'vip')

                                            <span class="badge badge-vip">
                                                VIP
                                            </span>

                                        @else

                                            <span class="badge badge-economy">
                                                Phổ thông
                                            </span>

                                        @endif

                                    </td>

                                    {{-- HÀNH LÝ KÝ GỬI --}}

                                    <td>

                                        <span class="baggage-weight">

                                            @if((int) $ticket->baggage_weight > 0)

                                                {{ (int) $ticket->baggage_weight }} kg

                                            @else

                                                Không mua thêm

                                            @endif

                                        </span>

                                    </td>

                                    {{-- PHÍ HÀNH LÝ --}}

                                    <td>

                                        <span class="baggage-price">

                                            {{ number_format(
                                                (float) $ticket->baggage_price,
                                                0,
                                                ',',
                                                '.'
                                            ) }} VNĐ

                                        </span>

                                    </td>

                                    {{-- TRẠNG THÁI CHECK-IN --}}

                                    <td>

                                        <span
                                            class="badge status-checkin-{{ $checkInState }}"
                                            data-checkin-status
                                        >

                                            {{ $checkInText }}

                                        </span>

                                        @if($checkInOpensAt && $checkInClosesAt)

                                            <span class="checkin-schedule">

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

                                        @endif

                                    </td>

                                    {{-- THAO TÁC --}}

                                    <td>

                                        <div class="actions">

                                            @if($checkInEligible)

                                                <a
                                                    href="{{ route(
                                                        'nhanvien.tickets.verification.choose',
                                                        $ticket->id
                                                    ) }}"
                                                    class="face-btn checkin-link"
                                                    data-checkin-link
                                                    @if(!$canCheckIn)
                                                        hidden
                                                    @endif
                                                >

                                                    Xác nhận hành khách

                                                </a>

                                            @endif

                                            <button
                                                type="button"
                                                class="checkin-locked-btn {{ $checkInState }}"
                                                data-checkin-locked
                                                disabled
                                                @if($canCheckIn)
                                                    hidden
                                                @endif
                                            >

                                                {{ $checkInActionText }}

                                            </button>

                                            <span
                                                class="checkin-action-note"
                                                data-checkin-note
                                            >

                                                {{ $checkInActionNote }}

                                            </span>

                                        </div>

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
                                <path d="M5 12l4 4L19 6"/>
                            </svg>

                        </div>

                        <h3>
                            Không có hành khách cần kiểm tra
                        </h3>

                        <p>
                            Không có hành khách chưa kiểm tra
                            phù hợp với ngày bay hoặc điều kiện
                            tìm kiếm hiện tại.
                        </p>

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
                    Hành khách chưa kiểm tra
                </span>

            </footer>

        </div>

    </main>

</div>

<script>

    (function () {

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN MÁY CHỦ
        |--------------------------------------------------------------------------
        */

        const serverNow =
            {{ $currentTime->getTimestamp() }} * 1000;

        const startedAt = performance.now();

        function currentServerTime() {

            return serverNow
                + (performance.now() - startedAt);

        }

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
        | LỌC DANH SÁCH CHUYẾN BAY THEO NGÀY ĐƯỢC CHỌN
        |--------------------------------------------------------------------------
        */

        const flightDateInput =
            document.getElementById('flight_date');

        const flightSelect =
            document.getElementById('flight_id');

        function filterFlightOptions() {

            if (!flightDateInput || !flightSelect) {
                return;
            }

            const selectedDate =
                flightDateInput.value;

            Array.from(flightSelect.options)
                .forEach(function (option) {

                    if (option.value === '') {

                        option.hidden = false;
                        option.disabled = false;

                        return;

                    }

                    const valid =
                        !selectedDate
                        || option.dataset.flightDate === selectedDate;

                    option.hidden = !valid;

                    option.disabled = !valid;

                    if (!valid && option.selected) {

                        flightSelect.value = '';

                    }

                });

        }

        if (flightDateInput) {

            flightDateInput.addEventListener(
                'change',
                filterFlightOptions
            );

        }

        filterFlightOptions();

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA DỮ LIỆU THỜI GIAN
        |--------------------------------------------------------------------------
        */

        function getCheckInTimes(row) {

            const opensAt =
                Number(row.dataset.checkinOpen) * 1000;

            const closesAt =
                Number(row.dataset.checkinClose) * 1000;

            const departureAt =
                Number(row.dataset.checkinDeparture) * 1000;

            if (
                !Number.isFinite(opensAt)
                || !Number.isFinite(closesAt)
                || !Number.isFinite(departureAt)
                || opensAt <= 0
                || closesAt <= opensAt
                || departureAt <= closesAt
            ) {

                return null;

            }

            return {
                opensAt: opensAt,
                closesAt: closesAt,
                departureAt: departureAt
            };

        }

        /*
        |--------------------------------------------------------------------------
        | TRẠNG THÁI CHECK-IN THEO THỜI GIAN
        |--------------------------------------------------------------------------
        */

        function updateCheckInStatus() {

            const now = currentServerTime();

            document.querySelectorAll(
                '[data-checkin-row]'
            ).forEach(function (row) {

                if (
                    row.dataset.checkinEligible !== '1'
                ) {

                    return;

                }

                const times = getCheckInTimes(row);

                if (!times) {
                    return;
                }

                const status = row.querySelector(
                    '[data-checkin-status]'
                );

                const checkInLink = row.querySelector(
                    '[data-checkin-link]'
                );

                const lockedButton = row.querySelector(
                    '[data-checkin-locked]'
                );

                const note = row.querySelector(
                    '[data-checkin-note]'
                );

                let state = 'unavailable';

                let statusText =
                    'Không đủ điều kiện';

                let buttonText =
                    'Không thể check-in';

                let noteText =
                    'Vé chưa đủ điều kiện xác nhận.';

                let canCheckIn = false;

                if (now >= times.departureAt) {

                    state = 'departed';

                    statusText =
                        'Quá giờ bay';

                    buttonText =
                        'Quá giờ bay';

                    noteText =
                        'Đã đến giờ khởi hành.';

                } else if (now >= times.closesAt) {

                    state = 'closed';

                    statusText =
                        'Quá hạn check-in';

                    buttonText =
                        'Quá hạn check-in';

                    noteText =
                        'Đã hết thời gian xác nhận.';

                } else if (now >= times.opensAt) {

                    state = 'open';

                    statusText =
                        'Chưa check-in';

                    buttonText =
                        'Xác nhận hành khách';

                    noteText =
                        'Đang trong thời gian check-in.';

                    canCheckIn = true;

                } else {

                    state = 'upcoming';

                    statusText =
                        'Chưa mở check-in';

                    buttonText =
                        'Chưa mở check-in';

                    noteText =
                        'Mở lúc '
                        + row.dataset.checkinOpenLabel;

                }

                if (status) {

                    status.className =
                        'badge status-checkin-' + state;

                    status.textContent =
                        statusText;

                }

                if (checkInLink) {

                    checkInLink.hidden =
                        !canCheckIn;

                }

                if (lockedButton) {

                    lockedButton.hidden =
                        canCheckIn;

                    lockedButton.className =
                        'checkin-locked-btn ' + state;

                    lockedButton.textContent =
                        buttonText;

                    lockedButton.disabled = true;

                }

                if (note) {

                    note.textContent =
                        noteText;

                }

            });

        }

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA LẠI KHI NHẤN XÁC NHẬN
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll(
            '[data-checkin-link]'
        ).forEach(function (link) {

            link.addEventListener(
                'click',
                function (event) {

                    const row = link.closest(
                        '[data-checkin-row]'
                    );

                    if (!row) {

                        event.preventDefault();

                        return;

                    }

                    const times =
                        getCheckInTimes(row);

                    const now =
                        currentServerTime();

                    if (
                        row.dataset.checkinEligible !== '1'
                        || !times
                        || now < times.opensAt
                        || now >= times.closesAt
                        || now >= times.departureAt
                    ) {

                        event.preventDefault();

                        updateCheckInStatus();

                        alert(
                            'Vé hiện không nằm trong thời gian được phép check-in.'
                        );

                    }

                }
            );

        });

        /*
        |--------------------------------------------------------------------------
        | TỰ ĐỘNG CẬP NHẬT MỖI GIÂY
        |--------------------------------------------------------------------------
        */

        function updateAllTimeStatuses() {

            updateClock();

            updateCheckInStatus();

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