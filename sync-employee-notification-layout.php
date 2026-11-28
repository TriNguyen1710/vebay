
<?php

// Chay tai thu muc goc vebay, cung cap voi artisan.
if (PHP_SAPI !== 'cli') {
    exit;
}

$root = __DIR__;

$views = $root . '/resources/views';

$apply = in_array('--apply', $argv, true);

$staff = "@include('nhanvien.partials.notifications')";

$admin = "@include('admin.partials.notifications')";

$marker = 'data-vj-staff-notice-layout="1"';

$actions = 'display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-shrink:0;';

/*
|--------------------------------------------------------------------------
| DANH SÁCH TOÀN BỘ GIAO DIỆN NHÂN VIÊN
|--------------------------------------------------------------------------
*/

$files = [

    'nhanvien/trang-chu.blade.php'
        => 'badge',

    'nhanvien/tra-cuu-ve.blade.php'
        => 'badge',

    'nhanvien/hanh-khach-chua-kiem-tra.blade.php'
        => 'badge',

    'nhanvien/danh-sach-chuyen-bay.blade.php'
        => 'badge',

    'nhanvien/hanh-khach-chuyen-bay.blade.php'
        => 'badge',

    'nhanvien/thong-ke-ve.blade.php'
        => 'badge',

    'nhanvien/nhan-dien-khuon-mat.blade.php'
        => 'face',

    'nhanvien/thong-tin-ca-nhan.blade.php'
        => 'profile',

    'nhanvien/chon-cach-xac-nhan.blade.php'
        => 'body',

    'nhanvien/xac-nhan-thu-cong.blade.php'
        => 'body',

    'check-in/lich-su.blade.php'
        => 'shared',

];

/*
|--------------------------------------------------------------------------
| KIỂM TRA FILE THÔNG BÁO DÙNG CHUNG
|--------------------------------------------------------------------------
*/

if (
    !is_file(
        $views . '/nhanvien/partials/notifications.blade.php'
    )
    ||
    !is_file(
        $views . '/admin/partials/notifications.blade.php'
    )
) {

    exit(
        "Thieu file notifications.blade.php cua nhan vien hoac admin. Chua sua file nao.\n"
    );

}

/*
|--------------------------------------------------------------------------
| CHỈ THAY ĐỔI ĐÚNG MỘT KHỐI CODE
|--------------------------------------------------------------------------
*/

function replaceOnce(
    string $pattern,
    callable $fn,
    string $source
): string {

    if (
        preg_match_all(
            $pattern,
            $source
        ) !== 1
    ) {

        throw new RuntimeException(
            'Khong tim thay duy nhat khoi giao dien can sua.'
        );

    }

    $result = preg_replace_callback(
        $pattern,
        $fn,
        $source,
        1
    );

    if ($result === null) {

        throw new RuntimeException(
            'Loi xu ly khoi giao dien.'
        );

    }

    return $result;
}

/*
|--------------------------------------------------------------------------
| ĐỒNG BỘ GIAO DIỆN THÔNG BÁO
|--------------------------------------------------------------------------
*/

