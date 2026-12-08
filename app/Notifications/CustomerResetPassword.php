<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomerResetPassword extends ResetPassword
{
    /**
     * Gửi email đặt lại mật khẩu bằng tiếng Việt.
     */
    public function toMail($notifiable)
    {
        // Sử dụng đường dẫn đặt lại mật khẩu của Laravel
        $url = $this->resetUrl($notifiable);

        // Lấy thời gian hết hạn token từ cấu hình hiện tại
        $expire = config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('VietJet - Yêu cầu đặt lại mật khẩu')
            ->view('emails.reset-password', [
                'name' => $notifiable->name,
                'url' => $url,
                'expire' => $expire,
            ]);
    }
}
