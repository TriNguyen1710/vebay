<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý vé - Vietjet Admin</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        :root{
            --primary:#003b70;
            --primary-dark:#00294f;
            --primary-light:#edf5fb;
            --secondary:#f4b400;
            --background:#f3f6f9;
            --white:#ffffff;
            --text:#243746;
            --muted:#74818c;
            --border:#dfe6eb;
            --success:#198754;
            --warning:#b88700;
            --danger:#dc3545;
        }

        body{
            min-height:100vh;
            font-family:Arial,Helvetica,sans-serif;
            background:var(--background);
            color:var(--text);
        }

        a{text-decoration:none}
        button,input,select{font-family:inherit}

        .admin-layout{
            min-height:100vh;
            display:grid;
            grid-template-columns:245px 1fr;
        }

        .sidebar{
            position:fixed;
            top:0;
            left:0;
            bottom:0;
            width:245px;
            padding:26px 16px;
            display:flex;
            flex-direction:column;
            background:var(--primary-dark);
            color:white;
        }

        .logo{
            display:block;
            padding:0 10px;
            margin-bottom:34px;
            color:white;
            font-size:29px;
            font-weight:800;
            letter-spacing:-1px;
        }

        .logo span{color:var(--secondary)}

        .menu-title{
            padding:0 11px;
            margin-bottom:10px;
            color:#7895aa;
            font-size:9px;
            font-weight:bold;
            letter-spacing:1.3px;
        }

        .menu{display:grid;gap:4px}

        .menu-link{
            min-height:44px;
            padding:0 13px;
            border-radius:7px;
            display:flex;
            align-items:center;
            gap:12px;
            color:#cad9e4;
            font-size:12px;
            font-weight:600;
            transition:0.2s;
        }

        .menu-link:hover,.menu-link.active{
            background:rgba(255,255,255,0.1);
            color:white;
        }

        .menu-icon{
            width:17px;
            height:17px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }

        .menu-icon svg{
            width:17px;
            height:17px;
            fill:none;
            stroke:currentColor;
            stroke-width:1.8;
        }

        .menu-link.active .menu-icon{color:var(--secondary)}

        .sidebar-bottom{
            margin-top:auto;
            padding-top:22px;
            border-top:1px solid rgba(255,255,255,0.1);
        }

        .admin-info{padding:0 11px 16px}

        .admin-info strong{
            display:block;
            margin-bottom:4px;
            font-size:12px;
        }

        .admin-info span{
            color:#8fa5b5;
            font-size:10px;
        }

        .logout-btn{
            width:100%;
            padding:10px;
            border:1px solid rgba(255,255,255,0.12);
            border-radius:6px;
            background:rgba(255,255,255,0.06);
            color:white;
            cursor:pointer;
            font-size:11px;
            font-weight:bold;
        }

        .logout-btn:hover{
            background:var(--danger);
            border-color:var(--danger);
        }

        .main{grid-column:2;min-width:0}

        .topbar{
            height:70px;
            padding:0 30px;
            background:white;
            border-bottom:1px solid var(--border);
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .topbar-left h2{
            margin-bottom:3px;
            color:var(--primary);
            font-size:19px;
        }

        .topbar-left p{
            color:var(--muted);
            font-size:10px;
        }

        .topbar-right{
            display:flex;
            align-items:center;
            gap:12px;
        }

        /* THÔNG BÁO ADMIN */

        .notification-wrapper{position:relative}

        .notification-button{
            position:relative;
            padding:7px 12px;
            border:1px solid #cbdce7;
            border-radius:5px;
            background:white;
            color:var(--primary);
            font-size:10px;
            font-weight:bold;
            cursor:pointer;
        }

        .notification-button:hover{
            background:var(--primary-light);
        }

        .notification-count{
            position:absolute;
            top:-8px;
            right:-8px;
            min-width:19px;
            height:19px;
            padding:0 5px;
            border-radius:20px;
            background:var(--danger);
            color:white;
            font-size:10px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .notification-dropdown{
            display:none;
            position:absolute;
            top:42px;
            right:0;
            width:360px;
            max-height:420px;
            overflow-y:auto;
            background:white;
            border:1px solid var(--border);
            border-radius:9px;
            box-shadow:0 10px 30px rgba(0,41,79,0.15);
            z-index:9999;
        }

        .notification-dropdown.show{display:block}

        .notification-header{
            padding:15px 17px;
            border-bottom:1px solid var(--border);
            color:var(--primary);
            font-size:13px;
            font-weight:bold;
        }

        .notification-item{
            display:block;
            padding:14px 17px;
            border-bottom:1px solid #edf0f2;
            color:var(--text);
        }

        .notification-item.unread{background:#fff9e8}
        .notification-item:hover{background:#f5f8fa}

        .notification-title{
            margin-bottom:5px;
            font-size:11px;
            font-weight:bold;
        }

        .notification-message{
            color:#63717c;
            font-size:10px;
            line-height:1.5;
        }

        .notification-time{
            margin-top:6px;
            color:#9aa5ad;
            font-size:9px;
        }

        .notification-empty{
            padding:25px;
            color:var(--muted);
            font-size:11px;
            text-align:center;
        }

        .admin-notification-popup{
            position:fixed;
            top:85px;
            left:calc(50% + 122px);
            transform:translateX(-50%);
            width:420px;
            max-width:calc(100% - 40px);
            background:white;
            border:1px solid #dfe6eb;
            border-radius:12px;
            box-shadow:0 12px 35px rgba(0,41,79,0.18);
            padding:20px 22px;
            z-index:10000;
            animation:popupSlideDown 0.35s ease;
        }

        .admin-notification-popup-header{
            color:#003b70;
            font-size:14px;
            font-weight:800;
            margin-bottom:14px;
        }

        .admin-notification-popup-title{
            color:#22313f;
            font-size:13px;
            font-weight:bold;
            margin-bottom:7px;
        }

        .admin-notification-popup-message{
            color:#63717c;
            font-size:12px;
            line-height:1.6;
        }

        .admin-notification-popup-time{
            margin-top:10px;
            color:#9aa5ad;
            font-size:10px;
        }

        @keyframes popupSlideDown{
            from{
                opacity:0;
                transform:translate(-50%,-15px);
            }
            to{
                opacity:1;
                transform:translate(-50%,0);
            }
        }

        .admin-badge{
            padding:7px 11px;
            border:1px solid #cbdce7;
            border-radius:5px;
            background:var(--primary-light);
            color:var(--primary);
            font-size:10px;
            font-weight:bold;
        }

        .content{
            max-width:1550px;
            margin:auto;
            padding:28px 30px 45px;
        }

        .page-heading{
            margin-bottom:22px;
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
            gap:20px;
        }

        .page-heading h1{
            margin-bottom:6px;
            color:var(--text);
            font-size:24px;
        }

        .page-heading p{
            color:var(--muted);
            font-size:11px;
        }

        .back-btn{
            min-height:38px;
            padding:0 15px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border:1px solid var(--border);
            border-radius:6px;
            background:white;
            color:var(--primary);
            font-size:11px;
            font-weight:bold;
        }

        .back-btn:hover{background:#f6f8fa}

        /* PANEL */

        .panel{
            margin-bottom:20px;
            background:white;
            border:1px solid var(--border);
            border-radius:10px;
            box-shadow:0 3px 12px rgba(20,45,65,0.04);
            overflow:hidden;
        }

        .panel-header{
            min-height:68px;
            padding:17px 20px;
            border-bottom:1px solid #e8edf1;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
        }

        .panel-header h3{
            margin-bottom:4px;
            color:var(--primary);
            font-size:14px;
        }

        .panel-header p{
            color:var(--muted);
            font-size:9px;
        }

        .count-box{
            padding:6px 10px;
            border-radius:5px;
            background:var(--primary-light);
            color:var(--primary);
            font-size:10px;
            font-weight:bold;
        }

        /* BỘ LỌC */

        .filter-body{padding:20px}

       .filter-grid{
    display:grid;
    grid-template-columns:1.8fr 1fr 1fr 1fr 1fr 1.4fr 1fr;
    gap:14px;
}

        .form-group label{
            display:block;
            margin-bottom:7px;
            color:#465763;
            font-size:10px;
            font-weight:bold;
        }

        .form-group input,.form-group select{
            width:100%;
            height:42px;
            padding:0 11px;
            border:1px solid #d6dfe5;
            border-radius:6px;
            background:white;
            color:#394b58;
            font-size:10px;
        }

        .form-group input:focus,.form-group select:focus{
            outline:none;
            border-color:var(--primary);
            box-shadow:0 0 0 3px rgba(0,59,112,0.06);
        }

        .filter-actions{
            margin-top:16px;
            display:flex;
            align-items:center;
            gap:9px;
            flex-wrap:wrap;
        }

        .btn-filter,.btn-reset,.btn-day{
            min-height:39px;
            padding:0 15px;
            border-radius:6px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-size:10px;
            font-weight:bold;
        }

        .btn-filter{
            border:none;
            background:var(--secondary);
            color:var(--primary-dark);
            cursor:pointer;
        }

        .btn-filter:hover{background:#ffc31a}

        .btn-reset,.btn-day{
            border:1px solid var(--border);
            background:white;
            color:#687781;
        }

        .btn-reset:hover,.btn-day:hover{background:#f6f8fa}

        .btn-day.selected{
            background:var(--primary);
            border-color:var(--primary);
            color:white;
        }

        /* BẢNG DỮ LIỆU */

        .table-wrapper{
            width:100%;
            overflow-x:auto;
        }

        table{
            width:100%;
            min-width:2100px;
            border-collapse:collapse;
        }

        thead{background:#f8fafc}

        th{
            padding:13px 12px;
            text-align:left;
            border-bottom:1px solid var(--border);
            color:#52616d;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        td{
            padding:13px 12px;
            border-bottom:1px solid #edf0f2;
            color:#435461;
            font-size:10px;
            vertical-align:middle;
        }

        tbody tr:hover{background:#fbfcfd}
        tbody tr:last-child td{border-bottom:none}

        .booking-code,.ticket-code,.flight-code,.seat-number{
            color:var(--primary);
            font-weight:800;
        }

        .user-name{
            display:block;
            margin-bottom:4px;
            color:#344652;
            font-weight:700;
        }

        .user-email{
            color:#8b969e;
            font-size:9px;
        }

        .route-text{
            white-space:nowrap;
            color:#4d606d;
        }

        .price{
            white-space:nowrap;
            color:var(--primary-dark);
            font-weight:800;
        }

        .baggage-text{
            white-space:nowrap;
            color:#465763;
            font-weight:700;
        }

        .baggage-price{
            white-space:nowrap;
            color:#9b7200;
            font-weight:800;
        }

        .order-total{
            white-space:nowrap;
            color:#b42318;
            font-weight:800;
        }

        .date-text{
            white-space:nowrap;
            color:#64737e;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            padding:5px 8px;
            border-radius:4px;
            font-size:8px;
            font-weight:bold;
            white-space:nowrap;
        }

        .paid,.active,.refunded{
            background:#edf8f2;
            color:#17643d;
        }

        .unpaid,.waiting-refund{
            background:#fff8df;
            color:#806300;
        }

        .used,.pending{
            background:#f1f3f5;
            color:#66717a;
        }

        .cancelled{
            background:#fff0f1;
            color:#b02a37;
        }

        .vip{
            background:#fff7dc;
            color:#8b6800;
            border:1px solid #ead68b;
        }

        .economy{
            background:#edf5fb;
            color:var(--primary);
        }

        .btn-view{
            min-height:31px;
            padding:0 11px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border:1px solid #cddfe9;
            border-radius:5px;
            background:var(--primary-light);
            color:var(--primary);
            font-size:9px;
            font-weight:bold;
            white-space:nowrap;
        }

        .btn-view:hover{background:#dcecf6}

        .empty{
            padding:45px 20px;
            text-align:center;
            color:var(--muted);
            font-size:11px;
        }

        .bottom-actions{margin-top:20px}

        .bottom-back{
            color:var(--primary);
            font-size:11px;
            font-weight:bold;
        }

        .bottom-back:hover{text-decoration:underline}

        .footer{
            margin-top:28px;
            padding-top:18px;
            border-top:1px solid var(--border);
            display:flex;
            justify-content:space-between;
            color:#919ca4;
            font-size:9px;
        }

        /* THỜI GIAN THỰC */

        .realtime-box{
            margin-bottom:20px;
            padding:15px 18px;
            border:1px solid var(--border);
            border-left:4px solid var(--primary);
            border-radius:8px;
            background:white;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            flex-wrap:wrap;
        }

        .clock-label{
            color:var(--muted);
            font-size:10px;
            margin-bottom:5px;
        }

        .clock-value{
            color:var(--primary);
            font-size:17px;
            font-weight:800;
            font-variant-numeric:tabular-nums;
        }

        .clock-note{
            color:var(--muted);
            font-size:10px;
            line-height:1.8;
        }

        .small-note{
            display:block;
            margin-top:5px;
            font-size:9px;
            line-height:1.7;
            color:var(--muted);
            white-space:nowrap;
        }

        /* VÉ CHỜ HOÀN TIỀN */

        .refund-panel{
            border-color:#e9d49c;
        }

        .refund-panel .panel-header{
            background:#fffaf0;
            border-bottom:1px solid #efe3bc;
        }

        .refund-panel .panel-header h3{
            color:#926900;
        }

        .refund-panel .count-box{
            background:#fff0c6;
            color:#926900;
        }

        .refund-summary{
            padding:13px 20px;
            background:#fffdf7;
            border-bottom:1px solid #efe3bc;
            display:flex;
            align-items:center;
            justify-content:space-between;
            flex-wrap:wrap;
            gap:12px;
            font-size:11px;
        }

        .refund-summary strong{
            color:#a66d00;
            font-size:18px;
        }

        .refund-table{
            min-width:1150px;
        }

        .refund-table tbody tr{
            background:#fffefa;
        }

        .refund-amount{
            color:#a66d00;
            font-size:13px;
            font-weight:800;
            white-space:nowrap;
        }

        .btn-refund-view{
            background:#fff3cd;
            border-color:#ead28a;
            color:#856000;
        }

        .btn-refund-view:hover{
            background:#ffebaf;
        }

        .checkin-upcoming{
            background:#fff8df;
            color:#806300;
        }

        .checkin-open{
            background:#edf8f2;
            color:#17643d;
        }

        .checkin-closed{
            background:#fff0f1;
            color:#b02a37;
        }

        .checkin-finished{
            background:#f1f3f5;
            color:#66717a;
        }

        @media(max-width:1250px){
            .filter-grid{
                grid-template-columns:repeat(3,1fr);
            }
        }

        @media(max-width:900px){
            .admin-notification-popup{left:50%}
            .admin-layout{display:block}
            .sidebar{
                position:relative;
                width:100%;
                height:auto;
            }
            .menu{grid-template-columns:repeat(2,1fr)}
            .main{margin-left:0}
            .filter-grid{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:650px){
            .notification-dropdown{
                position:fixed;
                top:75px;
                right:15px;
                width:calc(100% - 30px);
            }
            .admin-notification-popup{left:50%}
            .content{padding:20px 15px 35px}
            .page-heading{
                align-items:flex-start;
                flex-direction:column;
            }
            .filter-grid{grid-template-columns:1fr}
            .filter-actions{
                flex-direction:column;
                align-items:stretch;
            }
            .btn-filter,.btn-reset,.btn-day{width:100%}
            .menu{grid-template-columns:1fr}
        }

    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <a href="{{ route('admin.trang-chu') }}" class="logo">
            Viet<span>jet</span>
        </a>

        <div class="menu-title">
            QUẢN LÝ HỆ THỐNG
        </div>

        <nav class="menu">

            <a href="{{ route('admin.trang-chu') }}" class="menu-link">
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

            <a href="{{ route('admin.airports.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 21h18"/>
                        <path d="M6 21V9l6-4 6 4v12"/>
                        <path d="M9 13h6"/>
                    </svg>
                </span>
                Quản lý sân bay
            </a>

            <a href="{{ route('admin.aircraft.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 16l20-5-20-5 3 5-3 5z"/>
                    </svg>
                </span>
                Quản lý máy bay
            </a>

            <a href="{{ route('admin.flights.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M8 3v4M16 3v4M3 10h18"/>
                    </svg>
                </span>
                Quản lý chuyến bay
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="menu-link active">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </span>
                Quản lý vé
            </a>

            <a href="{{ route('admin.users.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M16 11a4 4 0 0 1 5 4"/>
                    </svg>
                </span>
                Quản lý người dùng
            </a>

            <a href="{{ route('admin.employees.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="4"/>
                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M16 11a4 4 0 0 1 5 4"/>
                    </svg>
                </span>
                Quản lý nhân viên
            </a>

            <a href="{{ route('admin.payment-reviews.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18M7 15h5"/>
                    </svg>
                </span>
                Đối soát thanh toán
            </a>

            <a href="{{ route('admin.check-ins.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
                Lịch sử check-in
            </a>

            <a href="{{ route('admin.baggage.index') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="5" y="7" width="14" height="13" rx="2"/>
                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>
                        <path d="M8 11h8"/>
                    </svg>
                </span>
                Quản lý hành lý
            </a>

            <a href="{{ route('admin.statistics.index') }}" class="menu-link">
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

            <a href="{{ route('admin.settings.edit') }}" class="menu-link">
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

            <a href="{{ route('admin.refund-settings.edit') }}" class="menu-link">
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
                <strong>{{ auth()->user()->name }}</strong>
                <span>Quản trị viên hệ thống</span>
            </div>

            <form action="{{ route('dang-xuat') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    Đăng xuất
                </button>
            </form>

        </div>

    </aside>

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">
                <h2>Vietjet Administration</h2>
                <p>Quản lý vé hành khách</p>
            </div>

            <div class="topbar-right">

                @include('admin.partials.notifications')

                <span class="admin-badge">ADMIN</span>

            </div>

        </header>

        <div class="content">

            <div class="page-heading">

                <div>
                    <h1>Quản lý vé</h1>
                    <p>
                        Tìm kiếm, lọc và theo dõi từng vé
                        khách hàng đã đặt trong hệ thống.
                    </p>
                </div>

                <a href="{{ route('admin.trang-chu') }}" class="back-btn">
                    ← Quay lại tổng quan
                </a>

            </div>

            {{-- ĐỒNG HỒ --}}

            <div class="realtime-box">

                <div>
                    <div class="clock-label">
                        Thời gian hiện tại (giờ Việt Nam)
                    </div>

                    <div class="clock-value" id="booking-current-time">
                        {{ $currentTime->format('H:i:s - d/m/Y') }}
                    </div>
                </div>

                <div class="clock-note">
                    Mở check-in trước 120 phút.
                    <br>
                    Đóng check-in trước 40 phút.
                </div>

            </div>

            {{-- ====================================== --}}
            {{-- KHU VỰC 1: VÉ CHỜ HOÀN TIỀN --}}
            {{-- ====================================== --}}

            <section class="panel refund-panel">

                <div class="panel-header">

                    <div>
                        <h3>Vé chờ hoàn tiền</h3>

                        <p>
                            Tất cả vé đã hủy đang chờ Admin hoàn tiền,
                            không giới hạn ngày bay.
                        </p>
                    </div>

                    <span class="count-box">
                        {{ $waitingRefundTickets->count() }} vé
                    </span>

                </div>

                <div class="refund-summary">

                    <span>
                        Tổng số tiền đang chờ hoàn cho khách hàng
                    </span>

                    <strong>
                        {{ number_format(
                            $totalWaitingRefundAmount,
                            0,
                            ',',
                            '.'
                        ) }} đ
                    </strong>

                </div>

                <div class="table-wrapper">

                    <table class="refund-table">

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã đặt vé</th>
                                <th>Mã vé</th>
                                <th>Hành khách</th>
                                <th>Chuyến bay</th>
                                <th>Ngày giờ bay</th>
                                <th>Trạng thái vé</th>
                                <th>Số tiền hoàn</th>
                                <th>Hoàn tiền</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($waitingRefundTickets as $ticket)

                            @php
                                $booking = $ticket->booking;
                                $flight = $ticket->flight;
                            @endphp

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="booking-code">
                                        {{ $booking?->booking_code ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ticket-code">
                                        {{ $ticket->ticket_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="user-name">
                                        {{ $ticket->passenger_name }}
                                    </span>
                                </td>

                                <td>

                                    <span class="flight-code">
                                        {{ $flight?->flight_code ?? '-' }}
                                    </span>

                                    <span class="small-note">
                                        {{ $flight?->departureAirport?->city ?? '-' }}
                                        →
                                        {{ $flight?->arrivalAirport?->city ?? '-' }}
                                    </span>

                                </td>

                                <td>

                                    @if($flight)

                                        <span class="date-text">
                                            {{ $flight->departureDateTime()
                                                ->format('d/m/Y H:i') }}
                                        </span>

                                    @else
                                        -
                                    @endif

                                </td>

                                <td>
                                    <span class="badge cancelled">
                                        Đã hủy
                                    </span>
                                </td>

                                <td>
                                    <span class="refund-amount">
                                        {{ number_format(
                                            (float) ($ticket->refund_amount ?? 0),
                                            0,
                                            ',',
                                            '.'
                                        ) }} đ
                                    </span>
                                </td>

                                <td>
                                    <span class="badge waiting-refund">
                                        Chờ hoàn tiền
                                    </span>
                                </td>

                                <td>

                                    @if($booking)

                                        <a
                                            href="{{ route(
                                                'admin.bookings.show',
                                                $booking->id
                                            ) }}#ticket-{{ $ticket->id }}"
                                            class="btn-view btn-refund-view"
                                        >
                                            Xử lý hoàn tiền
                                        </a>

                                    @else
                                        -
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="empty">
                                    Không có vé nào đang chờ hoàn tiền.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            {{-- ====================================== --}}
            {{-- TÌM KIẾM VÀ LỌC --}}
            {{-- ====================================== --}}

            <section class="panel">

                <div class="panel-header">

                    <div>

                        <h3>Tìm kiếm và lọc vé</h3>

                        <p>
                            @if($flightDate)
                                Đang xem ngày bay:
                                {{ \Carbon\Carbon::parse($flightDate)->format('d/m/Y') }}
                            @else
                                Đang xem tất cả ngày bay.
                            @endif
                        </p>

                    </div>

                    <span class="count-box">
                        {{ $activeTickets->count() + $inactiveTickets->count() }}
                        vé
                    </span>

                </div>

                <div class="filter-body">

                    <form
                        action="{{ route('admin.bookings.index') }}"
                        method="GET"
                    >

                        <div class="filter-grid">

                            <div class="form-group">

                                <label for="keyword">
                                    Tìm kiếm
                                </label>

                                <input
                                    type="text"
                                    id="keyword"
                                    name="keyword"
                                    value="{{ request('keyword') }}"
                                    placeholder="Mã đặt vé, mã vé, tên hành khách..."
                                >

                            </div>

                            <div class="form-group">

                                <label for="payment_status">
                                    Thanh toán
                                </label>

                                <select
                                    id="payment_status"
                                    name="payment_status"
                                >

                                    <option value="">Tất cả</option>

                                    <option
                                        value="paid"
                                        {{ request('payment_status') === 'paid' ? 'selected' : '' }}
                                    >
                                        Đã thanh toán
                                    </option>

                                    <option
                                        value="unpaid"
                                        {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}
                                    >
                                        Chưa thanh toán
                                    </option>

                                </select>

                            </div>

                            <div class="form-group">

                                <label for="ticket_status">
                                    Trạng thái vé
                                </label>

                                <select
                                    id="ticket_status"
                                    name="ticket_status"
                                >

                                    <option value="">Tất cả</option>

                                    <option
                                        value="pending"
                                        {{ request('ticket_status') === 'pending' ? 'selected' : '' }}
                                    >
                                        Chờ xác nhận
                                    </option>

                                    <option
                                        value="active"
                                        {{ request('ticket_status') === 'active' ? 'selected' : '' }}
                                    >
                                        Có hiệu lực
                                    </option>

                                    <option
                                        value="used"
                                        {{ request('ticket_status') === 'used' ? 'selected' : '' }}
                                    >
                                        Đã check-in
                                    </option>

                                    <option
                                        value="cancelled"
                                        {{ request('ticket_status') === 'cancelled' ? 'selected' : '' }}
                                    >
                                        Đã hủy
                                    </option>

                                </select>

                            </div>
<div class="form-group">

    <label for="refund_status">
        Hoàn tiền
    </label>

    <select
        id="refund_status"
        name="refund_status"
    >

        <option value="">
            Tất cả
        </option>

        <option
            value="waiting_confirmation"
            {{ request('refund_status') === 'waiting_confirmation' ? 'selected' : '' }}
        >
            Chờ hoàn tiền
        </option>

        <option
            value="refunded"
            {{ request('refund_status') === 'refunded' ? 'selected' : '' }}
        >
            Đã hoàn tiền
        </option>

    </select>

</div>
                            <div class="form-group">

                                <label for="seat_class">
                                    Hạng ghế
                                </label>

                                <select id="seat_class" name="seat_class">

                                    <option value="">Tất cả</option>

                                    <option
                                        value="vip"
                                        {{ request('seat_class') === 'vip' ? 'selected' : '' }}
                                    >
                                        VIP
                                    </option>

                                    <option
                                        value="economy"
                                        {{ request('seat_class') === 'economy' ? 'selected' : '' }}
                                    >
                                        Phổ thông
                                    </option>

                                </select>

                            </div>

                            <div class="form-group">

                                <label for="flight_id">
                                    Chuyến bay
                                </label>

                                <select id="flight_id" name="flight_id">

                                    <option value="">
                                        Tất cả chuyến bay
                                    </option>

                                    @foreach($flights as $flight)

                                        <option
                                            value="{{ $flight->id }}"
                                            {{ (string) request('flight_id') === (string) $flight->id ? 'selected' : '' }}
                                        >
                                            {{ $flight->flight_code }}
                                            -
                                            {{ $flight->departureAirport?->city }}
                                            →
                                            {{ $flight->arrivalAirport?->city }}
                                            -
                                            {{ $flight->flight_date->format('d/m/Y') }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="form-group">

                                <label for="flight_date">
                                    Ngày bay
                                </label>

                                <input
                                    type="date"
                                    id="flight_date"
                                    name="flight_date"
                                    value="{{ $flightDate }}"
                                >

                            </div>

                        </div>

                        <div class="filter-actions">

                            <button type="submit" class="btn-filter">
                                Tìm / Lọc
                            </button>

                            <a
                                href="{{ route('admin.bookings.index', array_merge(
                                    request()->except('flight_date'),
                                    ['flight_date' => $currentTime->toDateString()]
                                )) }}"
                                class="btn-day {{ $flightDate === $currentTime->toDateString() ? 'selected' : '' }}"
                            >
                                Hôm nay
                            </a>

                            <a
                                href="{{ route('admin.bookings.index', array_merge(
                                    request()->except('flight_date'),
                                    ['flight_date' => '']
                                )) }}"
                                class="btn-day {{ empty($flightDate) ? 'selected' : '' }}"
                            >
                                Tất cả ngày
                            </a>

                            <a
                                href="{{ route('admin.bookings.index') }}"
                                class="btn-reset"
                            >
                                Đặt lại bộ lọc
                            </a>

                        </div>

                    </form>

                </div>

            </section>

            {{-- ====================================== --}}
            {{-- KHU VỰC 2 VÀ 3: DANH SÁCH VÉ --}}
            {{-- ====================================== --}}

            @php

                $ticketGroups = [
                    [
                        'title' => 'Vé có hiệu lực — chưa check-in',
                        'description' => 'Các vé đã thanh toán, chưa sử dụng.',
                        'items' => $activeTickets,
                        'empty' => 'Không có vé còn hiệu lực trong ngày đang chọn.',
                    ],
                    [
                        'title' => 'Vé chờ thanh toán / đã check-in / đã hủy',
                        'description' => 'Theo dõi lịch sử vé và trạng thái hoàn tiền.',
                        'items' => $inactiveTickets,
                        'empty' => 'Không có vé nào phù hợp.',
                    ],
                ];

            @endphp

            @foreach($ticketGroups as $group)

                <section class="panel">

                    <div class="panel-header">

                        <div>

                            <h3>{{ $group['title'] }}</h3>

                            <p>{{ $group['description'] }}</p>

                        </div>

                        <span class="count-box">
                            {{ $group['items']->count() }} vé
                        </span>

                    </div>

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>
                                    <th>Mã đặt vé</th>
                                    <th>Khách đặt</th>
                                    <th>Mã vé</th>
                                    <th>Hành khách</th>
                                    <th>Chuyến bay</th>
                                    <th>Hành trình</th>
                                    <th>Ngày giờ bay</th>
                                    <th>Ghế</th>
                                    <th>Hạng ghế</th>
                                    <th>Giá vé</th>
                                    <th>Hành lý ký gửi</th>
                                    <th>Phí hành lý</th>
                                    <th>Tổng đơn</th>
                                    <th>Trạng thái vé</th>
                                    <th>Thanh toán</th>
                                    <th>Ngày giờ đặt</th>
                                    <th>Check-in</th>
                                    <th>Hoàn tiền</th>
                                    <th>Thao tác</th>
                                </tr>

                            </thead>

                            <tbody>

                            @forelse($group['items'] as $ticket)

                                @php

                                    $booking = $ticket->booking;

                                    $flight = $ticket->flight;

                                    $departureAt = $flight
                                        ? $flight->departureDateTime()
                                        : null;

                                    $arrivalAt = $flight
                                        ? $flight->arrivalDateTime()
                                        : null;

                                    $checkInOpenAt = $flight
                                        ? $flight->checkInOpensAt()
                                        : null;

                                    $checkInCloseAt = $flight
                                        ? $flight->checkInClosesAt()
                                        : null;

                                    $checkedInAt =
                                        $checkInTimes->get($ticket->id);

                                    $canCheckIn =
                                        $ticket->ticket_status === 'active'
                                        && $booking?->payment_status === 'paid'
                                        && $booking?->booking_status === 'confirmed'
                                        && $flight
                                        && in_array(
                                            $flight->status,
                                            ['open', 'closed'],
                                            true
                                        );

                                @endphp

                                <tr>

                                    <td>
                                        <span class="booking-code">
                                            {{ $booking?->booking_code ?? '-' }}
                                        </span>
                                    </td>

                                    <td>

                                        <span class="user-name">
                                            {{ $booking?->user?->name ?? 'Không xác định' }}
                                        </span>

                                        <span class="user-email">
                                            {{ $booking?->user?->email ?? '' }}
                                        </span>

                                    </td>

                                    <td>
                                        <span class="ticket-code">
                                            {{ $ticket->ticket_code }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $ticket->passenger_name }}
                                    </td>

                                    <td>
                                        <span class="flight-code">
                                            {{ $flight?->flight_code ?? '-' }}
                                        </span>
                                    </td>

                                    <td>

                                        @if(
                                            $flight &&
                                            $flight->departureAirport &&
                                            $flight->arrivalAirport
                                        )

                                            <span class="route-text">
                                                {{ $flight->departureAirport->city }}
                                                →
                                                {{ $flight->arrivalAirport->city }}
                                            </span>

                                        @else
                                            -
                                        @endif

                                    </td>

                                    <td>

                                        @if($departureAt && $arrivalAt)

                                            <span class="date-text">
                                                Đi:
                                                {{ $departureAt->format('d/m/Y H:i') }}
                                            </span>

                                            <span class="small-note">
                                                Đến:
                                                {{ $arrivalAt->format('d/m/Y H:i') }}
                                            </span>

                                        @else
                                            -
                                        @endif

                                    </td>

                                    <td>

                                        @if($ticket->flightSeat)

                                            <span class="seat-number">
                                                {{ $ticket->flightSeat->seat_number }}
                                            </span>

                                        @else
                                            -
                                        @endif

                                    </td>

                                    <td>

                                        @if($ticket->seat_class === 'vip')

                                            <span class="badge vip">VIP</span>

                                        @else

                                            <span class="badge economy">
                                                Phổ thông
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <span class="price">

                                            {{ number_format(
                                                $ticket->price,
                                                0,
                                                ',',
                                                '.'
                                            ) }} đ

                                        </span>

                                    </td>

                                    <td>

                                        <span class="baggage-text">

                                            @if((int) $ticket->baggage_weight > 0)

                                                {{ (int) $ticket->baggage_weight }} kg

                                            @else

                                                Không mua thêm

                                            @endif

                                        </span>

                                    </td>

                                    <td>

                                        <span class="baggage-price">

                                            {{ number_format(
                                                (float) $ticket->baggage_price,
                                                0,
                                                ',',
                                                '.'
                                            ) }} đ

                                        </span>

                                    </td>

                                    <td>

                                        <span class="order-total">

                                            {{ number_format(
                                                (float) ($booking?->total_amount ?? 0),
                                                0,
                                                ',',
                                                '.'
                                            ) }} đ

                                        </span>

                                    </td>

                                    <td>

                                        @if($ticket->ticket_status === 'active')

                                            <span class="badge active">
                                                Có hiệu lực
                                            </span>

                                        @elseif($ticket->ticket_status === 'used')

                                            <span class="badge used">
                                                Đã check-in
                                            </span>

                                        @elseif($ticket->ticket_status === 'cancelled')

                                            <span class="badge cancelled">
                                                Đã hủy
                                            </span>

                                        @else

                                            <span class="badge pending">
                                                Chờ xác nhận
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($booking?->payment_status === 'paid')

                                            <span class="badge paid">
                                                Đã thanh toán
                                            </span>

                                        @else

                                            <span class="badge unpaid">
                                                Chưa thanh toán
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <span class="date-text">

                                            {{ $booking?->created_at
                                                ? $booking->created_at
                                                    ->copy()
                                                    ->timezone('Asia/Ho_Chi_Minh')
                                                    ->format('d/m/Y H:i:s')
                                                : '-' }}

                                        </span>

                                    </td>

                                    {{-- CHECK-IN --}}

                                    <td>

                                        @if($ticket->ticket_status === 'cancelled')

                                            <span class="badge cancelled">
                                                Vé đã hủy
                                            </span>

                                        @elseif($ticket->ticket_status === 'used')

                                            <span class="badge paid">
                                                Đã check-in
                                            </span>

                                            <span class="small-note">

                                                @if($checkedInAt)

                                                    {{ \Carbon\Carbon::parse(
                                                        $checkedInAt,
                                                        config('app.timezone')
                                                    )->timezone('Asia/Ho_Chi_Minh')
                                                        ->format('d/m/Y H:i:s') }}

                                                @else

                                                    Chưa có thời gian ghi nhận

                                                @endif

                                            </span>

                                        @elseif($flight?->status === 'cancelled')

                                            <span class="badge cancelled">
                                                Chuyến đã hủy
                                            </span>

                                        @elseif($flight?->status === 'completed')

                                            <span class="badge checkin-finished">
                                                Chuyến đã kết thúc
                                            </span>

                                        @elseif($canCheckIn)

                                            <span
                                                class="badge checkin-upcoming"
                                                data-checkin-live
                                                data-open="{{ $checkInOpenAt->getTimestamp() }}"
                                                data-close="{{ $checkInCloseAt->getTimestamp() }}"
                                                data-departure="{{ $departureAt->getTimestamp() }}"
                                                data-arrival="{{ $arrivalAt->getTimestamp() }}"
                                            >

                                                @if($currentTime->gte($arrivalAt))

                                                    Chuyến đã kết thúc

                                                @elseif($currentTime->gte($departureAt))

                                                    Quá giờ bay

                                                @elseif($currentTime->gte($checkInCloseAt))

                                                    Quá hạn check-in

                                                @elseif($currentTime->gte($checkInOpenAt))

                                                    Đang mở check-in

                                                @else

                                                    Chưa mở check-in

                                                @endif

                                            </span>

                                            <span class="small-note">
                                                Mở:
                                                {{ $checkInOpenAt->format('d/m H:i') }}
                                            </span>

                                            <span class="small-note">
                                                Đóng:
                                                {{ $checkInCloseAt->format('d/m H:i') }}
                                            </span>

                                        @else

                                            <span class="badge pending">
                                                Không khả dụng
                                            </span>

                                        @endif

                                    </td>

                                    {{-- HOÀN TIỀN --}}

                                    <td>

                                        @if($ticket->refund_status === 'refunded')

                                            <span class="badge refunded">
                                                Đã hoàn tiền
                                            </span>

                                            <span class="small-note">

                                                {{ number_format(
                                                    (float) ($ticket->refund_amount ?? 0),
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }} đ

                                            </span>

                                            @if($ticket->refunded_at)

                                                <span class="small-note">

                                                    {{ \Carbon\Carbon::parse(
                                                        $ticket->refunded_at,
                                                        config('app.timezone')
                                                    )->timezone('Asia/Ho_Chi_Minh')
                                                        ->format('d/m/Y H:i:s') }}

                                                </span>

                                            @endif

                                        @elseif($ticket->refund_status === 'waiting_confirmation')

                                            <span class="badge waiting-refund">
                                                Chờ hoàn tiền
                                            </span>

                                        @else

                                            <span class="small-note">---</span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($booking)

                                            <a
                                                href="{{ route(
                                                    'admin.bookings.show',
                                                    $booking->id
                                                ) }}#ticket-{{ $ticket->id }}"
                                                class="btn-view"
                                            >
                                                Xem chi tiết
                                            </a>

                                        @else
                                            -
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="19" class="empty">

                                        {{ $group['empty'] }}

                                    </td>

                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

            @endforeach

            <div class="bottom-actions">

                <a
                    href="{{ route('admin.trang-chu') }}"
                    class="bottom-back"
                >
                    ← Quay lại trang quản trị
                </a>

            </div>

            <footer class="footer">
                <span>Vietjet Administration</span>
                <span>Quản lý vé</span>
            </footer>

        </div>

    </main>

</div>

<script>

    (function () {

        const serverNow =
            {{ $currentTime->getTimestamp() }} * 1000;

        const startedAt =
            performance.now();

        function currentServerTime() {

            return serverNow
                + performance.now()
                - startedAt;

        }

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

        const dateFormatter = new Intl.DateTimeFormat(
            'en-GB',
            {
                timeZone: 'Asia/Ho_Chi_Minh',
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            }
        );

        function updateClock() {

            const clock = document.getElementById(
                'booking-current-time'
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

        function updateCheckInStatuses() {

            const now = currentServerTime();

            document.querySelectorAll(
                '[data-checkin-live]'
            ).forEach(function (element) {

                const open =
                    Number(element.dataset.open) * 1000;

                const close =
                    Number(element.dataset.close) * 1000;

                const departure =
                    Number(element.dataset.departure) * 1000;

                const arrival =
                    Number(element.dataset.arrival) * 1000;

                let text = '';

                let statusClass = '';

                if (now >= arrival) {

                    text = 'Chuyến đã kết thúc';

                    statusClass = 'checkin-finished';

                } else if (now >= departure) {

                    text = 'Quá giờ bay';

                    statusClass = 'checkin-closed';

                } else if (now >= close) {

                    text = 'Quá hạn check-in';

                    statusClass = 'checkin-closed';

                } else if (now >= open) {

                    text = 'Đang mở check-in';

                    statusClass = 'checkin-open';

                } else {

                    text = 'Chưa mở check-in';

                    statusClass = 'checkin-upcoming';

                }

                element.className =
                    'badge ' + statusClass;

                element.textContent = text;

            });

        }

        function updateAll() {

            updateClock();

            updateCheckInStatuses();

        }

        updateAll();

        setInterval(updateAll, 1000);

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