function updateView(
    string $source,
    string $kind,
    string $staff,
    string $admin,
    string $marker,
    string $actions
): string {

    $nl = str_contains($source, "\r\n")
        ? "\r\n"
        : "\n";

    /*
     * Không chèn trùng đối với file đã sửa.
     */

    if (str_contains($source, $marker)) {

        if (
            substr_count($source, $marker) !== 1
            ||
            substr_count($source, $staff) !== 1
        ) {

            throw new RuntimeException(
                'Khoi thong bao da sua khong hop le.'
            );

        }

        return $source;
    }

    if (substr_count($source, $staff) > 1) {

        throw new RuntimeException(
            'Phat hien include nhan vien bi trung.'
        );

    }

    $staffQuoted = preg_quote(
        $staff,
        '~'
    );

    $adminQuoted = preg_quote(
        $admin,
        '~'
    );

    /*
    |--------------------------------------------------------------------------
    | TRANG KHÔNG CÓ THANH TOPBAR
    |--------------------------------------------------------------------------
    |
    | Chọn cách xác nhận.
    | Xác nhận hành khách thủ công.
    |
    */

    if ($kind === 'body') {

        if (str_contains($source, $staff)) {

            $wrapper =
                '~(<body>)[ \t\r\n]*<div\s+style="\s*display\s*:\s*flex\s*;\s*justify-content\s*:\s*flex-end\s*;\s*padding\s*:\s*12px\s+24px\s*;?\s*"\s*>\s*'
                . $staffQuoted
                . '\s*</div>~';

            $plain =
                '~(<body>)\s*'
                . $staffQuoted
                . '~';

            if (preg_match($wrapper, $source)) {

                $source = replaceOnce(
                    $wrapper,
                    fn ($m) => $m[1],
                    $source
                );

            } else {

                $source = replaceOnce(
                    $plain,
                    fn ($m) => $m[1],
                    $source
                );

            }

        }

        $out = replaceOnce(

            '~<body>~',

            fn ($m) =>
                $m[0]
                . $nl
                . '<div '
                . $marker
                . ' style="display:flex;justify-content:flex-end;padding:12px 24px;">'
                . $nl
                . '    '
                . $staff
                . $nl
                . '</div>'
                . $nl,

            $source

        );

    } else {

        /*
        |--------------------------------------------------------------------------
        | CÁC TRANG CÓ THANH TOPBAR
        |--------------------------------------------------------------------------
        */

        $out = replaceOnce(

            '~(<header class="topbar">)(.*?)(</header>)~s',

            function ($m) use (
                $kind,
                $staff,
                $admin,
                $marker,
                $actions,
                $nl,
                $staffQuoted,
                $adminQuoted
            ) {

                $body = $m[2];

                /*
                 * Chỉ bỏ dòng include thông báo cũ.
                 * Không xóa nội dung chức năng.
                 */

                $body = preg_replace(
                    '~^[ \t]*'
                    . $staffQuoted
                    . '[ \t]*\r?\n~m',
                    '',
                    $body
                );

                $body = preg_replace(
                    '~[ \t]*'
                    . $staffQuoted
                    . '[ \t]*$~',
                    '',
                    $body
                );

                if (
                    $body === null
                    ||
                    str_contains($body, $staff)
                ) {

                    throw new RuntimeException(
                        'Include nam trong khoi tuy chinh. Khong ghi de.'
                    );

                }

                /*
                 * Gom các thành phần bên phải
                 * vào cùng một khung.
                 */

                $group = function (
                    string $existing = ''
                ) use (
                    $marker,
                    $actions,
                    $staff,
                    $nl
                ): string {

                    return '<div '
                        . $marker
                        . ' style="'
                        . $actions
                        . '">'
                        . $nl
                        . (
                            $existing !== ''
                                ? $existing . $nl
                                : ''
                        )
                        . '    '
                        . $staff
                        . $nl
                        . '</div>';

                };

                /*
                |--------------------------------------------------------------------------
                | TRANG THÔNG TIN CÁ NHÂN
                |--------------------------------------------------------------------------
                */

                if ($kind === 'profile') {

                    if (
                        !preg_match(
                            '~^\s*<h1>.*?</h1>\s*<p>.*?</p>\s*$~s',
                            $body
                        )
                    ) {

                        throw new RuntimeException(
                            'Header thong tin ca nhan da thay doi.'
                        );

                    }

                    $body =
                        $nl
                        . '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">'
                        . $nl
                        . '<div>'
                        . $body
                        . '</div>'
                        . $nl
                        . $group()
                        . $nl
                        . '</div>'
                        . $nl;

                /*
                |--------------------------------------------------------------------------
                | TRANG LỊCH SỬ CHECK-IN DÙNG CHUNG
                |--------------------------------------------------------------------------
                |
                | Giữ chuông thông báo Admin.
                | Bổ sung chuông thông báo nhân viên.
                |
                */

                } elseif ($kind === 'shared') {

                    $body = preg_replace(
                        '~^[ \t]*'
                        . $adminQuoted
                        . '[ \t]*\r?\n~m',
                        '',
                        $body
                    );

                    $body = preg_replace(
                        '~[ \t]*'
                        . $adminQuoted
                        . '[ \t]*$~',
                        '',
                        $body
                    );

                    $body = replaceOnce(

                        '~(<a class="button secondary" href="[^\"]+">.*?</a>)(?=\s*$)~s',

                        fn ($a) => $group(
                            $a[1]
                            . $nl
                            . '    '
                            . $admin
                        ),

                        $body

                    );

                /*
                |--------------------------------------------------------------------------
                | CÁC TRANG NHÂN VIÊN CÒN LẠI
                |--------------------------------------------------------------------------
                */

                } else {

                    $pattern = $kind === 'face'

                        ? '~(<div class="employee-label">.*?</div>)(?=\s*$)~s'

                        : '~(<span class="employee-badge">.*?</span>)(?=\s*$)~s';

                    $body = replaceOnce(

                        $pattern,

                        fn ($a) => $group($a[1]),

                        $body

                    );

                }

                return $m[1]
                    . $body
                    . $m[3];

            },

            $source

        );

    }

    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA SAU KHI CHỈNH SỬA
    |--------------------------------------------------------------------------
    */

    if (
        substr_count($out, $staff) !== 1

        ||

        substr_count($out, $marker) !== 1

        ||

        (
            $kind === 'shared'
            &&
            substr_count($out, $admin) !== 1
        )
    ) {

        throw new RuntimeException(
            'So luong include sau khi sua khong dung.'
        );

    }

    return $out;
}

