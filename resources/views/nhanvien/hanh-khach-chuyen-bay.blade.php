<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Hành khách chuyến bay - Vietjet</title>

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

        button {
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
            max-width: 1350px;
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
            color: var(--muted);
            font-size: 11px;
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

        /* THÔNG TIN CHUYẾN BAY */

        .flight-card {
            margin-bottom: 18px;
            padding: 22px 24px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
        }

        .flight-top {
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .flight-code-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .flight-code {
            color: var(--primary);
            font-size: 22px;
            font-weight: 800;
        }

        .flight-status {
            padding: 6px 9px;
            border-radius: 5px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 8px;
            font-weight: bold;
        }

        .route-box {
            padding: 17px 18px;
            border: 1px solid #e4eaee;
            border-radius: 8px;
            background: #f9fbfc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .airport {
            flex: 1;
        }

        .airport.right {
            text-align: right;
        }

        .airport-code {
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .airport-city {
            color: var(--muted);
            font-size: 9px;
        }

        .route-line {
            min-width: 160px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .route-line::before,
        .route-line::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #cdd9e0;
        }

        .route-line svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: var(--primary);
            stroke-width: 1.7;
        }

        .flight-details {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .detail-item {
            padding: 12px 14px;
            border: 1px solid #e7ecef;
            border-radius: 7px;
            background: #fbfcfd;
        }

        .detail-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .detail-value {
            color: #394b58;
            font-size: 15px;
            font-weight: 800;
        }

        .detail-note {
            margin-top: 4px;
            color: var(--muted);
            font-size: 8px;
        }

        /* THỐNG KÊ */

        .statistics {
            margin-top: 12px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }

        .stat-card {
            padding: 15px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
        }

        .stat-label {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .stat-value {
            color: var(--primary);
            font-size: 22px;
            font-weight: 800;
        }

        .stat-unit {
            margin-left: 3px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
        }

        .stat-card.checked .stat-value {
            color: var(--success);
        }

        .stat-card.unchecked .stat-value {
            color: #9b7200;
        }

        .stat-card.available .stat-value {
            color: #52616d;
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
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1400px;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 12px 13px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            color: #52616d;
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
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
            color: var(--primary-dark);
            font-size: 10px;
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

        .status-active {
            background: #fff8df;
            color: #7a6000;
        }

        .status-used {
            background: #edf8f2;
            color: #17643d;
        }

        .status-other {
            background: #f0f2f4;
            color: #68747c;
        }

        .face-btn {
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

        .face-btn:hover {
            background: var(--primary-dark);
        }

        .no-face {
            color: var(--muted);
            font-size: 8px;
            font-weight: 600;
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
            stroke-width: 1.6;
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
        | THỜI GIAN ĐẶT VÉ VÀ CHECK-IN
        |--------------------------------------------------------------------------
        */

        .booking-code-small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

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

        .checkin-actual-date {
            display: block;
            color: #17643d;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .checkin-actual-time {
            display: block;
            margin-top: 4px;
            color: #17643d;
            font-size: 8px;
            white-space: nowrap;
        }

        .checkin-unavailable {
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        /*
        |--------------------------------------------------------------------------
        | KHUNG THỜI GIAN CHECK-IN CỦA CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        .flight-checkin-box {
            margin-top: 16px;
            padding: 14px 16px;
            border: 1px solid #d4e3ed;
            border-left: 4px solid var(--primary);
            border-radius: 7px;
            background: var(--primary-light);
        }

        .flight-checkin-heading {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .flight-checkin-heading h3 {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        .checkin-time-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .checkin-time-item {
            padding: 10px 12px;
            border: 1px solid #dbe5ec;
            border-radius: 6px;
            background: white;
        }

        .checkin-time-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 9px;
            font-weight: bold;
        }

        .checkin-time-value {
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 800;
        }

        .checkin-time-date {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .checkin-countdown {
            display: block;
            margin-top: 10px;
            color: #526b7a;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.6;
        }

        /*
        |--------------------------------------------------------------------------
        | TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        */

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
        .status-checkin-departed,
        .status-checkin-cancelled {
            background: #fff0f1;
            color: #b02a37;
            border: 1px solid #efc0c5;
        }

        .status-checkin-completed,
        .status-checkin-unavailable {
            background: #f0f2f4;
            color: #68747c;
            border: 1px solid #dfe6eb;
        }

        .checkin-locked-btn,
        .checkin-done-btn {
            min-height: 31px;
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
        .checkin-locked-btn.departed,
        .checkin-locked-btn.cancelled {
            border-color: #efc0c5;
            background: #fff0f1;
            color: #b02a37;
        }

        .checkin-done-btn {
            background: #edf8f2;
            border-color: #bddfc9;
            color: #17643d;
        }

        .checkin-action-note {
            display: block;
            margin-top: 5px;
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

            .statistics {
                grid-template-columns: repeat(2, 1fr);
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

            .flight-details {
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

            .route-box {
                align-items: stretch;
                flex-direction: column;
            }

            .airport.right {
                text-align: left;
            }

            .route-line {
                min-width: 0;
                width: 100%;
            }

            .flight-details,
            .statistics,
            .checkin-time-grid {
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
    | GIỮ NGUYÊN THỐNG KÊ GHẾ VÀ HÀNH KHÁCH
    |--------------------------------------------------------------------------
    */

    $totalSeats = $flight->aircraft->total_seats ?? 0;

    if ($totalSeats <= 0 && $flight->aircraft) {

        $totalSeats =
            ($flight->aircraft->rows ?? 0)
            * ($flight->aircraft->seats_per_row ?? 0);

    }

    $totalPassengers = $tickets
        ->whereIn('ticket_status', ['active', 'used'])
        ->count();

    $checkedPassengers = $tickets
        ->where('ticket_status', 'used')
        ->count();

    $uncheckedPassengers = $tickets
        ->where('ticket_status', 'active')
        ->count();

    $availableSeats = max(
        0,
        $totalSeats - $totalPassengers
    );

    /*
    |--------------------------------------------------------------------------
    | THỜI GIAN HIỆN TẠI
    |--------------------------------------------------------------------------
    */

    $currentTime = now(
        \App\Models\Flight::TIMEZONE
    );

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
    |--------------------------------------------------------------------------
    | TRẠNG THÁI CHECK-IN CỦA CHUYẾN BAY
    |--------------------------------------------------------------------------
    */

    $flightCheckInState = 'upcoming';

    $flightCheckInText = 'Chưa mở check-in';

    $flightCheckInNote =
        'Check-in mở lúc '
        . $checkInOpensAt->format('H:i - d/m/Y');

    $flightCanCheckIn = false;

    if ($flight->status === 'cancelled') {

        $flightCheckInState = 'cancelled';

        $flightCheckInText =
            'Chuyến bay đã hủy';

        $flightCheckInNote =
            'Không thể xác nhận hành khách.';

    } elseif ($flight->status === 'completed') {

        $flightCheckInState = 'completed';

        $flightCheckInText =
            'Chuyến bay hoàn thành';

        $flightCheckInNote =
            'Không thể tiếp tục check-in.';

    } elseif ($currentTime->gte($departureAt)) {

        $flightCheckInState = 'departed';

        $flightCheckInText =
            'Quá giờ bay';

        $flightCheckInNote =
            'Chuyến bay đã đến giờ khởi hành.';

    } elseif ($currentTime->gte($checkInClosesAt)) {

        $flightCheckInState = 'closed';

        $flightCheckInText =
            'Đã đóng check-in';

        $flightCheckInNote =
            'Đã hết thời gian xác nhận hành khách.';

    } elseif ($currentTime->gte($checkInOpensAt)) {

        $flightCheckInState = 'open';

        $flightCheckInText =
            'Đang mở check-in';

        $flightCheckInNote =
            'Nhân viên có thể xác nhận hành khách.';

        $flightCanCheckIn = true;

    }

    /*
    |--------------------------------------------------------------------------
    | LẤY THỜI GIAN CHECK-IN THỰC TẾ TỪ CSDL
    |--------------------------------------------------------------------------
    |
    | Chỉ đọc dữ liệu từ ticket_check_ins.
    | Không sửa ảnh và lịch sử check-in đã lưu.
    |
    */

    $checkedTicketIds = $tickets
        ->where('ticket_status', 'used')
        ->pluck('id')
        ->all();

    $checkInTimes =
        \Illuminate\Support\Facades\DB::table('ticket_check_ins')
            ->whereIn('ticket_id', $checkedTicketIds)
            ->pluck('checked_in_at', 'ticket_id');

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
                    Kiểm tra hành khách theo từng chuyến bay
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
                        Hành khách chuyến bay
                    </h1>

                    <p>

                        Thông tin số lượng hành khách và danh sách hành khách
                        thuộc chuyến {{ $flight->flight_code }}.

                    </p>

                </div>

                <a
                    href="{{ route('nhanvien.flights.index') }}"
                    class="back-btn"
                >
                    ← Quay lại danh sách chuyến bay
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

            {{-- THÔNG TIN CHUYẾN BAY --}}

            <section class="flight-card">

                <div class="flight-top">

                    <div>

                        <div class="flight-code-label">
                            Mã chuyến bay
                        </div>

                        <div class="flight-code">
                            {{ $flight->flight_code }}
                        </div>

                    </div>

                    <span class="flight-status">
                        THÔNG TIN CHUYẾN
                    </span>

                </div>

                {{-- HÀNH TRÌNH --}}

                <div class="route-box">

                    <div class="airport">

                        <div class="airport-code">
                            {{ $flight->departureAirport->code ?? '---' }}
                        </div>

                        <div class="airport-city">
                            {{ $flight->departureAirport->city ?? '---' }}
                        </div>

                    </div>

                    <div class="route-line">

                        <svg viewBox="0 0 24 24">
                            <path d="M2 16l20-5-20-5 3 5-3 5z"/>
                        </svg>

                    </div>

                    <div class="airport right">

                        <div class="airport-code">
                            {{ $flight->arrivalAirport->code ?? '---' }}
                        </div>

                        <div class="airport-city">
                            {{ $flight->arrivalAirport->city ?? '---' }}
                        </div>

                    </div>

                </div>

                {{-- NGÀY GIỜ BAY --}}

                <div class="flight-details">

                    <div class="detail-item">

                        <div class="detail-label">
                            Ngày bay
                        </div>

                        <div class="detail-value">

                            {{ $departureAt->format('d/m/Y') }}

                        </div>

                    </div>

                    <div class="detail-item">

                        <div class="detail-label">
                            Giờ khởi hành
                        </div>

                        <div class="detail-value">

                            {{ $departureAt->format('H:i') }}

                        </div>

                        <div class="detail-note">

                            {{ $departureAt->format('d/m/Y') }}

                        </div>

                    </div>

                    <div class="detail-item">

                        <div class="detail-label">
                            Máy bay
                        </div>

                        <div class="detail-value">

                            {{ $flight->aircraft->code ?? '---' }}

                        </div>

                        <div class="detail-note">

                            {{ $flight->aircraft->name ?? 'Không có thông tin' }}

                        </div>

                    </div>

                    {{-- BỔ SUNG GIỜ ĐẾN --}}

                    <div class="detail-item">

                        <div class="detail-label">
                            Giờ đến dự kiến
                        </div>

                        <div class="detail-value">

                            {{ $arrivalAt->format('H:i') }}

                        </div>

                        <div class="detail-note">

                            {{ $arrivalAt->format('d/m/Y') }}

                        </div>

                    </div>

                    {{-- HẠN ĐẶT VÉ --}}

                    <div class="detail-item">

                        <div class="detail-label">
                            Hạn đặt vé
                        </div>

                        <div class="detail-value">

                            {{ $bookingClosesAt->format('H:i') }}

                        </div>

                        <div class="detail-note">

                            {{ $bookingClosesAt->format('d/m/Y') }}

                        </div>

                    </div>

                    {{-- TRẠNG THÁI CHUYẾN BAY --}}

                    <div class="detail-item">

                        <div class="detail-label">
                            Trạng thái chuyến bay
                        </div>

                        <div class="detail-value">

                            @if($flight->status === 'open')

                                Đang mở

                            @elseif($flight->status === 'closed')

                                Đã đóng

                            @elseif($flight->status === 'cancelled')

                                Đã hủy

                            @elseif($flight->status === 'completed')

                                Hoàn thành

                            @else

                                {{ $flight->status }}

                            @endif

                        </div>

                        <div class="detail-note">

                            Theo trạng thái trong hệ thống

                        </div>

                    </div>

                </div>

                {{-- ======================================== --}}
                {{-- THỜI GIAN CHECK-IN CỦA CHUYẾN BAY --}}
                {{-- ======================================== --}}

                <div
                    class="flight-checkin-box"
                    id="flight-checkin-box"
                    data-flight-status="{{ $flight->status }}"
                    data-departure="{{ $departureAt->getTimestamp() }}"
                    data-checkin-open="{{ $checkInOpensAt->getTimestamp() }}"
                    data-checkin-close="{{ $checkInClosesAt->getTimestamp() }}"
                    data-checkin-open-label="{{ $checkInOpensAt->format('H:i - d/m/Y') }}"
                >

                    <div class="flight-checkin-heading">

                        <h3>
                            Thời gian check-in chuyến bay
                        </h3>

                        <span
                            id="flight-checkin-status"
                            class="badge status-checkin-{{ $flightCheckInState }}"
                        >

                            {{ $flightCheckInText }}

                        </span>

                    </div>

                    <div class="checkin-time-grid">

                        <div class="checkin-time-item">

                            <div class="checkin-time-label">

                                Thời gian mở check-in

                            </div>

                            <div class="checkin-time-value">

                                {{ $checkInOpensAt->format('H:i') }}

                            </div>

                            <div class="checkin-time-date">

                                {{ $checkInOpensAt->format('d/m/Y') }}

                            </div>

                        </div>

                        <div class="checkin-time-item">

                            <div class="checkin-time-label">

                                Thời gian đóng check-in

                            </div>

                            <div class="checkin-time-value">

                                {{ $checkInClosesAt->format('H:i') }}

                            </div>

                            <div class="checkin-time-date">

                                {{ $checkInClosesAt->format('d/m/Y') }}

                            </div>

                        </div>

                    </div>

                    <span
                        class="checkin-countdown"
                        id="flight-checkin-countdown"
                    >

                        {{ $flightCheckInNote }}

                    </span>

                </div>

                {{-- GIỮ NGUYÊN THỐNG KÊ --}}

                <div class="statistics">

                    <div class="stat-card">

                        <div class="stat-label">
                            Sức chứa máy bay
                        </div>

                        <span class="stat-value">
                            {{ $totalSeats }}
                        </span>

                        <span class="stat-unit">
                            hành khách
                        </span>

                    </div>

                    <div class="stat-card">

                        <div class="stat-label">
                            Đã đặt vé
                        </div>

                        <span class="stat-value">
                            {{ $totalPassengers }}
                        </span>

                        <span class="stat-unit">
                            hành khách
                        </span>

                    </div>

                    <div class="stat-card available">

                        <div class="stat-label">
                            Ghế còn trống
                        </div>

                        <span class="stat-value">
                            {{ $availableSeats }}
                        </span>

                        <span class="stat-unit">
                            ghế
                        </span>

                    </div>

                    <div class="stat-card checked">

                        <div class="stat-label">
                            Đã kiểm tra
                        </div>

                        <span class="stat-value">
                            {{ $checkedPassengers }}
                        </span>

                        <span class="stat-unit">
                            hành khách
                        </span>

                    </div>

                    <div class="stat-card unchecked">

                        <div class="stat-label">
                            Chưa kiểm tra
                        </div>

                        <span class="stat-value">
                            {{ $uncheckedPassengers }}
                        </span>

                        <span class="stat-unit">
                            hành khách
                        </span>

                    </div>

                </div>

            </section>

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

            {{-- ======================================== --}}
            {{-- DANH SÁCH HÀNH KHÁCH --}}
            {{-- ======================================== --}}

            <section class="panel">

                <div class="panel-header">

                    <div>

                        <h3>
                            Danh sách hành khách
                        </h3>

                        <p>

                            Theo dõi ghế, thời gian đặt vé, thời gian
                            check-in và trạng thái kiểm tra của từng
                            hành khách trên chuyến bay.

                        </p>

                    </div>

                    <span class="count-box">

                        {{ $totalPassengers }} hành khách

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
                                    <th>Ghế</th>
                                    <th>Hạng</th>
                                    <th>Hành lý ký gửi</th>
                                    <th>Phí hành lý</th>
                                    <th>Trạng thái</th>
                                    <th>Thời gian check-in</th>
                                    <th>Thao tác</th>

                                </tr>

                            </thead>

                            <tbody>

                            @foreach($tickets as $ticket)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | ĐIỀU KIỆN CHECK-IN CỦA TỪNG VÉ
                                    |--------------------------------------------------------------------------
                                    */

                                    $checkInEligible =
                                        $ticket->ticket_status === 'active'
                                        && $ticket->booking !== null
                                        && $ticket->booking->payment_status === 'paid'
                                        && $ticket->booking->booking_status === 'confirmed'
                                        && (string) $ticket->flight_id === (string) $flight->id;

                                    $canCheckIn =
                                        $checkInEligible
                                        && $flightCanCheckIn;

                                    $ticketCheckInState =
                                        'unavailable';

                                    $ticketCheckInText =
                                        'Không đủ điều kiện';

                                    $ticketActionNote =
                                        'Vé chưa đủ điều kiện check-in.';

                                    if ($checkInEligible) {

                                        $ticketCheckInState =
                                            $flightCheckInState;

                                        $ticketCheckInText =
                                            $flightCheckInState === 'open'
                                                ? 'Chưa check-in'
                                                : $flightCheckInText;

                                        $ticketActionNote =
                                            $flightCheckInNote;

                                    }

                                    /*
                                     * Thời gian xác nhận thực tế.
                                     */

                                    $checkedInAt =
                                        $checkInTimes->get($ticket->id);

                                @endphp

                                <tr
                                    data-checkin-row
                                    data-checkin-eligible="{{ $checkInEligible ? '1' : '0' }}"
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

                                    </td>

                                    {{-- CCCD / HỘ CHIẾU --}}

                                    <td>

                                        {{ $ticket->identity_number ?? '---' }}

                                    </td>

                                    {{-- GHẾ --}}

                                    <td>

                                        <span class="seat-number">

                                            {{ $ticket->flightSeat->seat_number ?? '---' }}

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

                                    {{-- TRẠNG THÁI VÉ --}}

                                    <td>

                                        @if($ticket->ticket_status === 'used')

                                            <span class="badge status-used">

                                                Đã check-in

                                            </span>

                                        @elseif($ticket->ticket_status === 'active')

                                            <span
                                                class="badge status-checkin-{{ $ticketCheckInState }}"
                                                data-ticket-checkin-status
                                            >

                                                {{ $ticketCheckInText }}

                                            </span>

                                        @elseif($ticket->ticket_status === 'cancelled')

                                            <span class="badge status-checkin-cancelled">

                                                Đã hủy

                                            </span>

                                        @else

                                            <span class="badge status-other">

                                                {{ $ticket->ticket_status }}

                                            </span>

                                        @endif

                                    </td>

                                    {{-- ================================== --}}
                                    {{-- THỜI GIAN CHECK-IN THỰC TẾ --}}
                                    {{-- ================================== --}}

                                    <td>

                                        @if($ticket->ticket_status === 'used')

                                            @if($checkedInAt)

                                                @php

                                                    $actualCheckInTime =
                                                        \Carbon\Carbon::parse(
                                                            $checkedInAt,
                                                            config('app.timezone')
                                                        )->timezone(
                                                            'Asia/Ho_Chi_Minh'
                                                        );

                                                @endphp

                                                <span class="checkin-actual-date">

                                                    {{ $actualCheckInTime->format('d/m/Y') }}

                                                </span>

                                                <span class="checkin-actual-time">

                                                    {{ $actualCheckInTime->format('H:i:s') }}

                                                </span>

                                            @else

                                                <span class="checkin-unavailable">

                                                    Chưa có dữ liệu

                                                </span>

                                            @endif

                                        @else

                                            <span class="checkin-unavailable">

                                                ---

                                            </span>

                                        @endif

                                    </td>

                                    {{-- ================================== --}}
                                    {{-- THAO TÁC CHECK-IN --}}
                                    {{-- ================================== --}}

                                    <td>

                                        @if($ticket->ticket_status === 'active')

                                            @if($checkInEligible)

                                                {{-- GIỮ NGUYÊN ROUTE XÁC THỰC --}}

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

                                                    Kiểm tra hành khách

                                                </a>

                                            @endif

                                            <button
                                                type="button"
                                                class="checkin-locked-btn {{ $ticketCheckInState }}"
                                                data-checkin-locked
                                                disabled
                                                @if($canCheckIn)
                                                    hidden
                                                @endif
                                            >

                                                {{ $ticketCheckInText }}

                                            </button>

                                            <span
                                                class="checkin-action-note"
                                                data-checkin-note
                                            >

                                                {{ $ticketActionNote }}

                                            </span>

                                        @elseif($ticket->ticket_status === 'used')

                                            <button
                                                type="button"
                                                class="checkin-done-btn"
                                                disabled
                                            >

                                                Đã check-in

                                            </button>

                                        @else

                                            ---

                                        @endif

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
                                <circle cx="9" cy="8" r="4"/>
                                <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                            </svg>

                        </div>

                        <h3>

                            Chưa có hành khách

                        </h3>

                        <p>

                            Chưa có hành khách đã thanh toán
                            trên chuyến bay này.

                        </p>

                    </div>

                @endif

            </section>

            <div class="bottom-back">

                <a href="{{ route('nhanvien.flights.index') }}">

                    ← Quay lại danh sách chuyến bay

                </a>

            </div>

            <footer class="footer">

                <span>

                    Vietjet Airport Operations

                </span>

                <span>

                    Hành khách chuyến {{ $flight->flight_code }}

                </span>

            </footer>

        </div>

    </main>

</div>

{{-- =================================================== --}}
{{-- ĐỒNG HỒ VÀ TRẠNG THÁI CHECK-IN THỜI GIAN THỰC --}}
{{-- =================================================== --}}

<script>

    (function () {

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN MÁY CHỦ LARAVEL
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
        | ĐỌC THỜI GIAN CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        const flightCheckInBox =
            document.getElementById(
                'flight-checkin-box'
            );

        function getFlightCheckInTimes() {

            if (!flightCheckInBox) {

                return null;

            }

            const departureAt =
                Number(
                    flightCheckInBox.dataset.departure
                ) * 1000;

            const opensAt =
                Number(
                    flightCheckInBox.dataset.checkinOpen
                ) * 1000;

            const closesAt =
                Number(
                    flightCheckInBox.dataset.checkinClose
                ) * 1000;

            if (
                !Number.isFinite(departureAt)
                || !Number.isFinite(opensAt)
                || !Number.isFinite(closesAt)
                || opensAt <= 0
                || closesAt <= opensAt
                || departureAt <= closesAt
            ) {

                return null;

            }

            return {

                departureAt: departureAt,

                opensAt: opensAt,

                closesAt: closesAt,

                flightStatus:
                    flightCheckInBox.dataset.flightStatus

            };

        }

        /*
        |--------------------------------------------------------------------------
        | ĐỊNH DẠNG THỜI GIAN ĐẾM NGƯỢC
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

            return parts.length > 0
                ? parts.join(' ')
                : '0 giây';

        }

        /*
        |--------------------------------------------------------------------------
        | XÁC ĐỊNH TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        */

        function getCheckInState() {

            const times =
                getFlightCheckInTimes();

            const now =
                currentServerTime();

            if (!times) {

                return {

                    state: 'unavailable',

                    flightText: 'Không có dữ liệu',

                    ticketText: 'Không đủ điều kiện',

                    note: 'Không xác định được thời gian check-in.',

                    canCheckIn: false

                };

            }

            /*
             * CHUYẾN BAY ĐÃ HỦY
             */

            if (times.flightStatus === 'cancelled') {

                return {

                    state: 'cancelled',

                    flightText: 'Chuyến bay đã hủy',

                    ticketText: 'Chuyến bay đã hủy',

                    note: 'Không thể xác nhận hành khách.',

                    canCheckIn: false

                };

            }

            /*
             * CHUYẾN BAY HOÀN THÀNH
             */

            if (times.flightStatus === 'completed') {

                return {

                    state: 'completed',

                    flightText: 'Chuyến bay hoàn thành',

                    ticketText: 'Chuyến bay hoàn thành',

                    note: 'Không thể tiếp tục check-in.',

                    canCheckIn: false

                };

            }

            /*
             * ĐÃ ĐẾN GIỜ KHỞI HÀNH
             */

            if (now >= times.departureAt) {

                return {

                    state: 'departed',

                    flightText: 'Quá giờ bay',

                    ticketText: 'Quá giờ bay',

                    note: 'Chuyến bay đã đến giờ khởi hành.',

                    canCheckIn: false

                };

            }

            /*
             * ĐÃ HẾT THỜI GIAN CHECK-IN
             */

            if (now >= times.closesAt) {

                return {

                    state: 'closed',

                    flightText: 'Đã đóng check-in',

                    ticketText: 'Quá hạn check-in',

                    note: 'Đã hết thời gian xác nhận hành khách.',

                    canCheckIn: false

                };

            }

            /*
             * ĐANG TRONG THỜI GIAN CHECK-IN
             */

            if (now >= times.opensAt) {

                return {

                    state: 'open',

                    flightText: 'Đang mở check-in',

                    ticketText: 'Chưa check-in',

                    note:
                        'Còn '
                        + formatRemainingTime(
                            times.closesAt - now
                        )
                        + ' đóng check-in',

                    canCheckIn: true

                };

            }

            /*
             * CHƯA ĐẾN GIỜ MỞ CHECK-IN
             */

            return {

                state: 'upcoming',

                flightText: 'Chưa mở check-in',

                ticketText: 'Chưa mở check-in',

                note:
                    'Còn '
                    + formatRemainingTime(
                        times.opensAt - now
                    )
                    + ' mở check-in',

                canCheckIn: false

            };

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI CHUYẾN BAY
        |--------------------------------------------------------------------------
        */

        function updateFlightCheckInStatus(
            result
        ) {

            const statusElement =
                document.getElementById(
                    'flight-checkin-status'
                );

            const countdownElement =
                document.getElementById(
                    'flight-checkin-countdown'
                );

            if (statusElement) {

                statusElement.className =
                    'badge status-checkin-'
                    + result.state;

                statusElement.textContent =
                    result.flightText;

            }

            if (countdownElement) {

                countdownElement.textContent =
                    result.note;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI TỪNG HÀNH KHÁCH
        |--------------------------------------------------------------------------
        */

        function updatePassengerCheckInStatus(
            result
        ) {

            document.querySelectorAll(
                '[data-checkin-row]'
            ).forEach(function (row) {

                /*
                 * Không cập nhật lại những vé
                 * đã check-in hoặc không hợp lệ.
                 */

                if (
                    row.dataset.checkinEligible !== '1'
                ) {

                    return;

                }

                const status =
                    row.querySelector(
                        '[data-ticket-checkin-status]'
                    );

                const checkInLink =
                    row.querySelector(
                        '[data-checkin-link]'
                    );

                const lockedButton =
                    row.querySelector(
                        '[data-checkin-locked]'
                    );

                const note =
                    row.querySelector(
                        '[data-checkin-note]'
                    );

                /*
                 * Cập nhật trạng thái trong bảng.
                 */

                if (status) {

                    status.className =
                        'badge status-checkin-'
                        + result.state;

                    status.textContent =
                        result.ticketText;

                }

                /*
                 * Chỉ mở nút trong thời gian hợp lệ.
                 */

                if (checkInLink) {

                    checkInLink.hidden =
                        !result.canCheckIn;

                }

                /*
                 * Khóa nút khi chưa mở hoặc quá hạn.
                 */

                if (lockedButton) {

                    lockedButton.hidden =
                        result.canCheckIn;

                    lockedButton.className =
                        'checkin-locked-btn '
                        + result.state;

                    lockedButton.textContent =
                        result.ticketText;

                    lockedButton.disabled = true;

                }

                /*
                 * Hiển thị ghi chú bên dưới nút.
                 */

                if (note) {

                    note.textContent =
                        result.note;

                }

            });

        }

        /*
        |--------------------------------------------------------------------------
        | KIỂM TRA LẠI TRƯỚC KHI NHẤN NÚT CHECK-IN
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

                    const result =
                        getCheckInState();

                    if (
                        !row
                        || row.dataset.checkinEligible !== '1'
                        || !result.canCheckIn
                    ) {

                        event.preventDefault();

                        updateAllTimeStatuses();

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

            const result =
                getCheckInState();

            updateFlightCheckInStatus(
                result
            );

            updatePassengerCheckInStatus(
                result
            );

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