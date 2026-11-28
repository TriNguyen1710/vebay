
<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

$root = __DIR__;

$views = $root . '/resources/views';

$include = "@include('admin.partials.notifications')";

$apply = in_array('--apply', $argv, true);

if (!is_file($views . '/admin/partials/notifications.blade.php')) {
    exit("Tao file notifications.blade.php truoc.\n");
}

/*
|--------------------------------------------------------------------------
| KIỂM TRA KHỐI CODE CŨ TRƯỚC KHI THAY ĐỔI
|--------------------------------------------------------------------------
*/

function replaceChecked(
    string $source,
    string $pattern,
    string $hash,
    string $replacement
): string
{
    if (preg_match_all($pattern, $source, $matches) !== 1) {
        throw new RuntimeException(
            'Khong tim thay dung khoi code cu.'
        );
    }

    $block = str_replace(
        "\r\n",
        "\n",
        $matches[0][0]
    );

    if (hash('sha256', $block) !== $hash) {
        throw new RuntimeException(
            'Khoi code cu da thay doi. Khong tu dong ghi de.'
        );
    }

    return preg_replace_callback(
        $pattern,
        fn () => $replacement,
        $source,
        1
    );
}

/*
|--------------------------------------------------------------------------
| THÔNG BÁO CŨ TRONG TRANG TỔNG QUAN VÀ QUẢN LÝ VÉ
|--------------------------------------------------------------------------
*/

$legacy = [

    'admin/trang-chu.blade.php' => [

        [
            '~<div class="notification-wrapper">.*?(?=\s*<span class="admin-badge">)~s',
            '572c6f8aee85fe51349ed5e0625a5515282f0d477d8eb942738179fb2c303688',
            $include
        ],

        [
            '~@if\(\$unreadNotificationCount > 0\)\s*<span style=".*?</span>\s*@endif~s',
            '3fd5217a4cd6cfe32f108f4bd823ef6101eaf3c1d503458e72113a4c0fb9ba39',
            ''
        ],

        [
            '~@if\(\$latestUnreadNotification\).*?@endif~s',
            '5783c09db8ca233f6a7cd99dedcfbf71b78eb784ef2a6281dcefdaa364318fac',
            ''
        ],

        [
            '~<script>\s*const notificationButton\b.*?</script>~s',
            'd07a6baedec267dc3e6061217f71477b316adc5d4607efbc12ae5a33c5fa49ed',
            ''
        ],

        [
            '~\$adminNotifications\s*=.*?->count\(\);\s*(?=@endphp)~s',
            '5a389ab511ec2f8ca0d78081ef056d54c663790988771098831ca6cace959d95',
            ''
        ],

        [
            '~@php\s*\$latestUnreadNotification\s*=.*?@endphp~s',
            'c7e785eaa4f34bfc8f2674a5d7b70c618ea09f30ef3c630ceee13cb1c59dd5c2',
            ''
        ],

    ],

    'admin/bookings/index.blade.php' => [

        [
            '~<div class="notification-wrapper">.*?(?=\s*<span class="admin-badge">)~s',
            '6865f0951154cb657b42255abf1cd06a4802ee9925a8677a0dc5a7cadf2bd382',
            $include
        ],

        [
            '~@if\(\$unreadNotificationCount > 0\)\s*<span style=".*?</span>\s*@endif~s',
            '7a1b46b23adfaecdfc1948e7ea36d25bc1fb736fa231351dcb6fe6872243594c',
            ''
        ],

        [
            '~@if\(\$latestUnreadNotification\).*?@endif~s',
            '5783c09db8ca233f6a7cd99dedcfbf71b78eb784ef2a6281dcefdaa364318fac',
            ''
        ],

        [
            '~<script>\s*const notificationButton\b.*?</script>~s',
            '2305c3c7026893f83a7ee6045dd10ef845768bfb93a9d97e735d33a37292ce2e',
            ''
        ],

        [
            '~@php\s*\$unreadNotificationCount\s*=.*?@endphp~s',
            '049d9b0ceb7511c50325d032d46ddd8d74c0fca37ed9e2d8d54592db46c7972c',
            ''
        ],

    ],

];

/*
|--------------------------------------------------------------------------
| TÌM CÁC FILE GIAO DIỆN ADMIN
|--------------------------------------------------------------------------
*/

$files = [];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(
        $views . '/admin',
        FilesystemIterator::SKIP_DOTS
    )
);

