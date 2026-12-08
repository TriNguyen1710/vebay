
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <title>Đặt lại mật khẩu - VietJet</title>

    <style>
        :root {
            --primary: #003b70;
            --primary-dark: #002846;
            --primary-soft: #0b5d96;
            --secondary: #f6b800;
            --secondary-dark: #d89f00;
            --text: #1d2c38;
            --muted: #6f7d88;
            --border: #dbe4ea;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(
                135deg, #eaf1f6, #f8fafc, #edf3f7
            );
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        input, button {
            font-family: inherit;
        }

        /* KHUNG GIAO DIỆN */

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .auth-shell {
            width: 100%;
            max-width: 1180px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(16, 44, 67, 0.16);
        }

        /* GIAO DIỆN BÊN TRÁI */

        .visual {
            position: relative;
            padding: 42px 46px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    rgba(0, 36, 67, 0.97),
                    rgba(0, 59, 112, 0.68)
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=88');

            background-size: cover;
            background-position: center;
        }

        .visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(0, 19, 35, 0.38),
                transparent 48%
            );
            pointer-events: none;
        }

        .visual > * {
            position: relative;
            z-index: 2;
        }

        .brand {
            display: inline-block;
            width: fit-content;
            color: #ffffff;
            font-size: 33px;
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .brand span {
            color: var(--secondary);
        }

        .visual-main {
            max-width: 500px;
            margin-bottom: 40px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 18px;
            padding: 7px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
        }

        .visual h1 {
            max-width: 480px;
            font-size: 43px;
            line-height: 1.13;
            margin-bottom: 18px;
            letter-spacing: -0.8px;
        }

        .visual-description {
            max-width: 450px;
            color: #e3edf4;
            font-size: 14px;
            line-height: 1.75;
        }

        .benefits {
            display: grid;
            gap: 13px;
            margin-top: 30px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #f3f8fb;
            font-size: 13px;
        }

        .benefit-line {
            width: 26px;
            height: 2px;
            background: var(--secondary);
            flex-shrink: 0;
        }

        .visual-bottom {
            color: #c5d5df;
            font-size: 11px;
            line-height: 1.6;
        }

        /* GIAO DIỆN BÊN PHẢI */

        .form-side {
            padding: 38px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(
                180deg, #ffffff, #fbfcfd
            );
        }

        .mobile-logo {
            display: none;
            color: var(--primary);
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .mobile-logo span {
            color: var(--secondary);
        }

        .back {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            margin-bottom: 24px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        .back:hover {
            text-decoration: underline;
        }

        .form-accent {
            width: 46px;
            height: 4px;
            margin-bottom: 16px;
            border-radius: 10px;
            background: var(--secondary);
        }

        .form-heading {
            margin-bottom: 23px;
        }

        .small-title {
            color: var(--secondary-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
            margin-bottom: 8px;
        }

        .form-heading h2 {
            color: var(--primary-dark);
            font-size: 31px;
            margin-bottom: 9px;
            letter-spacing: -0.4px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* THÔNG BÁO LỖI */

        .error-box {
            padding: 13px 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff2f3;
            border: 1px solid #f1c6ca;
            border-left: 4px solid #dc3545;
            color: #8b2430;
            font-size: 12px;
            line-height: 1.7;
        }

        .error-box strong {
            display: block;
            margin-bottom: 5px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #374956;
            font-size: 12px;
            font-weight: 700;
        }

        .required {
            color: #dc3545;
        }

        input {
            width: 100%;
            height: 47px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #ffffff;
            color: #273846;
            font-size: 13px;
            transition: 0.2s;
        }

        input::placeholder {
            color: #a5afb6;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-soft);
            box-shadow: 0 0 0 3px rgba(0, 91, 150, 0.08);
        }

        input[readonly] {
            background: #eef4f8;
            color: #657786;
        }

        /* HIỆN / ẨN MẬT KHẨU */

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 72px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--primary-soft);
        }

        .password-hint {
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.5;
        }

        /* NÚT ĐẶT LẠI MẬT KHẨU */

        .submit-btn {
            width: 100%;
            min-height: 48px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: var(--secondary);
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: #ffc519;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(246, 184, 0, 0.25);
        }

        .register-box {
            margin-top: 23px;
            padding-top: 19px;
            border-top: 1px solid #e8edf1;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .register-box a {
            color: var(--primary);
            font-weight: 800;
        }

        .register-box a:hover {
            text-decoration: underline;
        }

        .note {
            margin-top: 15px;
            color: #788797;
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        /* GIAO DIỆN ĐIỆN THOẠI */

        @media (max-width: 900px) {
            .auth-shell {
                max-width: 620px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .visual {
                display: none;
            }

            .form-side {
                padding: 38px 34px;
            }

            .mobile-logo {
                display: block;
            }
        }

        @media (max-width: 520px) {
            .page {
                padding: 0;
            }

            .auth-shell {
                min-height: 100vh;
                border-radius: 0;
            }

            .form-side {
                padding: 28px 20px;
            }

            .form-heading h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="auth-shell">

        {{-- GIAO DIỆN BÊN TRÁI --}}

        <section class="visual">

            <a href="{{ route('trang-chu') }}" class="brand">
                Viet<span>Jet</span>
            </a>

            <div class="visual-main">

                <span class="eyebrow">
                    VIETJET ACCOUNT
                </span>

                <h1>
                    Bắt đầu lại với mật khẩu mới
                </h1>

                <p class="visual-description">
                    Tạo mật khẩu mới để bảo vệ tài khoản,
                    quản lý vé máy bay và tiếp tục sử dụng
                    các dịch vụ trên VietJet.
                </p>

                <div class="benefits">

                    <div class="benefit">
                        <span class="benefit-line"></span>
                        <span>Đặt lại mật khẩu an toàn</span>
                    </div>

                    <div class="benefit">
                        <span class="benefit-line"></span>
                        <span>Bảo vệ thông tin cá nhân</span>
                    </div>

                    <div class="benefit">
                        <span class="benefit-line"></span>
                        <span>Tiếp tục hành trình của bạn</span>
                    </div>

                </div>

            </div>

            <div class="visual-bottom">
                Website đặt vé máy bay tích hợp nhận diện khuôn mặt
            </div>

        </section>

        {{-- GIAO DIỆN BÊN PHẢI --}}

        <section class="form-side">

            <a href="{{ route('trang-chu') }}" class="mobile-logo">
                Viet<span>Jet</span>
            </a>

            <a href="{{ route('dang-nhap') }}" class="back">
                &larr; Quay lại đăng nhập
            </a>

            <div class="form-accent"></div>

            <div class="form-heading">

                <div class="small-title">
                    TÀI KHOẢN VIETJET
                </div>

                <h2>Đặt lại mật khẩu</h2>

                <p>
                    Vui lòng nhập mật khẩu mới và xác nhận
                    mật khẩu để khôi phục quyền truy cập
                    tài khoản của bạn.
                </p>

            </div>

            {{-- THÔNG BÁO LỖI --}}

            @if($errors->any())

                <div class="error-box" role="alert">

                    <strong>
                        Không thể đặt lại mật khẩu.
                    </strong>

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif

            {{-- FORM ĐẶT LẠI MẬT KHẨU --}}

            <form action="{{ route('password.update') }}" method="POST">

                @csrf

                {{-- TOKEN BẢO MẬT --}}

                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >

                {{-- EMAIL --}}

                <div class="form-group">

                    <label for="email">
                        Email
                        <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        autocomplete="email"
                        required
                        readonly
                    >

                </div>

                {{-- MẬT KHẨU MỚI --}}

                <div class="form-group">

                    <label for="password">
                        Mật khẩu mới
                        <span class="required">*</span>
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Nhập mật khẩu mới"
                            autocomplete="new-password"
                            minlength="8"
                            maxlength="72"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Hiện hoặc ẩn mật khẩu mới"
                            aria-pressed="false"
                        >
                            HIỆN
                        </button>

                    </div>

                    <div class="password-hint">
                        Mật khẩu phải có ít nhất 8 ký tự.
                    </div>

                </div>

                {{-- XÁC NHẬN MẬT KHẨU MỚI --}}

                <div class="form-group">

                    <label for="password_confirmation">
                        Xác nhận mật khẩu mới
                        <span class="required">*</span>
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Nhập lại mật khẩu mới"
                            autocomplete="new-password"
                            minlength="8"
                            maxlength="72"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation"
                            aria-label="Hiện hoặc ẩn mật khẩu xác nhận"
                            aria-pressed="false"
                        >
                            HIỆN
                        </button>

                    </div>

                </div>

                {{-- NÚT ĐẶT LẠI MẬT KHẨU --}}

                <button type="submit" class="submit-btn">
                    Đặt lại mật khẩu
                </button>

            </form>

            <div class="register-box">

                Đường dẫn đã hết hạn?

                <a href="{{ route('password.request') }}">
                    Gửi lại đường dẫn
                </a>

            </div>

            <div class="note">

                Mật khẩu mới sẽ được mã hóa trước khi
                lưu vào hệ thống.

                <br>

                Vui lòng không chia sẻ mật khẩu với bất kỳ ai.

            </div>

        </section>

    </div>

</div>

{{-- JAVASCRIPT HIỆN / ẨN MẬT KHẨU --}}

<script>

    document.querySelectorAll('.toggle-password')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const input = document.getElementById(
                    this.dataset.target
                );

                const isHidden = input.type === 'password';

                input.type = isHidden
                    ? 'text'
                    : 'password';

                this.textContent = isHidden
                    ? 'ẨN'
                    : 'HIỆN';

                this.setAttribute(
                    'aria-pressed',
                    isHidden ? 'true' : 'false'
                );

            });

        });

</script>

</body>
</html>
