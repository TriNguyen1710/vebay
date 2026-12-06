<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tra cứu vé - Nhân viên</title>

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

        button, input {
            font-family: inherit;
        }

        /* LAYOUT */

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

        /* SIDEBAR BOTTOM */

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

        /* TOPBAR */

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

        /* CONTENT */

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
            max-width: 720px;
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

        /* SEARCH */

        .search-card {
            margin-bottom: 16px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 65, 0.04);
        }

        .search-header {
            margin-bottom: 14px;
        }

        .search-header h3 {
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 13px;
        }

        .search-header p {
            color: var(--muted);
            font-size: 9px;
        }

        .search-form {
            display: flex;
            gap: 9px;
        }

        .search-input-wrap {
            position: relative;
            flex: 1;
        }

        .search-icon {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 16px;
            height: 16px;
            transform: translateY(-50%);
            color: #87949d;
        }

        .search-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }

        .search-form input {
            width: 100%;
            height: 43px;
            padding: 0 13px 0 40px;
            border: 1px solid #d5dee5;
            border-radius: 6px;
            background: white;
            color: #394b58;
            font-size: 10px;
        }

        .search-form input:focus {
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

        .summary {
            margin-bottom: 16px;
            padding: 12px 15px;
            border: 1px solid #d4e3ed;
            border-left: 4px solid var(--primary);
            border-radius: 6px;
            background: var(--primary-light);
            color: #526b7a;
            font-size: 10px;
        }

        .summary strong {
            color: var(--primary);
            font-size: 12px;
        }

        /* TABLE PANEL */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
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
            min-width: 1680px;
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
            white-space: nowrap;
            text-transform: uppercase;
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

        /* TICKET INFO */

        .ticket-code {
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .booking-code {
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .passenger-name {
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .passenger-phone {
            color: var(--muted);
            font-size: 8px;
        }

        .flight-code {
            color: var(--primary);
            font-weight: 800;
        }

        .route-code {
            display: block;
            margin-bottom: 3px;
            color: var(--primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .route-city {
            color: var(--muted);
            font-size: 8px;
            white-space: nowrap;
        }

        .flight-date {
            color: #435461;
            font-weight: 700;
            white-space: nowrap;
        }

        .flight-time {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 8px;
        }

        .check-in-time {
            min-width: 145px;
            color: #17643d;
            font-weight: 700;
            white-space: nowrap;
        }

        .check-in-unavailable {
            color: var(--muted);
            font-size: 8px;
            font-weight: normal;
            white-space: nowrap;
        }

        .seat-number {
            min-width: 31px;
            padding: 5px 7px;
            display: inline-flex;
            justify-content: center;
            border: 1px solid #cedde7;
            border-radius: 4px;
            background: #f7fafc;
            color: var(--primary);
            font-weight: 800;
        }

        .price {
            color: #364c59;
            font-weight: 700;
            white-space: nowrap;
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

        .status-cancelled {
            background: #fff0f1;
            color: #b02a37;
        }

        .status-pending {
            background: #f0f2f4;
            color: #68747c;
        }

        /* ACTIONS */

        .confirm-btn,
        .done-btn {
            min-height: 38px;
            padding: 0 18px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .confirm-btn {
            border: none;
            background: var(--success);
            color: white;
            cursor: pointer;
        }

        .confirm-btn:hover {
            background: #157347;
        }

        .done-btn {
            border: 1px solid #bddfc9;
            background: #edf8f2;
            color: #17643d;
        }

        /* EMPTY */

        .empty {
            padding: 52px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon svg {
            width: 23px;
            height: 23px;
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

        /* RESPONSIVE */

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

            .search-form {
                flex-direction: column;
            }

            .search-btn,
            .reset-btn {
                width: 100%;
            }

            .panel-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .menu {
                grid-template-columns: 1fr;
            }
        }

        /* BỘ LỌC TRA CỨU VÉ */

        .search-form.ticket-filter-form {
            display: block;
        }

        .ticket-filter-grid {
            display: grid;
            grid-template-columns: 2fr 1.1fr 1.2fr 1.5fr 1fr;
            gap: 14px;
            align-items: end;
        }

        .ticket-filter-field {
            min-width: 0;
        }

        .ticket-filter-field label {
            display: block;
            margin-bottom: 7px;
            color: #465763;
            font-size: 10px;
            font-weight: bold;
        }

        .ticket-filter-field select,
        .ticket-filter-field input[type="date"] {
            width: 100%;
            height: 43px;
            padding: 0 11px;
            border: 1px solid #d5dee5;
            border-radius: 6px;
            background: white;
            color: #394b58;
            font-family: inherit;
            font-size: 10px;
        }

        .ticket-filter-field select:focus,
        .ticket-filter-field input[type="date"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 59, 112, 0.06);
        }

        .ticket-filter-actions {
            display: flex;
            gap: 9px;
            margin-top: 16px;
        }

        .confirmation-panel {
            margin-bottom: 20px;
        }

        .confirmation-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 24px;
        }

        @media (max-width: 1200px) {
            .ticket-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .ticket-filter-grid {
                grid-template-columns: 1fr;
            }

            .ticket-filter-actions {
                flex-direction: column;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | BỔ SUNG ĐỒNG HỒ THỜI GIAN THỰC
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
        | TRẠNG THÁI CHECK-IN THEO THỜI GIAN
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
            font-weight: 700;
        }

        .checkin-locked-btn {
            min-height: 38px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: 1px solid #d5dee5;
            background: #eef1f4;
            color: #74818c;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
            cursor: not-allowed;
        }

        .checkin-locked-btn.closed,
        .checkin-locked-btn.departed {
            border-color: #efc0c5;
            background: #fff0f1;
            color: #b02a37;
        }

        .checkin-locked-btn.upcoming {
            border-color: #ead58e;
            background: #fff8df;
            color: #7a6000;
        }

        .checkin-action-note {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 8px;
            line-height: 1.5;
            white-space: nowrap;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 700px) {
            .time-rule {
                width: 100%;
                margin-left: 0;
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

    $today = $currentTime->toDateString();

    /*
    |--------------------------------------------------------------------------
    | NGÀY BAY MẶC ĐỊNH LÀ NGÀY HIỆN TẠI
    |--------------------------------------------------------------------------
    |
    | Khi nhân viên mở trang:
    | Chỉ hiển thị vé có ngày bay hôm nay.
    |
    | Nhân viên vẫn có thể chọn ngày khác
    | hoặc xóa ngày để tìm kiếm toàn bộ vé.
    |
    */

    $selectedFlightDate = request(
        'flight_date',
        $flightDate ?? $today
    );

    $selectedFlightDate = is_string($selectedFlightDate)
        ? trim($selectedFlightDate)
        : '';

    /*
     * GIỮ NGUYÊN BỘ LỌC TRẠNG THÁI VÉ.
     */

    $selectedTicketStatus = request('ticket_status', '');

    $selectedTicketStatus = in_array(
        $selectedTicketStatus,
        ['active', 'used'],
        true
    )
        ? $selectedTicketStatus
        : '';

    /*
     * GIỮ NGUYÊN BỘ LỌC CHUYẾN BAY.
     */

    $selectedFlightId = request('flight_id', '');

    $selectedFlightId = is_string($selectedFlightId)
        ? trim($selectedFlightId)
        : '';

    /*
     * GIỮ NGUYÊN BỘ LỌC HẠNG GHẾ.
     */

    $selectedSeatClass = request('seat_class', '');

    $selectedSeatClass = in_array(
        $selectedSeatClass,
        ['economy', 'vip'],
        true
    )
        ? $selectedSeatClass
        : '';

    /*
     * GIỮ NGUYÊN DANH SÁCH CHUYẾN BAY.
     */

    $flightFilterOptions = \App\Models\Flight::with([
        'departureAirport',
        'arrivalAirport',
    ])
        ->orderByDesc('flight_date')
        ->orderBy('departure_time')
        ->get();

    /*
     * GIỮ NGUYÊN LOGIC KẾT HỢP BỘ LỌC.
     */

    $filteredTickets = $tickets->filter(function ($ticket) use (
        $selectedFlightDate,
        $selectedTicketStatus,
        $selectedFlightId,
        $selectedSeatClass
    ) {

        if (
            $selectedFlightDate !== '' &&
            (
                !$ticket->flight ||
                \Carbon\Carbon::parse(
                    $ticket->flight->flight_date
                )->format('Y-m-d') !== $selectedFlightDate
            )
        ) {
            return false;
        }

        if (
            $selectedTicketStatus !== '' &&
            $ticket->ticket_status !== $selectedTicketStatus
        ) {
            return false;
        }

        if (
            $selectedFlightId !== '' &&
            (string) $ticket->flight_id !== $selectedFlightId
        ) {
            return false;
        }

        if (
            $selectedSeatClass !== '' &&
            $ticket->seat_class !== $selectedSeatClass
        ) {
            return false;
        }

        return true;

    })->values();

    /*
     * GIỮ NGUYÊN HAI NHÓM VÉ.
     */

    $unconfirmedTickets = $filteredTickets
        ->where('ticket_status', 'active')
        ->values();

    $confirmedTickets = $filteredTickets
        ->where('ticket_status', 'used')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | GIỮ NGUYÊN TRUY VẤN THỜI GIAN CHECK-IN
    |--------------------------------------------------------------------------
    |
    | Lấy dữ liệu thực tế từ bảng ticket_check_ins.
    | Không sửa dữ liệu check-in.
    | Không thay đổi ảnh xác thực.
    |
    */

    $checkInTimes = \Illuminate\Support\Facades\DB::table('ticket_check_ins')
        ->whereIn('ticket_id', $confirmedTickets->pluck('id')->all())
        ->pluck('checked_in_at', 'ticket_id');

@endphp

<div class="employee-layout">

    {{-- ============================================= --}}
    {{-- SIDEBAR --}}
    {{-- ============================================= --}}

    <aside class="sidebar">

        <a
            href="{{ route('nhanvien.trang-chu') }}"
            class="logo"
        >
            Viet<span>Jet</span>
        </a>

        <div class="employee-label">
            Khu vực nhân viên sân bay
        </div>

        <div class="menu-title">
            NGHIỆP VỤ
        </div>

        <nav class="menu">

            {{-- TỔNG QUAN --}}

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

            {{-- TRA CỨU VÉ --}}

            <a
                href="{{ route('nhanvien.tickets.index') }}"
                class="menu-link active"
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

            {{-- HÀNH KHÁCH --}}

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

            {{-- FLIGHT --}}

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

            {{-- THÔNG TIN CÁ NHÂN --}}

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

            {{-- THỐNG KÊ VÉ --}}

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

            {{-- FACE --}}

        </nav>

        {{-- EMPLOYEE INFO --}}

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

    {{-- ============================================= --}}
    {{-- MAIN --}}
    {{-- ============================================= --}}

    <main class="main">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <h2>
                </h2>

                <p>

                    Tra cứu và xác nhận thông tin vé hành khách

                </p>

            </div>

            {{-- ============================================= --}}
            {{-- GIỮ NGUYÊN ĐỒNG BỘ THÔNG BÁO NHÂN VIÊN --}}
            {{-- ============================================= --}}

            <div
                data-vj-staff-notice-layout="1"
                style="
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;
                    gap: 12px;
                    flex-shrink: 0;
                "
            >

                <span class="employee-badge">

                    NHÂN VIÊN

                </span>

                @include('nhanvien.partials.notifications')

            </div>

        </header>

        <div class="content">

            {{-- ============================================= --}}
            {{-- PAGE HEADING --}}
            {{-- ============================================= --}}

            <div class="page-heading">

                <div>

                    <h1>

                        Tra cứu vé

                    </h1>

                    <p>

                        Danh sách các vé đã thanh toán.
                        Có thể tìm kiếm bằng mã vé,
                        mã đặt vé, tên hành khách hoặc CCCD / Hộ chiếu.

                    </p>

                </div>

                <a
                    href="{{ route('nhanvien.trang-chu') }}"
                    class="back-btn"
                >

                    ← Quay lại trang nhân viên

                </a>

            </div>

            {{-- ============================================= --}}
            {{-- THỜI GIAN HIỆN TẠI --}}
            {{-- ============================================= --}}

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

            {{-- ============================================= --}}
            {{-- ALERT --}}
            {{-- ============================================= --}}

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

            {{-- ============================================= --}}
            {{-- SEARCH --}}
            {{-- ============================================= --}}

            <section class="search-card">

                <div class="search-header">

                    <h3>

                        Tìm kiếm và lọc vé

                    </h3>

                    <p>

                        Kết hợp từ khóa, ngày bay, trạng thái xác nhận,
                        chuyến bay và hạng ghế để lọc danh sách vé.

                        Mặc định hiển thị vé có ngày bay hôm nay.

                    </p>

                </div>

                <form
                    id="ticket-filter-form"
                    action="{{ route('nhanvien.tickets.search') }}"
                    method="GET"
                    class="search-form ticket-filter-form"
                >

                    <div class="ticket-filter-grid">

                        {{-- TÌM KIẾM --}}

                        <div class="ticket-filter-field">

                            <label for="keyword">

                                Tìm kiếm

                            </label>

                            <div class="search-input-wrap">

                                <span class="search-icon">

                                    <svg viewBox="0 0 24 24">

                                        <circle cx="11" cy="11" r="7"/>

                                        <path d="M20 20l-4-4"/>

                                    </svg>

                                </span>

                                <input
                                    type="text"
                                    id="keyword"
                                    name="keyword"
                                    value="{{ $keyword ?? '' }}"
                                    placeholder="Mã vé, mã đặt vé, tên hoặc CCCD..."
                                >

                            </div>

                        </div>

                        {{-- NGÀY BAY --}}

                        <div class="ticket-filter-field">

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

                        {{-- TRẠNG THÁI CHECK-IN --}}

                        <div class="ticket-filter-field">

                            <label for="ticket_status">

                                Trạng thái Check-in

                            </label>

                            <select
                                id="ticket_status"
                                name="ticket_status"
                            >

                                <option value="">

                                    Tất cả

                                </option>

                                <option
                                    value="active"
                                    {{ $selectedTicketStatus === 'active' ? 'selected' : '' }}
                                >

                                    Chưa check-in

                                </option>

                                <option
                                    value="used"
                                    {{ $selectedTicketStatus === 'used' ? 'selected' : '' }}
                                >

                                    Đã check-in

                                </option>

                            </select>

                        </div>

                        {{-- CHUYẾN BAY --}}

                        <div class="ticket-filter-field">

                            <label for="flight_id">

                                Chuyến bay

                            </label>

                            <select
                                id="flight_id"
                                name="flight_id"
                            >

                                <option value="">

                                    Tất cả chuyến bay

                                </option>

                                @foreach($flightFilterOptions as $flightOption)

                                    <option
                                        value="{{ $flightOption->id }}"
                                        {{ $selectedFlightId === (string) $flightOption->id ? 'selected' : '' }}
                                    >

                                        {{ $flightOption->flight_code }}

                                        - {{ $flightOption->departureAirport->city ?? '---' }}

                                        → {{ $flightOption->arrivalAirport->city ?? '---' }}

                                        ({{ \Carbon\Carbon::parse($flightOption->flight_date)->format('d/m/Y') }})

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- HẠNG GHẾ --}}

                        <div class="ticket-filter-field">

                            <label for="seat_class">

                                Hạng ghế

                            </label>

                            <select
                                id="seat_class"
                                name="seat_class"
                            >

                                <option value="">

                                    Tất cả

                                </option>

                                <option
                                    value="economy"
                                    {{ $selectedSeatClass === 'economy' ? 'selected' : '' }}
                                >

                                    Phổ thông

                                </option>

                                <option
                                    value="vip"
                                    {{ $selectedSeatClass === 'vip' ? 'selected' : '' }}
                                >

                                    VIP

                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="ticket-filter-actions">

                        <button
                            type="submit"
                            class="search-btn"
                        >

                            Tìm / Lọc

                        </button>

                        {{-- CHỌN NGÀY HÔM NAY --}}

                        <button
                            type="button"
                            class="reset-btn"
                            id="filter-today-button"
                            style="cursor:pointer;"
                        >

                            Hôm nay

                        </button>

                        {{-- HIỂN THỊ TẤT CẢ NGÀY --}}

                        <a
                            href="{{ route('nhanvien.tickets.search', ['flight_date' => '']) }}"
                            class="reset-btn"
                        >

                            Tất cả ngày

                        </a>

                        <a
                            href="{{ route('nhanvien.tickets.index') }}"
                            class="reset-btn"
                        >

                            Đặt lại bộ lọc

                        </a>

                    </div>

                </form>

            </section>

            {{-- ============================================= --}}
            {{-- SUMMARY --}}
            {{-- ============================================= --}}

            <div class="summary confirmation-summary">

                <span>

                    Ngày bay:

                    <strong>

                        @if($selectedFlightDate !== '')

                            {{ \Carbon\Carbon::parse($selectedFlightDate)->format('d/m/Y') }}

                        @else

                            Tất cả ngày

                        @endif

                    </strong>

                </span>

                <span>

                    Tổng số vé đang hiển thị:

                    <strong>

                        {{ $filteredTickets->count() }}

                    </strong>

                </span>

                <span>

                    Chưa xác nhận:

                    <strong>

                        {{ $unconfirmedTickets->count() }}

                    </strong>

                </span>

                <span>

                    Đã xác nhận:

                    <strong>

                        {{ $confirmedTickets->count() }}

                    </strong>

                </span>

            </div>

            {{-- ============================================= --}}
            {{-- TABLE --}}
            {{-- ============================================= --}}

            @foreach([
                [
                    'title' => 'Vé chưa xác nhận',
                    'tickets' => $unconfirmedTickets,
                    'empty' => 'Không có vé chưa xác nhận phù hợp',
                ],
                [
                    'title' => 'Vé đã xác nhận',
                    'tickets' => $confirmedTickets,
                    'empty' => 'Không có vé đã xác nhận phù hợp',
                ],
            ] as $ticketSection)

                @php

                    $tableTickets = $ticketSection['tickets'];

                @endphp

                <section class="panel confirmation-panel">

                    <div class="panel-header">

                        <div>

                            <h3>

                                {{ $ticketSection['title'] }}

                            </h3>

                            <p>

                                Chỉ hiển thị các vé thuộc
                                đơn đặt vé đã thanh toán.

                            </p>

                        </div>

                        <span class="count-box">

                            {{ $tableTickets->count() }} vé

                        </span>

                    </div>

                    @if($tableTickets->count() > 0)

                        <div class="table-wrapper">

                            <table>

                                <thead>

                                    <tr>

                                        <th>STT</th>
                                        <th>Mã vé</th>
                                        <th>Thời gian đặt vé</th>
                                        <th>Hành khách</th>
                                        <th>CCCD / Hộ chiếu</th>
                                        <th>Chuyến bay</th>
                                        <th>Hành trình</th>
                                        <th>Ngày bay</th>
                                        <th>Ghế</th>
                                        <th>Hạng</th>
                                        <th>Giá vé</th>
                                        <th>Hành lý ký gửi</th>
                                        <th>Phí hành lý</th>
                                        <th>Trạng thái</th>
                                        <th>Thời gian check-in</th>
                                        <th>Thao tác</th>

                                    </tr>

                                </thead>

                                <tbody>

                                @foreach($tableTickets as $ticket)

                                    @php

                                        /*
                                        |--------------------------------------------------------------------------
                                        | TÍNH THỜI GIAN CHECK-IN CHO TỪNG VÉ
                                        |--------------------------------------------------------------------------
                                        */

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

                                        /*
                                         * Chỉ vé đã thanh toán, đã xác nhận
                                         * và đang có hiệu lực mới được check-in.
                                         */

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

                                        /*
                                         * Đã check-in.
                                         */

                                        if ($ticket->ticket_status === 'used') {

                                            $checkInState = 'completed';

                                            $checkInText = 'Đã check-in';

                                            $checkInActionText = 'Đã check-in';

                                            $checkInActionNote =
                                                'Hành khách đã được xác nhận.';

                                        /*
                                         * Vé đã hủy.
                                         */

                                        } elseif (
                                            $ticket->ticket_status === 'cancelled'
                                        ) {

                                            $checkInState = 'cancelled';

                                            $checkInText = 'Đã hủy';

                                            $checkInActionText = 'Vé đã hủy';

                                            $checkInActionNote =
                                                'Không thể xác nhận vé đã hủy.';

                                        /*
                                         * Vé đủ điều kiện.
                                         */

                                        } elseif ($checkInEligible) {

                                            if (
                                                $currentTime->gte($departureAt)
                                            ) {

                                                $checkInState = 'departed';

                                                $checkInText = 'Quá giờ bay';

                                                $checkInActionText =
                                                    'Quá giờ bay';

                                                $checkInActionNote =
                                                    'Chuyến bay đã đến giờ khởi hành.';

                                            } elseif (
                                                $currentTime->gte($checkInClosesAt)
                                            ) {

                                                $checkInState = 'closed';

                                                $checkInText = 'Quá hạn check-in';

                                                $checkInActionText =
                                                    'Quá hạn check-in';

                                                $checkInActionNote =
                                                    'Đã hết thời gian xác nhận.';

                                            } elseif (
                                                $currentTime->gte($checkInOpensAt)
                                            ) {

                                                $checkInState = 'open';

                                                $checkInText = 'Chưa check-in';

                                                $checkInActionText = 'Check-in';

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
                                                    . $checkInOpensAt->format('H:i - d/m/Y');

                                            }

                                        }

                                        /*
                                         * Xác định màu trạng thái.
                                         */

                                        $checkInBadgeClass = match ($checkInState) {
                                            'completed' => 'status-used',
                                            'cancelled' => 'status-cancelled',
                                            'open' => 'status-checkin-open',
                                            'upcoming' => 'status-checkin-upcoming',
                                            'closed' => 'status-checkin-closed',
                                            'departed' => 'status-checkin-departed',
                                            default => 'status-checkin-unavailable',
                                        };

                                    @endphp

                                    <tr
                                        data-checkin-row
                                        data-checkin-eligible="{{ $checkInEligible ? '1' : '0' }}"
                                        data-checkin-open="{{ $checkInOpensAt?->getTimestamp() ?? '' }}"
                                        data-checkin-close="{{ $checkInClosesAt?->getTimestamp() ?? '' }}"
                                        data-checkin-departure="{{ $departureAt?->getTimestamp() ?? '' }}"
                                        data-checkin-open-label="{{ $checkInOpensAt?->format('H:i - d/m/Y') ?? '' }}"
                                    >

                                        {{-- STT --}}

                                        <td>

                                            {{ $loop->iteration }}

                                        </td>

                                        {{-- TICKET CODE --}}

                                        <td>

                                            <div class="ticket-code">

                                                {{ $ticket->ticket_code }}

                                            </div>

                                            <div class="booking-code">

                                                Mã đặt:

                                                {{ $ticket->booking->booking_code ?? '---' }}

                                            </div>

                                        </td>
                                        {{-- THỜI GIAN ĐẶT VÉ --}}

<td>

    @if($ticket->booking && $ticket->booking->created_at)

        <span class="flight-date">

            {{ $ticket->booking->created_at
                ->copy()
                ->timezone('Asia/Ho_Chi_Minh')
                ->format('d/m/Y') }}

        </span>

        <span class="flight-time">

            {{ $ticket->booking->created_at
                ->copy()
                ->timezone('Asia/Ho_Chi_Minh')
                ->format('H:i:s') }}

        </span>

    @else

        ---

    @endif

</td>

                                        {{-- PASSENGER --}}

                                        <td>

                                            <div class="passenger-name">

                                                {{ $ticket->passenger_name }}

                                            </div>

                                            @if($ticket->phone)

                                                <div class="passenger-phone">

                                                    {{ $ticket->phone }}

                                                </div>

                                            @endif

                                        </td>

                                        {{-- IDENTITY --}}

                                        <td>

                                            {{ $ticket->identity_number ?? '---' }}

                                        </td>

                                        {{-- FLIGHT --}}

                                        <td>

                                            <span class="flight-code">

                                                {{ $ticket->flight->flight_code ?? '---' }}

                                            </span>

                                        </td>

                                        {{-- ROUTE --}}

                                        <td>

                                            <span class="route-code">

                                                {{ $ticket->flight->departureAirport->code ?? '---' }}

                                                →

                                                {{ $ticket->flight->arrivalAirport->code ?? '---' }}

                                            </span>

                                            <span class="route-city">

                                                {{ $ticket->flight->departureAirport->city ?? '---' }}

                                                →

                                                {{ $ticket->flight->arrivalAirport->city ?? '---' }}

                                            </span>

                                        </td>

                                        {{-- DATE --}}

                                        <td>

                                            @if($ticket->flight)

                                                <span class="flight-date">

                                                    {{ $departureAt->format('d/m/Y') }}

                                                </span>

                                                <span class="flight-time">

                                                    Đi: {{ $departureAt->format('H:i') }}

                                                </span>

                                                <span class="flight-time">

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

                                        {{-- SEAT --}}

                                        <td>

                                            <span class="seat-number">

                                                {{ $ticket->flightSeat->seat_number ?? '---' }}

                                            </span>

                                        </td>

                                        {{-- CLASS --}}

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

                                        {{-- PRICE --}}

                                        <td>

                                            <span class="price">

                                                {{ number_format(
                                                    $ticket->price,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }} VNĐ

                                            </span>

                                        </td>

                                        {{-- BAGGAGE --}}

                                        <td>

                                            <span class="baggage-weight">

                                                @if((int) $ticket->baggage_weight > 0)

                                                    {{ (int) $ticket->baggage_weight }} kg

                                                @else

                                                    Không mua thêm

                                                @endif

                                            </span>

                                        </td>

                                        {{-- BAGGAGE PRICE --}}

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

                                        {{-- ================================= --}}
                                        {{-- STATUS --}}
                                        {{-- ================================= --}}

                                        <td>

                                            @if($ticket->ticket_status === 'active')

                                                <span
                                                    class="badge {{ $checkInBadgeClass }}"
                                                    data-checkin-status
                                                >

                                                    {{ $checkInText }}

                                                </span>

                                                @if($checkInOpensAt && $checkInClosesAt)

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

                                                @endif

                                            @elseif($ticket->ticket_status === 'used')

                                                <span class="badge status-used">

                                                    Đã check-in

                                                </span>

                                            @elseif($ticket->ticket_status === 'cancelled')

                                                <span class="badge status-cancelled">

                                                    Đã hủy

                                                </span>

                                            @else

                                                <span class="badge status-pending">

                                                    {{ $ticket->ticket_status }}

                                                </span>

                                            @endif

                                        </td>

                                        {{-- ================================= --}}
                                        {{-- CHECK-IN TIME --}}
                                        {{-- ================================= --}}
                                        {{-- GIỮ NGUYÊN THỜI GIAN THỰC TẾ TỪ CSDL --}}

                                        <td>

                                            @if($ticket->ticket_status === 'used')

                                                @php

                                                    $checkedInAt =
                                                        $checkInTimes->get($ticket->id);

                                                @endphp

                                                @if($checkedInAt)

                                                    <span class="check-in-time">

                                                        {{ \Carbon\Carbon::parse(
                                                            $checkedInAt,
                                                            config('app.timezone')
                                                        )->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}

                                                    </span>

                                                @else

                                                    <span class="check-in-unavailable">

                                                        Chưa có dữ liệu

                                                    </span>

                                                @endif

                                            @else

                                                <span class="check-in-unavailable">

                                                    —

                                                </span>

                                            @endif

                                        </td>

                                        {{-- ================================= --}}
                                        {{-- ACTION --}}
                                        {{-- ================================= --}}

                                        <td>

                                            @if($ticket->ticket_status === 'active')

                                                @if($checkInEligible)

                                                    {{-- GIỮ NGUYÊN ROUTE XÁC THỰC --}}

                                                    <a
                                                        href="{{ route(
                                                            'nhanvien.tickets.verification.choose',
                                                            $ticket->id
                                                        ) }}"
                                                        class="confirm-btn"
                                                        data-checkin-link
                                                        @if(!$canCheckIn)
                                                            hidden
                                                        @endif
                                                    >

                                                        Check-in

                                                    </a>

                                                @endif

                                                {{-- NÚT KHÓA KHI KHÔNG ĐỦ ĐIỀU KIỆN --}}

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

                                            @elseif($ticket->ticket_status === 'used')

                                                <button
                                                    type="button"
                                                    class="done-btn"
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

                                    <circle cx="11" cy="11" r="7"/>

                                    <path d="M20 20l-4-4"/>

                                </svg>

                            </div>

                            <h3>

                                {{ $ticketSection['empty'] }}

                            </h3>

                            <p>

                                Không có vé phù hợp với bộ lọc hiện tại.
                                Bạn có thể thay đổi điều kiện hoặc đặt lại bộ lọc.

                            </p>

                            <a href="{{ route('nhanvien.tickets.search', ['flight_date' => '']) }}">

                                Hiện toàn bộ vé

                            </a>

                        </div>

                    @endif

                </section>

            @endforeach

            {{-- ============================================= --}}
            {{-- BACK --}}
            {{-- ============================================= --}}

            <div class="bottom-back">

                <a href="{{ route('nhanvien.trang-chu') }}">

                    ← Quay lại trang nhân viên

                </a>

            </div>

            <footer class="footer">

                <span>
                </span>

                <span>

                    Tra cứu vé hành khách

                </span>

            </footer>

        </div>

    </main>

</div>

{{-- ========================================================= --}}
{{-- ĐỒNG HỒ VÀ TRẠNG THÁI CHECK-IN THEO THỜI GIAN THỰC --}}
{{-- ========================================================= --}}

<script>

    (function () {

        /*
        |--------------------------------------------------------------------------
        | THỜI GIAN MÁY CHỦ LARAVEL
        |--------------------------------------------------------------------------
        |
        | Không dùng trực tiếp giờ hệ điều hành của nhân viên.
        | Sử dụng thời gian máy chủ truyền xuống.
        |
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
        | ĐỊNH DẠNG NGÀY GIỜ VIỆT NAM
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

        function currentVietnamDate() {

            const date = new Date(
                currentServerTime()
            );

            const parts = dateFormatter.formatToParts(date);

            const values = {};

            parts.forEach(function (part) {

                values[part.type] = part.value;

            });

            return values.year
                + '-'
                + values.month
                + '-'
                + values.day;

        }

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
        | NÚT LỌC VÉ HÔM NAY
        |--------------------------------------------------------------------------
        */

        const todayButton = document.getElementById(
            'filter-today-button'
        );

        const dateInput = document.getElementById(
            'flight_date'
        );

        const filterForm = document.getElementById(
            'ticket-filter-form'
        );

        if (
            todayButton
            && dateInput
            && filterForm
        ) {

            todayButton.addEventListener(
                'click',
                function () {

                    dateInput.value =
                        currentVietnamDate();

                    /*
                     * Xóa bộ lọc chuyến bay cũ
                     * khi chuyển sang ngày hôm nay.
                     */

                    const flightSelect =
                        document.getElementById('flight_id');

                    if (flightSelect) {

                        flightSelect.value = '';

                    }

                    filterForm.requestSubmit();

                }
            );

        }

        /*
        |--------------------------------------------------------------------------
        | CẬP NHẬT TRẠNG THÁI CHECK-IN
        |--------------------------------------------------------------------------
        |
        | Trước giờ mở:
        | Khóa nút check-in.
        |
        | Trong thời gian mở:
        | Cho phép check-in.
        |
        | Từ giờ đóng trở đi:
        | Khóa nút check-in.
        |
        | Vé đã check-in:
        | Giữ nguyên trạng thái đã check-in.
        |
        */

        function updateCheckInStatus() {

            const now = currentServerTime();

            const rows = document.querySelectorAll(
                '[data-checkin-row]'
            );

            rows.forEach(function (row) {

                /*
                 * Không thay đổi vé đã sử dụng,
                 * đã hủy hoặc chưa đủ điều kiện.
                 */

                if (
                    row.dataset.checkinEligible !== '1'
                ) {

                    return;

                }

                const opensAt =
                    Number(
                        row.dataset.checkinOpen
                    ) * 1000;

                const closesAt =
                    Number(
                        row.dataset.checkinClose
                    ) * 1000;

                const departureAt =
                    Number(
                        row.dataset.checkinDeparture
                    ) * 1000;

                /*
                 * Kiểm tra dữ liệu thời gian.
                 */

                if (
                    !Number.isFinite(opensAt)
                    || !Number.isFinite(closesAt)
                    || !Number.isFinite(departureAt)
                    || opensAt <= 0
                    || closesAt <= opensAt
                    || departureAt <= closesAt
                ) {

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

                /*
                 * QUÁ GIỜ BAY.
                 */

                if (now >= departureAt) {

                    state = 'departed';

                    statusText =
                        'Quá giờ bay';

                    buttonText =
                        'Quá giờ bay';

                    noteText =
                        'Chuyến bay đã đến giờ khởi hành.';

                /*
                 * QUÁ HẠN CHECK-IN.
                 */

                } else if (now >= closesAt) {

                    state = 'closed';

                    statusText =
                        'Quá hạn check-in';

                    buttonText =
                        'Quá hạn check-in';

                    noteText =
                        'Đã hết thời gian xác nhận.';

                /*
                 * ĐANG TRONG THỜI GIAN CHECK-IN.
                 */

                } else if (now >= opensAt) {

                    state = 'open';

                    statusText =
                        'Chưa check-in';

                    buttonText =
                        'Check-in';

                    noteText =
                        'Đang trong thời gian check-in.';

                    canCheckIn = true;

                /*
                 * CHƯA MỞ CHECK-IN.
                 */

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

                /*
                 * CẬP NHẬT TRẠNG THÁI TRONG BẢNG.
                 */

                if (status) {

                    status.className =
                        'badge status-checkin-' + state;

                    status.textContent =
                        statusText;

                }

                /*
                 * HIỆN HOẶC KHÓA NÚT CHECK-IN.
                 */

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
        | KIỂM TRA TRƯỚC KHI NHẤN NÚT CHECK-IN
        |--------------------------------------------------------------------------
        |
        | Chặn trường hợp vừa đến thời gian đóng check-in
        | nhưng đồng hồ chưa kịp cập nhật giao diện.
        |
        | Controller vẫn là nơi kiểm tra cuối cùng.
        |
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

                    const now = currentServerTime();

                    const opensAt =
                        Number(
                            row.dataset.checkinOpen
                        ) * 1000;

                    const closesAt =
                        Number(
                            row.dataset.checkinClose
                        ) * 1000;

                    const departureAt =
                        Number(
                            row.dataset.checkinDeparture
                        ) * 1000;

                    if (
                        row.dataset.checkinEligible !== '1'
                        || !Number.isFinite(opensAt)
                        || !Number.isFinite(closesAt)
                        || !Number.isFinite(departureAt)
                        || opensAt <= 0
                        || closesAt <= opensAt
                        || departureAt <= closesAt
                        || now < opensAt
                        || now >= closesAt
                        || now >= departureAt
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
        | KHỞI ĐỘNG CẬP NHẬT GIAO DIỆN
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