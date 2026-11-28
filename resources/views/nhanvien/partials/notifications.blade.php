
@if(auth()->check() && auth()->user()->role === 'nhanvien')

@php
    $vjStaffQuery = \App\Models\Notification::where(
        'user_id',
        auth()->id()
    );

    $vjStaffUnread = (clone $vjStaffQuery)
        ->where('status', 'unread')
        ->get(['title', 'ticket_id']);

    $vjStaffTotal = $vjStaffUnread->count();

    $vjStaffItems = (clone $vjStaffQuery)
        ->orderByRaw(
            "CASE WHEN status = 'unread' THEN 0 ELSE 1 END"
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->take(15)
        ->get();

    $vjStaffSections =
        \App\Http\Controllers\NhanVien\EmployeeNotificationController::SECTIONS;

    $vjStaffCounts = $vjStaffUnread
        ->groupBy(
            fn ($item) =>
                \App\Http\Controllers\NhanVien\EmployeeNotificationController::section($item)
        )
        ->map(
            fn ($items) => $items->count()
        );

    $vjStaffMenu = [];

    foreach ($vjStaffSections as $routeName => $label) {

        if (\Illuminate\Support\Facades\Route::has($routeName)) {

            $vjStaffMenu[] = [

                'url' => route($routeName),

                'count' => $vjStaffCounts->get($routeName, 0),

            ];
        }
    }

    $vjStaffLatest = $vjStaffItems
        ->firstWhere('status', 'unread');

    $vjStaffLabel = fn ($notice) =>
        $vjStaffSections[
            \App\Http\Controllers\NhanVien\EmployeeNotificationController::section($notice)
        ] ?? 'Tổng quan';
@endphp

<style>
    /*
    |--------------------------------------------------------------------------
    | CHUÔNG THÔNG BÁO NHÂN VIÊN
    |--------------------------------------------------------------------------
    */

    .vj-staff-notice {
        position: relative;
        flex-shrink: 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    .vj-staff-notice-summary {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 9px 14px;
        border: 1px solid #dce5ee;
        border-radius: 7px;
        background: #ffffff;
        color: #003b70;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
        white-space: nowrap;
    }

    .vj-staff-notice-summary::-webkit-details-marker {
        display: none;
    }

    .vj-staff-notice-summary::marker {
        content: "";
    }

    .vj-staff-notice-summary:hover {
        background: #edf5fc;
        border-color: #c5d9eb;
    }

    .vj-staff-bell {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .vj-staff-total,
    .vj-staff-menu-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 21px;
        height: 21px;
        padding: 0 6px;
        border-radius: 20px;
        background: #dc3545;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        line-height: 1;
        flex-shrink: 0;
    }

    .vj-staff-menu-count {
        margin-left: auto;
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    .vj-staff-dropdown {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        z-index: 1500;
        width: 390px;
        max-width: calc(100vw - 30px);
        overflow: hidden;
        border: 1px solid #dce5ee;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 12px 35px rgba(0,41,79,.16);
    }

    .vj-staff-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 18px;
        border-bottom: 1px solid #e6edf3;
    }

    .vj-staff-heading strong {
        color: #003b70;
        font-size: 15px;
    }

    .vj-staff-heading small {
        color: #8495a5;
        font-size: 11px;
    }

    .vj-staff-list {
        max-height: 460px;
        overflow-y: auto;
    }

    /*
    |--------------------------------------------------------------------------
    | CHỌN TẤT CẢ VÀ ĐÁNH DẤU ĐÃ ĐỌC
    |--------------------------------------------------------------------------
    */

    .vj-staff-notice .vj-staff-all-form {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0;
        padding: 12px 18px;
        border: 0;
        border-bottom: 1px solid #dce5ee;
        background: #f8fbfe;
    }

    .vj-staff-notice .vj-staff-select-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        color: #003b70;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .vj-staff-notice .vj-staff-select-label input {
        appearance: auto;
        width: 16px;
        height: 16px;
        min-height: 0;
        padding: 0;
        margin: 0;
        flex-shrink: 0;
        accent-color: #003b70;
        cursor: pointer;
    }

    .vj-staff-notice .vj-staff-all-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        margin: 0;
        padding: 7px 11px;
        border: 1px solid #003b70;
        border-radius: 6px;
        background: #003b70;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .vj-staff-notice .vj-staff-all-button:disabled {
        background: #e5ebf1;
        border-color: #dce5ee;
        color: #91a2b3;
        cursor: not-allowed;
        opacity: 1;
    }

    .vj-staff-notice .vj-staff-all-button:hover:not(:disabled) {
        background: #16804b;
        border-color: #16804b;
    }

    .vj-staff-all-done {
        padding: 12px 18px;
        border-bottom: 1px solid #e6edf3;
        background: #f2faf5;
        color: #16804b;
        font-size: 11px;
        font-weight: 600;
    }

    /*
    |--------------------------------------------------------------------------
    | TỪNG THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    .vj-staff-row {
        position: relative;
        border-bottom: 1px solid #edf1f5;
        background: #ffffff;
    }

    .vj-staff-row:last-child {
        border-bottom: 0;
    }

    .vj-staff-notice .vj-staff-item-form {
        display: block;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .vj-staff-notice .vj-staff-item {
        display: block;
        width: 100%;
        min-height: 0;
        margin: 0;
        padding: 15px 58px 15px 18px;
        border: 0;
        border-radius: 0;
        background: #ffffff;
        color: #263849;
        text-align: left;
        font-weight: 400;
        font-family: inherit;
        white-space: normal;
        cursor: pointer;
    }

    .vj-staff-notice .vj-staff-item.is-unread {
        background: #f0f7ff;
    }

    .vj-staff-notice .vj-staff-item:hover {
        background: #e7f1fc;
        color: #263849;
    }

    .vj-staff-category {
        display: inline-flex;
        padding: 5px 8px;
        margin-bottom: 8px;
        border-radius: 5px;
        background: #e4edf8;
        color: #003b70;
        font-size: 10px;
        font-weight: 700;
    }

    .vj-staff-title {
        display: block;
        color: #173b5a;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .vj-staff-message {
        display: block;
        margin-top: 5px;
        color: #52677b;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .vj-staff-time {
        display: block;
        margin-top: 8px;
        color: #8999a9;
        font-size: 11px;
    }

    .vj-staff-empty {
        padding: 35px 20px;
        text-align: center;
        color: #8495a5;
        font-size: 12px;
    }

    /*
    |--------------------------------------------------------------------------
    | NÚT TICK ĐÁNH DẤU ĐÃ ĐỌC
    |--------------------------------------------------------------------------
    */

    .vj-staff-notice .vj-staff-read-form {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 2;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .vj-staff-notice .vj-staff-read-button,
    .vj-staff-read-done {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        min-width: 29px;
        min-height: 29px;
        padding: 0;
        margin: 0;
        border: 1px solid #b9cfe3;
        border-radius: 50%;
        background: #ffffff;
        color: #003b70;
        cursor: pointer;
    }

    .vj-staff-notice .vj-staff-read-button:hover {
        background: #16804b;
        border-color: #16804b;
        color: #ffffff;
    }

    .vj-staff-read-button svg,
    .vj-staff-read-done svg {
        width: 15px;
        height: 15px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .vj-staff-read-done {
        position: absolute;
        top: 14px;
        right: 14px;
        border-color: #c6e4d1;
        background: #eaf7ef;
        color: #16804b;
        cursor: default;
    }

    /*
    |--------------------------------------------------------------------------
    | THÔNG BÁO NỔI PHÍA TRÊN BÊN PHẢI
    |--------------------------------------------------------------------------
    */

    .vj-staff-popup {
        position: fixed;
        top: 90px;
        right: 24px;
        bottom: auto;
        z-index: 1600;
        width: 340px;
        max-width: calc(100vw - 30px);
        padding: 17px 19px;
        border: 1px solid #dce5ee;
        border-left: 4px solid #003b70;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0,41,79,.16);
        font-family: Arial, Helvetica, sans-serif;
        animation: vjStaffSlideIn .3s ease-out;
    }

    .vj-staff-popup-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #003b70;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    #vjStaffNotice[open] ~ .vj-staff-popup {
        display: none;
    }

    @keyframes vjStaffSlideIn {
        from {
            opacity: 0;
            transform: translateY(-12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 650px) {

        .vj-staff-dropdown {
            position: fixed;
            top: 80px;
            left: 15px;
            right: 15px;
            width: auto;
            max-width: none;
        }

        .vj-staff-popup {
            top: 90px;
            right: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .vj-staff-popup {
            animation: none;
        }
    }
</style>

{{-- CHUÔNG THÔNG BÁO --}}

<details
    class="vj-staff-notice"
    id="vjStaffNotice"
    @if(session('vj_employee_notice_open'))
        open
    @endif
>

    <summary
        class="vj-staff-notice-summary"
        aria-label="Thông báo nhân viên"
    >

        <svg
            class="vj-staff-bell"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>

        Thông báo

        @if($vjStaffTotal > 0)

            <span class="vj-staff-total">
                {{ $vjStaffTotal }}
            </span>

        @endif

    </summary>

    <div class="vj-staff-dropdown">

        <div class="vj-staff-heading">

            <strong>Thông báo</strong>

            <small>
                {{ $vjStaffTotal }} chưa đọc
            </small>

        </div>

        {{-- CHỌN TẤT CẢ --}}

        @if($vjStaffTotal > 0)

            <form
                method="POST"
                id="vjStaffAllForm"
                class="vj-staff-all-form"
                action="{{ route('nhanvien.notifications.read') }}"
            >

                @csrf

                <input
                    type="hidden"
                    name="mode"
                    value="all"
                >

                <label class="vj-staff-select-label">

                    <input
                        type="checkbox"
                        id="vjStaffSelectAll"
                        required
                    >

                    Chọn tất cả

                </label>

                <button
                    type="submit"
                    id="vjStaffReadAll"
                    class="vj-staff-all-button"
                >
                    ✓ Đã đọc
                </button>

            </form>

        @elseif($vjStaffItems->isNotEmpty())

            <div class="vj-staff-all-done">
                ✓ Tất cả thông báo đã được đọc.
            </div>

        @endif

        {{-- DANH SÁCH THÔNG BÁO --}}

        <div class="vj-staff-list">

            @forelse($vjStaffItems as $notice)

                <div class="vj-staff-row">

                    {{-- BẤM NỘI DUNG ĐỂ MỞ CHỨC NĂNG --}}

                    <form
                        method="POST"
                        class="vj-staff-item-form"
                        action="{{ route('nhanvien.notifications.read') }}"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="mode"
                            value="open"
                        >

                        <input
                            type="hidden"
                            name="notification_id"
                            value="{{ $notice->id }}"
                        >

                        <button
                            type="submit"
                            class="vj-staff-item {{ $notice->status === 'unread' ? 'is-unread' : '' }}"
                        >

                            <span class="vj-staff-category">
                                {{ $vjStaffLabel($notice) }}
                            </span>

                            <span class="vj-staff-title">
                                {{ $notice->title }}
                            </span>

                            <span class="vj-staff-message">
                                {{ $notice->message }}
                            </span>

                            <span class="vj-staff-time">
                                {{ $notice->created_at?->locale('vi')->diffForHumans() }}
                            </span>

                        </button>

                    </form>

                    {{-- NÚT TICK RIÊNG --}}

                    @if($notice->status === 'unread')

                        <form
                            method="POST"
                            class="vj-staff-read-form"
                            action="{{ route('nhanvien.notifications.read') }}"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="mode"
                                value="one"
                            >

                            <input
                                type="hidden"
                                name="notification_id"
                                value="{{ $notice->id }}"
                            >

                            <button
                                type="submit"
                                class="vj-staff-read-button"
                                title="Đánh dấu đã đọc"
                                aria-label="Đánh dấu đã đọc"
                            >

                                <svg viewBox="0 0 24 24">
                                    <path d="M5 12l4 4L19 6"/>
                                </svg>

                            </button>

                        </form>

                    @else

                        <span
                            class="vj-staff-read-done"
                            title="Đã đọc"
                            role="img"
                            aria-label="Đã đọc"
                        >

                            <svg viewBox="0 0 24 24">
                                <path d="M5 12l4 4L19 6"/>
                            </svg>

                        </span>

                    @endif

                </div>

            @empty

                <div class="vj-staff-empty">
                    Hiện chưa có thông báo.
                </div>

            @endforelse

        </div>

    </div>

</details>

{{-- THÔNG BÁO NỔI TRÊN TẤT CẢ CÁC TRANG --}}

@if($vjStaffLatest)

    <div
        class="vj-staff-popup"
        id="vjStaffPopup"
        role="status"
    >

        <div class="vj-staff-popup-heading">

            <svg
                class="vj-staff-bell"
                viewBox="0 0 24 24"
            >
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>

            THÔNG BÁO MỚI

        </div>

        <span class="vj-staff-category">
            {{ $vjStaffLabel($vjStaffLatest) }}
        </span>

        <span class="vj-staff-title">
            {{ $vjStaffLatest->title }}
        </span>

        <span class="vj-staff-message">
            {{ $vjStaffLatest->message }}
        </span>

        <span class="vj-staff-time">
            {{ $vjStaffLatest->created_at?->locale('vi')->diffForHumans() }}
        </span>

    </div>

@endif

<script>
(function () {

    /*
     * ĐỒNG BỘ SỐ THÔNG BÁO TRÊN MENU.
     */

    const menuNotifications = @json($vjStaffMenu);

    function normalizeUrl(value) {

        try {

            const url = new URL(
                value,
                window.location.href
            );

            return url.origin
                + url.pathname.replace(/\/+$/, '');

        } catch (error) {

            return '';

        }
    }

    function updateMenuNotifications() {

        const menuLinks = document.querySelectorAll(
            '.sidebar a.menu-link'
        );

        menuLinks.forEach(function (link) {

            const oldBadge = link.querySelector(
                '.vj-staff-menu-count'
            );

            if (oldBadge) {
                oldBadge.remove();
            }

            const currentUrl = normalizeUrl(link.href);

            const item = menuNotifications.find(
                function (notification) {

                    return normalizeUrl(notification.url)
                        === currentUrl;

                }
            );

            if (!item || Number(item.count) <= 0) {
                return;
            }

            const badge = document.createElement('span');

            badge.className = 'vj-staff-menu-count';

            badge.textContent = String(item.count);

            badge.setAttribute(
                'aria-label',
                item.count + ' thông báo chưa đọc'
            );

            link.appendChild(badge);

        });
    }

    /*
     * CHỌN TẤT CẢ THÔNG BÁO.
     */

    const selectAll = document.getElementById(
        'vjStaffSelectAll'
    );

    const readAllButton = document.getElementById(
        'vjStaffReadAll'
    );

    const readAllForm = document.getElementById(
        'vjStaffAllForm'
    );

    if (selectAll && readAllButton && readAllForm) {

        function updateButton() {

            readAllButton.disabled =
                !selectAll.checked;

        }

        selectAll.addEventListener(
            'change',
            updateButton
        );

        updateButton();

        readAllForm.addEventListener(
            'submit',
            function (event) {

                if (!selectAll.checked) {

                    event.preventDefault();

                    return;

                }

                readAllButton.disabled = true;

                readAllButton.textContent =
                    'Đang xử lý...';

            }
        );
    }

    /*
     * ĐÓNG KHUNG THÔNG BÁO.
     */

    const notice = document.getElementById(
        'vjStaffNotice'
    );

    document.addEventListener(
        'click',
        function (event) {

            if (
                notice
                && notice.open
                && !notice.contains(event.target)
            ) {
                notice.open = false;
            }

        }
    );

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
                && notice
                && notice.open
            ) {

                notice.open = false;

                notice.querySelector('summary')?.focus();

            }

        }
    );

    /*
     * TỰ ẨN POPUP SAU 5 GIÂY.
     */

    const popup = document.getElementById(
        'vjStaffPopup'
    );

    if (popup) {

        setTimeout(function () {

            popup.style.display = 'none';

        }, 5000);

    }

    /*
     * KHÔNG ĐỂ POPUP CHE DANH SÁCH.
     */

    if (notice && popup) {

        notice.addEventListener(
            'toggle',
            function () {

                if (notice.open) {

                    popup.style.display = 'none';

                }

            }
        );

        if (notice.open) {

            popup.style.display = 'none';

        }
    }

    /*
     * KHỞI TẠO.
     */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            updateMenuNotifications
        );

    } else {

        updateMenuNotifications();

    }

})();
</script>

@endif
