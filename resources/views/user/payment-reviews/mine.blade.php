
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yêu cầu kiểm tra thanh toán - Vietjet</title>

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
            --success: #198754;
            --danger: #dc3545;
            --light: #f4f7fb;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #dfe6ed;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--light);
            color: var(--text);
            font: 14px/1.55 Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        /* ========================================
           THANH THÔNG TIN
        ======================================== */

        .top-bar {
            background: var(--primary-dark);
            color: white;
            font-size: 13px;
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
            gap: 20px;
            flex-wrap: wrap;
        }

        .top-bar a {
            color: white;
        }

        .top-bar a:hover {
            color: #ffda60;
        }

        /* ========================================
           HEADER
        ======================================== */

        .header {
            background: white;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
            position: relative;
            z-index: 5;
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
            padding: 27px 15px;
            color: #293241;
            font-size: 15px;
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
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            background: var(--danger);
            color: white;
            font-weight: 700;
        }

        .logout-btn:hover {
            background: #b91c2a;
        }

        /* ========================================
           BANNER
        ======================================== */

        .page-banner {
            position: relative;
            min-height: 220px;
            color: white;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 31, 58, .96),
                    rgba(0, 59, 112, .61)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .banner-inner {
            max-width: 1240px;
            margin: auto;
            padding: 37px 20px 76px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 14px;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #ffd356;
        }

        .breadcrumb span {
            color: #e5ebf0;
        }

        .page-banner h1 {
            margin-bottom: 9px;
            font-size: 33px;
            line-height: 1.25;
        }

        .page-banner p {
            color: #e3ebf3;
            font-size: 14px;
            max-width: 680px;
        }

        /* ========================================
           NỘI DUNG CHÍNH
        ======================================== */

        .main {
            position: relative;
            z-index: 2;
            max-width: 1160px;
            margin: -43px auto 65px;
            padding: 0 20px;
        }

        .page-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 23px 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            background: white;
            border: 1px solid var(--border);
            box-shadow: 0 6px 23px rgba(0, 28, 54, .07);
        }

        .page-summary h2 {
            color: var(--primary);
            font-size: 20px;
            line-height: 1.35;
        }

        .page-summary p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 10px 17px;
            border-radius: 6px;
            border: 1px solid #bcd5e8;
            background: white;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s;
        }

        .back-btn:hover {
            background: #edf5fb;
            border-color: var(--primary);
        }

        /* ========================================
           BỘ LỌC MỚI - ĐƠN GIẢN, CHUYÊN NGHIỆP
           KHÔNG CÒN THẺ MÀU VÀ ICON
        ======================================== */

        .filter-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 25px;
            overflow: hidden;
            box-shadow: 0 3px 14px rgba(0, 32, 62, .035);
        }

        .filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 18px 22px 13px;
        }

        .filter-heading {
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        .filter-description {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .filter-total {
            color: #718096;
            font-size: 12px;
            font-weight: 600;
        }

        .filter-tabs {
            display: flex;
            align-items: stretch;
            gap: 28px;
            padding: 0 22px;
            border-top: 1px solid #f0f2f5;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .filter-tab {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 52px;
            flex-shrink: 0;
            padding: 12px 1px;
            border-bottom: 3px solid transparent;
            color: #617184;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: color .2s, border-color .2s;
        }

        .filter-tab:hover {
            color: var(--primary);
        }

        .filter-tab.active {
            color: var(--primary);
            font-weight: 800;
            border-bottom-color: var(--primary);
        }

        .filter-tab .count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            background: #f1f4f7;
            border: 1px solid #e8edf2;
            border-radius: 5px;
            color: #596a7d;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-tab.active .count {
            background: #e8f1f9;
            border-color: #d7e5f0;
            color: var(--primary);
        }

        /* ========================================
           DANH SÁCH HAI CỘT
        ======================================== */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 295px;
            align-items: start;
            gap: 22px;
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 19px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .result-count {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        /* ========================================
           THẺ YÊU CẦU
        ======================================== */

        .review-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 35, 69, .045);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            padding: 17px 21px;
            background: var(--primary);
            color: white;
        }

        .review-eyebrow {
            display: block;
            margin-bottom: 3px;
            color: #d7e6f4;
            text-transform: uppercase;
            letter-spacing: .6px;
            font-size: 10px;
            font-weight: bold;
        }

        .review-code {
            font-weight: 800;
            font-size: 17px;
            letter-spacing: .2px;
            overflow-wrap: anywhere;
        }

        .review-number {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: #dce8f2;
        }

        /* ========================================
           TRẠNG THÁI YÊU CẦU
        ======================================== */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 5px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .badge.pending {
            color: #995b00;
            background: #fff0cd;
        }

        .badge.approved {
            color: #156b43;
            background: #dcf6e7;
        }

        .badge.rejected {
            color: #b12335;
            background: #fee5e9;
        }

        .badge.unknown {
            color: #465466;
            background: #e8edf2;
        }

        /* ========================================
           THÔNG TIN YÊU CẦU
        ======================================== */

        .review-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-bottom: 1px solid #edf1f5;
            background: #fbfcfe;
        }

        .meta-item {
            padding: 14px 21px;
        }

        .meta-item + .meta-item {
            border-left: 1px solid #e7edf4;
        }

        .meta-label {
            display: block;
            color: #75869a;
            font-size: 11px;
            margin-bottom: 3px;
        }

        .meta-value {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #34495c;
        }

        .meta-value.amount {
            color: #bc2938;
            font-size: 17px;
        }

        /* ========================================
           LỜI NHẮN VÀ PHẢN HỒI
        ======================================== */

        .review-body {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            padding: 17px 21px 20px;
        }

        .note-box {
            min-width: 0;
            min-height: 103px;
            padding: 13px 15px;
            border: 1px solid #e4eaf1;
            border-radius: 8px;
            background: #f8fafc;
        }

        .note-box.admin {
            background: #f4f9fe;
            border-color: #dce9f4;
        }

        .note-label {
            display: block;
            margin-bottom: 8px;
            font-size: 11px;
            color: var(--primary);
            font-weight: 800;
        }

        .note-text {
            color: #3c4a5b;
            font-size: 12px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .note-text.placeholder {
            color: #8995a4;
            font-style: italic;
        }

        /* ========================================
           NÚT XEM CHI TIẾT
        ======================================== */

        .review-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 13px 21px;
            border-top: 1px solid #edf1f5;
        }

        .review-hint {
            color: var(--muted);
            font-size: 11px;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            min-height: 39px;
            border-radius: 6px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 800;
            transition: background .2s;
        }

        .view-btn:hover {
            background: var(--primary-dark);
        }

        /* ========================================
           HƯỚNG DẪN BÊN PHẢI
        ======================================== */

        .side-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            box-shadow: 0 4px 17px rgba(0, 35, 69, .04);
            overflow: hidden;
            margin-bottom: 17px;
        }

        .side-head {
            background: var(--primary);
            color: white;
            padding: 17px 19px;
            font-weight: 800;
            font-size: 14px;
        }

        .side-body {
            padding: 20px 19px;
        }

        .step {
            display: flex;
            gap: 12px;
            position: relative;
            padding-bottom: 23px;
        }

        .step:last-child {
            padding-bottom: 0;
        }

        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 14px;
            top: 30px;
            bottom: 5px;
            width: 1px;
            background: #dce6ee;
        }

        .step-no {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 6px;
            background: #e8f2fa;
            color: var(--primary);
            font-weight: 800;
            font-size: 12px;
        }

        .step h3 {
            font-size: 12px;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .step p {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.55;
        }

        .legend-title {
            font-size: 14px;
            color: var(--primary);
            font-weight: 800;
            padding: 18px 19px 0;
        }

        .legend-list {
            padding: 10px 19px 17px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 0;
            font-size: 12px;
            color: #536273;
        }

        .legend-row + .legend-row {
            border-top: 1px solid #edf0f4;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-dot.pending {
            background: #e7a632;
        }

        .legend-dot.approved {
            background: var(--success);
        }

        .legend-dot.rejected {
            background: var(--danger);
        }

        .side-help {
            padding: 16px 18px;
            border: 1px solid #e5e9ee;
            background: white;
            border-radius: 10px;
        }

        .side-help strong {
            display: block;
            color: var(--primary);
            font-size: 12px;
            margin-bottom: 6px;
        }

        .side-help p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.65;
        }

        .side-back {
            display: block;
            margin-top: 11px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
        }

        /* ========================================
           DANH SÁCH TRỐNG
        ======================================== */

        .empty {
            padding: 48px 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            text-align: center;
        }

        .empty h3 {
            font-size: 18px;
            color: var(--primary);
            margin-bottom: 7px;
        }

        .empty p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 20px;
        }

        /* ========================================
           PHÂN TRANG
        ======================================== */

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 15px 18px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 12px;
        }

        .pagination a {
            color: var(--primary);
            font-weight: bold;
        }

        .pagination span {
            color: var(--muted);
        }

        .bottom-back {
            display: inline-flex;
            margin-top: 22px;
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        .bottom-back:hover {
            text-decoration: underline;
        }

        /* ========================================
           FOOTER
        ======================================== */

        footer {
            background: #031d33;
            color: white;
            padding: 34px 20px;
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

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 1050px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) 260px;
                gap: 16px;
            }

            .nav-link {
                padding-left: 11px;
                padding-right: 11px;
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

            .sidebar > * {
                margin-bottom: 0;
            }

            .side-help {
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

            .user-name {
                display: none;
            }

            .page-banner {
                min-height: 202px;
            }

            .banner-inner {
                padding: 30px 20px 77px;
            }

            .page-banner h1 {
                font-size: 26px;
            }

            .main {
                padding: 0 14px;
            }

            .page-summary {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px 17px;
            }

            .back-btn {
                width: 100%;
            }

            .filter-header {
                padding: 16px;
            }

            .filter-tabs {
                gap: 22px;
                padding: 0 16px;
            }

            .filter-tab {
                font-size: 12px;
            }

            .review-header {
                padding: 16px;
            }

            .review-meta {
                grid-template-columns: 1fr;
            }

            .meta-item {
                padding: 12px 16px;
            }

            .meta-item + .meta-item {
                border-left: 0;
                border-top: 1px solid #e7edf4;
            }

            .review-body {
                grid-template-columns: 1fr;
                padding: 15px 16px;
            }

            .note-box {
                min-height: 75px;
            }

            .review-footer {
                padding: 14px 16px;
            }

            .view-btn {
                width: 100%;
            }

            .sidebar {
                grid-template-columns: 1fr;
            }

            .side-help {
                grid-column: auto;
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
     HEADER
======================================== --}}

<header class="header">

    <nav class="navbar" aria-label="Menu chính">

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

            <a href="{{ route('tickets.mine') }}" class="nav-link active">
                Lịch sử vé
            </a>

            <a href="{{ route('notifications.index') }}" class="nav-link">
                Thông báo
            </a>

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

                    <button class="logout-btn" type="submit">
                        Đăng xuất
                    </button>
                </form>
            @endauth

        </div>

    </nav>

</header>

{{-- ========================================
     BANNER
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

            <span>Yêu cầu kiểm tra thanh toán</span>

        </div>

        <h1>Yêu cầu kiểm tra thanh toán</h1>

        <p>
            Theo dõi yêu cầu, xem phản hồi từ quản trị viên
            và kiểm tra kết quả xử lý cho từng đơn đặt vé.
        </p>

    </div>

</section>

{{-- ========================================
     NỘI DUNG CHÍNH
======================================== --}}

<main class="main">

    {{-- ========================================
         KHUNG TỔNG QUAN
    ======================================== --}}

    <section class="page-summary">

        <div>
            <h2>Danh sách yêu cầu của bạn</h2>

            <p>
                Tất cả yêu cầu kiểm tra thanh toán
                được quản lý tại đây.
            </p>
        </div>

        <a href="{{ route('tickets.mine') }}" class="back-btn">
            ← Quay lại Lịch sử vé
        </a>

    </section>

    {{-- ========================================
         BỘ LỌC TRẠNG THÁI MỚI
         THAY THẾ 4 Ô THỐNG KÊ CŨ
    ======================================== --}}

    <section class="filter-panel">

        <div class="filter-header">

            <div>
                <h2 class="filter-heading">
                    Trạng thái yêu cầu
                </h2>

                <p class="filter-description">
                    Chọn trạng thái để xem danh sách tương ứng.
                </p>
            </div>

            <span class="filter-total">
                Tổng cộng {{ $counts->sum() }} yêu cầu
            </span>

        </div>

        <nav class="filter-tabs" aria-label="Lọc yêu cầu thanh toán">

            {{-- TẤT CẢ --}}

            <a
                href="{{ route('payment-reviews.mine') }}"
                class="filter-tab {{ !$status ? 'active' : '' }}"
                @if(!$status) aria-current="page" @endif
            >
                Tất cả yêu cầu

                <span class="count">
                    {{ $counts->sum() }}
                </span>
            </a>

            {{-- CHỜ XỬ LÝ --}}

            <a
                href="{{ route('payment-reviews.mine', ['status' => 'pending']) }}"
                class="filter-tab {{ $status === 'pending' ? 'active' : '' }}"
                @if($status === 'pending') aria-current="page" @endif
            >
                Chờ xử lý

                <span class="count">
                    {{ $counts->get('pending', 0) }}
                </span>
            </a>

            {{-- ĐÃ DUYỆT --}}

            <a
                href="{{ route('payment-reviews.mine', ['status' => 'approved']) }}"
                class="filter-tab {{ $status === 'approved' ? 'active' : '' }}"
                @if($status === 'approved') aria-current="page" @endif
            >
                Đã duyệt

                <span class="count">
                    {{ $counts->get('approved', 0) }}
                </span>
            </a>

            {{-- ĐÃ TỪ CHỐI --}}

            <a
                href="{{ route('payment-reviews.mine', ['status' => 'rejected']) }}"
                class="filter-tab {{ $status === 'rejected' ? 'active' : '' }}"
                @if($status === 'rejected') aria-current="page" @endif
            >
                Đã từ chối

                <span class="count">
                    {{ $counts->get('rejected', 0) }}
                </span>
            </a>

        </nav>

    </section>

    {{-- ========================================
         DANH SÁCH + HƯỚNG DẪN
    ======================================== --}}

    <div class="content-grid">

        {{-- CỘT DANH SÁCH --}}

        <section class="review-list">

            <div class="section-heading">

                <div>
                    <h2>Yêu cầu kiểm tra thanh toán</h2>

                    <p>
                        Chọn "Xem chi tiết" để mở thông tin
                        hóa đơn của đơn đặt vé.
                    </p>
                </div>

                <span class="result-count">
                    {{ $reviews->total() }} kết quả
                </span>

            </div>

            {{-- ========================================
                 HIỂN THỊ TỪNG YÊU CẦU
            ======================================== --}}

            @forelse($reviews as $review)

                @php
                    $labels = [
                        'pending' => 'Chờ xử lý',
                        'approved' => 'Đã duyệt',
                        'rejected' => 'Đã từ chối',
                    ];

                    $reviewStatus = in_array(
                        $review->status,
                        ['pending', 'approved', 'rejected'],
                        true
                    )
                        ? $review->status
                        : 'unknown';
                @endphp

                <article class="review-card">

                    {{-- HEADER YÊU CẦU --}}

                    <div class="review-header">

                        <div>

                            <span class="review-eyebrow">
                                Mã đơn đặt vé
                            </span>

                            <div class="review-code">
                                {{ $review->booking_code }}
                            </div>

                            <span class="review-number">
                                Yêu cầu #{{ $review->id }}
                            </span>

                        </div>

                        <span class="badge {{ $reviewStatus }}">
                            {{
                                $labels[$review->status]
                                ?? 'Đang cập nhật'
                            }}
                        </span>

                    </div>

                    {{-- NGÀY GỬI VÀ SỐ TIỀN --}}

                    <div class="review-meta">

                        <div class="meta-item">

                            <span class="meta-label">
                                Ngày gửi yêu cầu
                            </span>

                            <span class="meta-value">
                                {{
                                    \Carbon\Carbon::parse(
                                        $review->created_at
                                    )
                                    ->timezone('Asia/Ho_Chi_Minh')
                                    ->format('d/m/Y H:i')
                                }}
                            </span>

                        </div>

                        <div class="meta-item">

                            <span class="meta-label">
                                Số tiền đơn
                            </span>

                            <span class="meta-value amount">
                                {{
                                    number_format(
                                        $review->expected_amount,
                                        0,
                                        ',',
                                        '.'
                                    )
                                }} đ
                            </span>

                        </div>

                    </div>

                    {{-- LỜI NHẮN VÀ PHẢN HỒI ADMIN --}}

                    <div class="review-body">

                        <div class="note-box">

                            <span class="note-label">
                                Lời nhắn của bạn
                            </span>

                            <div class="note-text">
                                {{
                                    $review->message
                                    ?: 'Không có lời nhắn.'
                                }}
                            </div>

                        </div>

                        <div class="note-box admin">

                            <span class="note-label">
                                Phản hồi của Admin
                            </span>

                            <div class="note-text {{ empty($review->reviewer_note) ? 'placeholder' : '' }}">
                                {{
                                    $review->reviewer_note
                                    ?: 'Chưa có phản hồi.'
                                }}
                            </div>

                        </div>

                    </div>

                    {{-- XEM CHI TIẾT --}}

                    <div class="review-footer">

                        <span class="review-hint">
                            Xem thông tin và lịch sử theo từng đơn
                        </span>

                        <a
                            href="{{ route('payment-reviews.customer', $review->booking_id) }}"
                            class="view-btn"
                        >
                            Xem chi tiết yêu cầu →
                        </a>

                    </div>

                </article>

            @empty

                {{-- DANH SÁCH RỖNG --}}

                <div class="empty">

                    <h3>Chưa có yêu cầu nào</h3>

                    <p>
                        Bạn chưa có yêu cầu kiểm tra thanh toán
                        ở trạng thái đã chọn.
                    </p>

                    <a
                        href="{{ route('tickets.mine') }}"
                        class="view-btn"
                    >
                        Quay lại Lịch sử vé →
                    </a>

                </div>

            @endforelse

            {{-- ========================================
                 PHÂN TRANG
            ======================================== --}}

            @if($reviews->hasPages())

                <nav class="pagination" aria-label="Phân trang yêu cầu">

                    @if($reviews->onFirstPage())

                        <span>
                            ← Trang trước
                        </span>

                    @else

                        <a href="{{ $reviews->previousPageUrl() }}">
                            ← Trang trước
                        </a>

                    @endif

                    <span>
                        Trang {{ $reviews->currentPage() }}
                        /
                        {{ $reviews->lastPage() }}
                    </span>

                    @if($reviews->hasMorePages())

                        <a href="{{ $reviews->nextPageUrl() }}">
                            Trang sau →
                        </a>

                    @else

                        <span>
                            Trang sau →
                        </span>

                    @endif

                </nav>

            @endif

        </section>

        {{-- ========================================
             CỘT HƯỚNG DẪN BÊN PHẢI
        ======================================== --}}

        <aside class="sidebar">

            {{-- QUY TRÌNH --}}

            <div class="side-card">

                <div class="side-head">
                    Quy trình xử lý yêu cầu
                </div>

                <div class="side-body">

                    <div class="step">

                        <div class="step-no">1</div>

                        <div>
                            <h3>Gửi yêu cầu</h3>

                            <p>
                                Khách hàng gửi thông tin cần
                                kiểm tra cho đơn đặt vé.
                            </p>
                        </div>

                    </div>

                    <div class="step">

                        <div class="step-no">2</div>

                        <div>
                            <h3>Quản trị viên kiểm tra</h3>

                            <p>
                                Admin xem hóa đơn, nội dung yêu cầu
                                và thực hiện đối soát.
                            </p>
                        </div>

                    </div>

                    <div class="step">

                        <div class="step-no">3</div>

                        <div>
                            <h3>Xem kết quả</h3>

                            <p>
                                Trạng thái và phản hồi được
                                cập nhật trong danh sách này.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Ý NGHĨA TRẠNG THÁI --}}

            <div class="side-card">

                <div class="legend-title">
                    Ý nghĩa trạng thái
                </div>

                <div class="legend-list">

                    <div class="legend-row">

                        <span class="legend-dot pending"></span>

                        <span>
                            <strong>Chờ xử lý:</strong>
                            Yêu cầu chưa có quyết định.
                        </span>

                    </div>

                    <div class="legend-row">

                        <span class="legend-dot approved"></span>

                        <span>
                            <strong>Đã duyệt:</strong>
                            Admin đã chấp nhận yêu cầu.
                        </span>

                    </div>

                    <div class="legend-row">

                        <span class="legend-dot rejected"></span>

                        <span>
                            <strong>Đã từ chối:</strong>
                            Admin không chấp nhận yêu cầu.
                        </span>

                    </div>

                </div>

            </div>

            {{-- LƯU Ý --}}

            <div class="side-help">

                <strong>Lưu ý về thanh toán</strong>

                <p>
                    Thông tin yêu cầu và phản hồi được lưu
                    theo từng đơn đặt vé. Bạn có thể mở chi
                    tiết để xem hóa đơn và nội dung đã gửi.
                </p>

                <a
                    href="{{ route('tickets.mine') }}"
                    class="side-back"
                >
                    ← Về Lịch sử vé
                </a>

            </div>

        </aside>

    </div>

    {{-- QUAY LẠI --}}

    <a href="{{ route('tickets.mine') }}" class="bottom-back">
        ← Quay lại Lịch sử vé
    </a>

</main>

{{-- ========================================
     FOOTER
======================================== --}}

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
