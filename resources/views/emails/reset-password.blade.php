
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>VietJet - Đặt lại mật khẩu</title>

</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #eef3f7;
    font-family: Arial, Helvetica, sans-serif;
    color: #1d2c38;
">

<table width="100%"
       cellpadding="0"
       cellspacing="0"
       border="0"
       role="presentation"
       style="background-color: #eef3f7;">

    <tr>

        <td align="center" style="padding: 35px 15px;">

            <table width="100%"
                   cellpadding="0"
                   cellspacing="0"
                   border="0"
                   role="presentation"
                   style="
                       max-width: 600px;
                       background-color: #ffffff;
                       border-radius: 16px;
                       overflow: hidden;
                       border: 1px solid #dbe4ea;
                   ">

                <!-- LOGO VIETJET -->

                <tr>

                    <td align="center"
                        style="
                            background-color: #003b70;
                            padding: 30px 20px;
                        ">

                        <div style="
                            font-size: 34px;
                            font-weight: 800;
                            letter-spacing: -1px;
                            color: #ffffff;
                        ">

                            Viet<span style="color: #f6b800;">Jet</span>

                        </div>

                        <div style="
                            margin-top: 10px;
                            font-size: 11px;
                            letter-spacing: 1.5px;
                            color: #dce9f4;
                        ">

                            HỆ THỐNG ĐẶT VÉ MÁY BAY

                        </div>

                    </td>

                </tr>

                <!-- ĐƯỜNG KẺ MÀU VÀNG -->

                <tr>

                    <td style="
                        background-color: #f6b800;
                        height: 5px;
                        font-size: 0;
                        line-height: 0;
                    ">
                        &nbsp;
                    </td>

                </tr>

                <!-- NỘI DUNG EMAIL -->

                <tr>

                    <td style="padding: 35px 30px;">

                        <h1 style="
                            margin: 0 0 25px;
                            font-size: 25px;
                            color: #003b70;
                            line-height: 1.4;
                        ">

                            Yêu cầu đặt lại mật khẩu

                        </h1>

                        <p style="
                            font-size: 15px;
                            font-weight: bold;
                            line-height: 1.7;
                        ">

                            Xin chào {{ $name }}!

                        </p>

                        <p style="
                            font-size: 14px;
                            line-height: 1.8;
                            color: #526574;
                        ">

                            Chúng tôi nhận được yêu cầu
                            đặt lại mật khẩu cho tài khoản
                            của bạn trên hệ thống VietJet.

                        </p>

                        <p style="
                            font-size: 14px;
                            line-height: 1.8;
                            color: #526574;
                        ">

                            Vui lòng nhấn vào nút bên dưới
                            để tạo mật khẩu mới và tiếp tục
                            sử dụng các dịch vụ của VietJet.

                        </p>

                        <!-- NÚT ĐẶT LẠI MẬT KHẨU -->

                        <table width="100%"
                               cellpadding="0"
                               cellspacing="0"
                               border="0"
                               role="presentation">

                            <tr>

                                <td align="center"
                                    style="padding: 25px 0;">

                                    <a href="{{ $url }}"
                                       style="
                                           display: inline-block;
                                           padding: 15px 40px;
                                           background-color: #f6b800;
                                           color: #002846;
                                           font-size: 15px;
                                           font-weight: bold;
                                           text-decoration: none;
                                           border-radius: 8px;
                                       ">

                                        Đặt lại mật khẩu

                                    </a>

                                </td>

                            </tr>

                        </table>

                        <!-- THỜI GIAN HẾT HẠN -->

                        <div style="
                            background-color: #eef4f8;
                            border-left: 4px solid #003b70;
                            border-radius: 6px;
                            padding: 15px;
                            margin: 10px 0 25px;
                            color: #003b70;
                            font-size: 13px;
                            line-height: 1.7;
                        ">

                            <strong>Lưu ý:</strong>

                            Đường dẫn đặt lại mật khẩu
                            chỉ có hiệu lực trong
                            <strong>{{ $expire }} phút</strong>
                            kể từ khi gửi yêu cầu.

                        </div>

                        <p style="
                            font-size: 14px;
                            line-height: 1.8;
                            color: #526574;
                        ">

                            Nếu bạn không yêu cầu đặt lại
                            mật khẩu, vui lòng bỏ qua email
                            này. Mật khẩu hiện tại của bạn
                            sẽ không bị thay đổi.

                        </p>

                        <p style="
                            margin-top: 28px;
                            font-size: 14px;
                            line-height: 1.8;
                            color: #526574;
                        ">

                            Trân trọng,

                            <br>

                            <strong style="color: #003b70;">
                                Đội ngũ hỗ trợ VietJet
                            </strong>

                        </p>

                        <!-- ĐƯỜNG DẪN DỰ PHÒNG -->

                        <div style="
                            margin-top: 30px;
                            padding-top: 20px;
                            border-top: 1px solid #dbe4ea;
                        ">

                            <p style="
                                font-size: 12px;
                                line-height: 1.7;
                                color: #788797;
                            ">

                                Nếu bạn không thể nhấn vào
                                nút Đặt lại mật khẩu, vui lòng
                                sao chép đường dẫn bên dưới
                                và dán vào trình duyệt:

                            </p>

                            <a href="{{ $url }}"
                               style="
                                   font-size: 12px;
                                   color: #003b70;
                                   word-break: break-all;
                                   line-height: 1.7;
                               ">

                                {{ $url }}

                            </a>

                        </div>

                    </td>

                </tr>

                <!-- FOOTER EMAIL -->

                <tr>

                    <td align="center"
                        style="
                            padding: 25px 20px;
                            background-color: #f5f8fa;
                            border-top: 1px solid #dbe4ea;
                        ">

                        <p style="
                            margin: 0 0 8px;
                            color: #003b70;
                            font-size: 13px;
                            font-weight: bold;
                        ">

                            VietJet - Hệ thống đặt vé máy bay

                        </p>

                        <p style="
                            margin: 0;
                            color: #788797;
                            font-size: 11px;
                            line-height: 1.7;
                        ">

                            Đây là email tự động từ hệ thống.

                            <br>

                            Vui lòng không trả lời email này.

                        </p>

                        <p style="
                            margin: 12px 0 0;
                            color: #96a1a9;
                            font-size: 11px;
                        ">

                            &copy; {{ date('Y') }} VietJet.

                        </p>

                    </td>

                </tr>

            </table>

        </td>

    </tr>

</table>

</body>
</html>