foreach ($iterator as $file) {

    if (
        !$file->isFile()
        || !str_ends_with(
            $file->getFilename(),
            '.blade.php'
        )
    ) {
        continue;
    }

    $relative = 'admin/' . str_replace(
        '\\',
        '/',
        substr(
            $file->getPathname(),
            strlen($views . '/admin') + 1
        )
    );

    if (!str_starts_with($relative, 'admin/partials/')) {

        $files[] = $relative;

    }
}

$files[] = 'check-in/lich-su.blade.php';

sort($files);

$changes = [];

/*
|--------------------------------------------------------------------------
| KIỂM TRA VÀ CHUẨN BỊ NỘI DUNG
|--------------------------------------------------------------------------
*/

foreach ($files as $relative) {

    $path = $views . '/' . $relative;

    $source = file_get_contents($path);

    if ($source === false) {

        exit("Khong doc duoc: $relative\n");

    }

    // Không chèn lại nếu đã được đồng bộ.

    if (str_contains($source, $include)) {

        continue;

    }

    // Chỉ sửa các giao diện có thanh topbar.

    if (!str_contains($source, '<header class="topbar">')) {

        if (
            isset($legacy[$relative])
            || $relative === 'check-in/lich-su.blade.php'
        ) {
            exit("Khong tim thay topbar: $relative\n");
        }

        continue;
    }

    if (substr_count($source, '</header>') !== 1) {

        exit("Topbar khong duy nhat: $relative\n");

    }

    $updated = $source;

    try {

        if (isset($legacy[$relative])) {

            foreach (
                $legacy[$relative]
                as [$pattern, $hash, $replacement]
            ) {

                $updated = replaceChecked(
                    $updated,
                    $pattern,
                    $hash,
                    $replacement
                );

            }

        } else {

            $nl = str_contains($source, "\r\n")
                ? "\r\n"
                : "\n";

            $updated = str_replace(
                '</header>',
                '    ' . $include . $nl . '</header>',
                $updated
            );
        }

    } catch (RuntimeException $e) {

        exit(
            "$relative: "
            . $e->getMessage()
            . "\nChua thay doi file nao.\n"
        );

    }

    $changes[$relative] = [
        $source,
        $updated
    ];
}

/*
|--------------------------------------------------------------------------
| HIỂN THỊ DANH SÁCH FILE SẼ CẬP NHẬT
|--------------------------------------------------------------------------
*/

foreach (array_keys($changes) as $relative) {

    echo "Cap nhat: $relative\n";

}

echo 'So file: ' . count($changes) . "\n";

if (!$apply || !$changes) {

    exit(
        $apply
            ? "Khong co file can sua.\n"
            : "Chi kiem tra. Chua ghi file.\n"
    );

}

/*
|--------------------------------------------------------------------------
| SAO LƯU FILE GỐC
|--------------------------------------------------------------------------
*/

$backup = $root
    . '/storage/app/admin-notice-backup-'
    . date('Ymd-His')
    . '-'
    . bin2hex(random_bytes(3));

foreach ($changes as $relative => [$source, $updated]) {

    $target = $backup . '/' . $relative;

    if (
        !is_dir(dirname($target))
        && !mkdir(dirname($target), 0777, true)
    ) {

        exit("Khong tao duoc backup.\n");

    }

    if (
        file_put_contents(
            $target,
            $source,
            LOCK_EX
        ) !== strlen($source)
    ) {

        exit("Backup that bai. Chua sua giao dien.\n");

    }
}

/*
|--------------------------------------------------------------------------
| KIỂM TRA FILE CHƯA BỊ THAY ĐỔI TRONG LÚC SAO LƯU
|--------------------------------------------------------------------------
*/

foreach ($changes as $relative => [$source, $updated]) {

    if (
        file_get_contents(
            $views . '/' . $relative
        ) !== $source
    ) {

        exit(
            "File da thay doi sau khi kiem tra: $relative\n"
        );

    }
}

/*
|--------------------------------------------------------------------------
| CẬP NHẬT GIAO DIỆN
|--------------------------------------------------------------------------
*/

foreach ($changes as $relative => [$source, $updated]) {

    if (
        file_put_contents(
            $views . '/' . $relative,
            $updated,
            LOCK_EX
        ) !== strlen($updated)
    ) {

        foreach (
            $changes as $name => [$original, $new]
        ) {

            file_put_contents(
                $views . '/' . $name,
                $original,
                LOCK_EX
            );

        }

        exit(
            "Ghi file that bai. Da thu khoi phuc tu backup: $backup\n"
        );

    }
}

echo "Hoan thanh. Backup: $backup\n";