/*
|--------------------------------------------------------------------------
| ĐỌC TOÀN BỘ FILE TRƯỚC KHI CHỈNH SỬA
|--------------------------------------------------------------------------
*/

$changes = [];

try {

    foreach ($files as $relative => $kind) {

        $path = $views . '/' . $relative;

        if (
            !is_file($path)
            ||
            ($old = file_get_contents($path)) === false
        ) {

            throw new RuntimeException(
                'Khong doc duoc: ' . $relative
            );

        }

        try {

            $new = updateView(
                $old,
                $kind,
                $staff,
                $admin,
                $marker,
                $actions
            );

        } catch (Throwable $e) {

            throw new RuntimeException(
                $relative
                . ': '
                . $e->getMessage()
            );

        }

        if ($old !== $new) {

            $changes[$relative] = [
                $old,
                $new
            ];

            echo "Cap nhat: $relative\n";

        }

    }

    echo 'So file can sua: '
        . count($changes)
        . "\n";

    /*
    |--------------------------------------------------------------------------
    | CHẾ ĐỘ KIỂM TRA
    |--------------------------------------------------------------------------
    |
    | Chưa thay đổi bất kỳ file nào.
    |
    */

    if (!$apply || !$changes) {

        echo $apply

            ? "Khong co file can sua.\n"

            : "Chi kiem tra. Chua ghi file.\n";

        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | SAO LƯU TOÀN BỘ FILE GỐC
    |--------------------------------------------------------------------------
    */

    $backup = $root
        . '/storage/app/employee-notice-layout-backup-'
        . date('Ymd-His')
        . '-'
        . bin2hex(random_bytes(3));

    foreach (
        $changes
        as $relative => [$old, $new]
    ) {

        $dest = $backup . '/' . $relative;

        if (

            (
                !is_dir(dirname($dest))
                &&
                !mkdir(
                    dirname($dest),
                    0777,
                    true
                )
            )

            ||

            file_put_contents(
                $dest,
                $old,
                LOCK_EX
            ) !== strlen($old)

        ) {

            throw new RuntimeException(
                'Khong sao luu duoc: '
                . $relative
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | KIỂM TRA FILE GỐC CHƯA BỊ THAY ĐỔI
    |--------------------------------------------------------------------------
    */

    foreach (
        $changes
        as $relative => [$old, $new]
    ) {

        if (
            file_get_contents(
                $views . '/' . $relative
            ) !== $old
        ) {

            throw new RuntimeException(
                'File vua thay doi: '
                . $relative
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | GHI CODE GIAO DIỆN ĐÃ CHỈNH SỬA
    |--------------------------------------------------------------------------
    */

    $written = [];

    foreach (
        $changes
        as $relative => [$old, $new]
    ) {

        $written[] = $relative;

        if (

            file_put_contents(
                $views . '/' . $relative,
                $new,
                LOCK_EX
            ) !== strlen($new)

        ) {

            /*
             * Nếu ghi file thất bại,
             * thử khôi phục file gốc.
             */

            foreach ($written as $name) {

                file_put_contents(
                    $views . '/' . $name,
                    $changes[$name][0],
                    LOCK_EX
                );

            }

            throw new RuntimeException(
                'Ghi file that bai. Kiem tra backup: '
                . $backup
            );

        }

    }

    echo "Hoan thanh. Backup: $backup\n";

} catch (Throwable $e) {

    fwrite(
        STDERR,
        'Dung: '
        . $e->getMessage()
        . "\n"
    );

    exit(1);

}
