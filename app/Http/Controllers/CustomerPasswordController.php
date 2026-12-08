<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\CustomerResetPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class CustomerPasswordController extends Controller
{
    /**
     * Hiển thị trang quên mật khẩu.
     */
    public function showForgotPassword()
    {
        return view('auth.quen-mat-khau');
    }

    /**
     * Gửi đường dẫn đặt lại mật khẩu qua email.
     * Chỉ cho phép khách hàng và nhân viên.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email|max:255',
            ],
            [
                'email.required' => 'Vui lòng nhập email.',
                'email.email' => 'Email không đúng định dạng.',
                'email.max' => 'Email không được vượt quá 255 ký tự.',
            ]
        );

        // Kiểm tra và chặn tài khoản admin
        $isAdmin = User::where('email', $request->email)
            ->where('role', 'admin')
            ->exists();

        if ($isAdmin) {
            return back()
                ->withErrors([
                    'email' => 'Tài khoản quản trị viên không được phép sử dụng chức năng quên mật khẩu.',
                ])
                ->onlyInput('email');
        }

        // Gửi email cho khách hàng hoặc nhân viên
        try {

           $status = Password::broker('users')->sendResetLink(
    [
        'email' => $request->email,
        'role' => ['user', 'nhanvien'],
    ],
    function (User $user, string $token) {

        $user->notify(
            new CustomerResetPassword($token)
        );

        return Password::RESET_LINK_SENT;
    }
);

        } catch (\Exception $e) {

            report($e);

            return back()
                ->withErrors([
                    'email' => 'Không thể gửi email lúc này. Vui lòng thử lại sau.',
                ])
                ->onlyInput('email');
        }

        // Thông báo nếu yêu cầu được gửi quá nhanh
        if ($status === Password::RESET_THROTTLED) {

            return back()
                ->withErrors([
                    'email' => 'Bạn vừa gửi yêu cầu đặt lại mật khẩu. Vui lòng đợi một lúc rồi thử lại.',
                ])
                ->onlyInput('email');
        }

        return back()->with(
            'success',
            'Nếu email thuộc tài khoản khách hàng hoặc nhân viên đã đăng ký, hệ thống sẽ gửi đường dẫn đặt lại mật khẩu. Vui lòng kiểm tra hộp thư và thư rác.'
        );
    }

    /**
     * Hiển thị trang đặt lại mật khẩu.
     */
    public function showResetPassword(
        Request $request,
        string $token
    ) {
        return view('auth.dat-lai-mat-khau', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Xử lý cập nhật mật khẩu mới.
     */
    public function resetPassword(Request $request)
    {
        $request->validate(
            [
                'token' => 'required|string',

                'email' => 'required|email|max:255',

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'max:72',
                    'confirmed',

                    function ($attribute, $value, $fail) {
                        if (strlen($value) > 72) {
                            $fail('Mật khẩu không được vượt quá 72 byte.');
                        }
                    },
                ],
            ],
            [
                'token.required' => 'Đường dẫn đặt lại mật khẩu không hợp lệ.',

                'email.required' => 'Vui lòng nhập email.',

                'email.email' => 'Email không đúng định dạng.',

                'email.max' => 'Email không được vượt quá 255 ký tự.',

                'password.required' => 'Vui lòng nhập mật khẩu mới.',

                'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',

                'password.max' => 'Mật khẩu không được vượt quá 72 ký tự.',

                'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            ]
        );

        // Kiểm tra và chặn admin khi đặt lại mật khẩu
        $isAdmin = User::where('email', $request->email)
            ->where('role', 'admin')
            ->exists();

        if ($isAdmin) {
            return back()
                ->withErrors([
                    'email' => 'Tài khoản quản trị viên không được phép đặt lại mật khẩu bằng chức năng này.',
                ])
                ->onlyInput('email');
        }

        // Chỉ cho phép khách hàng và nhân viên đặt lại mật khẩu
        $status = Password::broker('users')->reset(
            [
                'email' => $request->email,

                'password' => $request->password,

                'password_confirmation' => $request->password_confirmation,

                'token' => $request->token,

                'role' => ['user', 'nhanvien'],
            ],
            function (User $user, string $password) {

                $user->forceFill([
                    'password' => Hash::make($password),

                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // Đặt lại mật khẩu thành công
        if ($status === Password::PASSWORD_RESET) {

            return redirect()
                ->route('dang-nhap')
                ->with(
                    'success',
                    'Đặt lại mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.'
                );
        }

        // Token không hợp lệ hoặc đã hết hạn
        return back()
            ->withErrors([
                'email' => 'Đường dẫn đặt lại mật khẩu không hợp lệ hoặc đã hết hạn. Vui lòng yêu cầu đường dẫn mới.',
            ])
            ->onlyInput('email');
    }
}
