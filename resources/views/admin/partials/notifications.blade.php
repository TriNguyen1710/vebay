
@if(auth()->check() && auth()->user()->role === 'admin')

@php
    /*
    |--------------------------------------------------------------------------
    | LẤY DỮ LIỆU THÔNG BÁO ADMIN
    |--------------------------------------------------------------------------
    */

    $vjNoticeQuery = \App\Models\Notification::where(
        'user_id',
        auth()->id()
    );

    $vjNoticeUnread = (clone $vjNoticeQuery)
        ->where('status', 'unread')
        ->get(['title', 'ticket_id']);

    $vjNoticeTotal = $vjNoticeUnread->count();

    $vjNoticeItems = (clone $vjNoticeQuery)
        ->orderByRaw(
            "CASE WHEN status = 'unread' THEN 0 ELSE 1 END"
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->take(15)
        ->get();

    $vjNoticeCounts = $vjNoticeUnread
        ->groupBy(
            fn ($item) => $item->adminSection()
        )
        ->map(
            fn ($items) => $items->count()
        );

    $vjNoticeMenu = [];

    foreach (
        \App\Models\Notification::ADMIN_SECTIONS
        as $routeName => $label
    ) {
        if (\Illuminate\Support\Facades\Route::has($routeName)) {
            $vjNoticeMenu[] = [
                'url' => route($routeName),
                'label' => $label,
                'count' => $vjNoticeCounts->get($routeName, 0),
            ];
        }
    }

    $vjNoticeLatest = $vjNoticeItems
        ->firstWhere('status', 'unread');
@endphp

<style>
    /*
    |--------------------------------------------------------------------------
    | GIAO DIỆN THÔNG BÁO DÙNG CHUNG
    |--------------------------------------------------------------------------
    */

    .vj-admin-notice {
        position: relative;
        flex-shrink: 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    .vj-admin-notice-summary {
        position: relative;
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
        transition: 0.2s;
    }

    .vj-admin-notice-summary::-webkit-details-marker {
        display: none;
    }

    .vj-admin-notice-summary::marker {
        content: "";
    }

    .vj-admin-notice-summary:hover {
        background: #edf5fc;
        border-color: #c5d9eb;
    }

    .vj-admin-notice-bell {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .vj-admin-notice-total,
    .vj-admin-notice-menu-count {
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

    .vj-admin-notice-menu-count {
        margin-left: auto;
    }

    /*
    |--------------------------------------------------------------------------
    | KHUNG DANH SÁCH THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    .vj-admin-notice-dropdown {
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
        box-shadow: 0 12px 35px rgba(0, 41, 79, 0.16);
    }

    .vj-admin-notice-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 18px;
        border-bottom: 1px solid #e6edf3;
        background: #ffffff;
    }

    .vj-admin-notice-heading strong {
        color: #003b70;
        font-size: 15px;
    }

    .vj-admin-notice-heading small {
        color: #8495a5;
        font-size: 11px;
    }

    .vj-admin-notice-list {
        max-height: 460px;
        overflow-y: auto;
    }

    /*
    |--------------------------------------------------------------------------
    | BỔ SUNG: CHỌN TẤT CẢ VÀ ĐÁNH DẤU ĐÃ ĐỌC
    |--------------------------------------------------------------------------
    */

    .vj-admin-notice-all-form {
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

    .vj-admin-notice .vj-admin-notice-select-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0;
        margin: 0;
        color: #003b70;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .vj-admin-notice-select-all input[type="checkbox"] {
        appearance: auto;
        width: 16px;
        height: 16px;
        min-height: 0;
        margin: 0;
        padding: 0;
        flex-shrink: 0;
        accent-color: #003b70;
        cursor: pointer;
    }

    .vj-admin-notice .vj-admin-notice-all-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        padding: 7px 11px;
        margin: 0;
        border: 1px solid #003b70;
        border-radius: 6px;
        background: #003b70;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.2s;
    }

    .vj-admin-notice .vj-admin-notice-all-button:hover:not(:disabled) {
        background: #16804b;
        border-color: #16804b;
        color: #ffffff;
    }

    .vj-admin-notice .vj-admin-notice-all-button:disabled {
        background: #e5ebf1;
        border-color: #dce5ee;
        color: #91a2b3;
        cursor: not-allowed;
        opacity: 1;
    }

    .vj-admin-notice-all-button svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .vj-admin-notice-all-done {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        border-bottom: 1px solid #e6edf3;
        background: #f2faf5;
        color: #16804b;
        font-size: 11px;
        font-weight: 600;
    }

    .vj-admin-notice-all-done svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | TỪNG THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    .vj-admin-notice-row {
        position: relative;
        border-bottom: 1px solid #edf1f5;
        background: #ffffff;
    }

    .vj-admin-notice-row:last-child {
        border-bottom: 0;
    }

    .vj-admin-notice-row.is-unread {
        background: #f0f7ff;
    }

    .vj-admin-notice-form {
        display: block;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .vj-admin-notice .vj-admin-notice-item {
        position: relative;
        display: block;
        width: 100%;
        min-height: 0;
        padding: 15px 58px 15px 18px;
        margin: 0;
        border: 0;
        border-radius: 0;
        background: #ffffff;
        color: #263849;
        text-align: left;
        font-family: inherit;
        font-weight: 400;
        cursor: pointer;
        white-space: normal;
    }

    .vj-admin-notice .vj-admin-notice-item:hover {
        background: #f0f6fc;
        color: #263849;
    }

    .vj-admin-notice .vj-admin-notice-item.is-unread {
        background: #f0f7ff;
    }

    .vj-admin-notice .vj-admin-notice-item.is-unread:hover {
        background: #e7f1fc;
    }

    .vj-admin-notice-category {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        margin-bottom: 8px;
        border-radius: 5px;
        background: #e4edf8;
        color: #003b70;
        font-size: 10px;
        font-weight: 700;
    }

    .vj-admin-notice-title {
        display: block;
        color: #173b5a;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .vj-admin-notice-message {
        display: block;
        margin-top: 5px;
        color: #52677b;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .vj-admin-notice-time {
        display: block;
        margin-top: 8px;
        color: #8999a9;
        font-size: 11px;
    }

    .vj-admin-notice-empty {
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

    .vj-admin-notice-read-form {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 2;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .vj-admin-notice .vj-admin-notice-read-button {
        width: 29px;
        height: 29px;
        min-width: 29px;
        min-height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        border: 1px solid #b9cfe3;
        border-radius: 50%;
        background: #ffffff;
        color: #003b70;
        cursor: pointer;
        transition: 0.2s;
    }

    .vj-admin-notice .vj-admin-notice-read-button:hover {
        background: #16804b;
        border-color: #16804b;
        color: #ffffff;
    }

    .vj-admin-notice .vj-admin-notice-read-button:focus-visible {
        outline: 2px solid #003b70;
        outline-offset: 2px;
    }

    .vj-admin-notice-read-button svg,
    .vj-admin-notice-read-done svg {
        width: 15px;
        height: 15px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .vj-admin-notice-read-done {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 2;
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #c6e4d1;
        border-radius: 50%;
        background: #eaf7ef;
        color: #16804b;
        cursor: default;
    }

    /*
    |--------------------------------------------------------------------------
    | THÔNG BÁO NỔI PHÍA TRÊN BÊN PHẢI
    |--------------------------------------------------------------------------
    */

    .vj-admin-notice-popup {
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
        box-shadow: 0 8px 25px rgba(0, 41, 79, 0.16);
        font-family: Arial, Helvetica, sans-serif;
        animation: vjNoticeSlideIn 0.3s ease-out;
    }

    .vj-admin-notice-popup-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #003b70;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.6px;
    }

    .vj-admin-notice-popup-heading svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    /*
     * Khi mở danh sách thông báo,
     * ẩn popup để tránh che nội dung.
     */

    #vjAdminNotice[open] ~ .vj-admin-notice-popup {
        display: none;
    }

    @keyframes vjNoticeSlideIn {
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
        .vj-admin-notice-dropdown {
            position: fixed;
            top: 80px;
            right: 15px;
            left: 15px;
            width: auto;
            max-width: none;
        }

        .vj-admin-notice-popup {
            top: 90px;
            right: 15px;
            bottom: auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .vj-admin-notice-popup {
            animation: none;
        }
    }
    /* Đồng bộ vị trí thông báo và ADMIN */
.topbar:has(> .admin-badge) > .vj-admin-notice {
    margin-left: auto;
    order: 1;
}

.topbar:has(> .vj-admin-notice) > .admin-badge {
    order: 2;
    margin-left: 10px;
    flex-shrink: 0;
}
</style>

{{-- ============================================= --}}
{{-- CHUÔNG THÔNG BÁO ADMIN --}}
{{-- ============================================= --}}

<details
    class="vj-admin-notice"
    id="vjAdminNotice"
    @if(session('vj_admin_notice_open'))
        open
    @endif
>

    <summary
        class="vj-admin-notice-summary"
        aria-label="Thông báo quản trị"
    >

        <svg
            class="vj-admin-notice-bell"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>

        Thông báo

        @if($vjNoticeTotal > 0)

            <span class="vj-admin-notice-total">

                {{ $vjNoticeTotal }}

            </span>

        @endif

    </summary>

    <div class="vj-admin-notice-dropdown">

        <div class="vj-admin-notice-heading">

            <strong>Thông báo</strong>

            <small>

                {{ $vjNoticeTotal }} chưa đọc

            </small>

        </div>

        {{-- ============================================= --}}
        {{-- BỔ SUNG: CHỌN TẤT CẢ THÔNG BÁO --}}
        {{-- ============================================= --}}

        @if($vjNoticeTotal > 0 && $vjNoticeLatest)

            <form
                method="POST"
                id="vjAdminNoticeAllForm"
                class="vj-admin-notice-all-form"
                action="{{ route(
                    'admin.notifications.read',
                    $vjNoticeLatest->id
                ) }}"
            >

                @csrf

                <label
                    class="vj-admin-notice-select-all"
                    for="vjAdminNoticeSelectAll"
                >

                    <input
                        type="checkbox"
                        id="vjAdminNoticeSelectAll"
                        name="mark_all"
                        value="1"
                        required
                    >

                    <span>
                        Chọn tất cả
                    </span>

                </label>

                <button
                    type="submit"
                    id="vjAdminNoticeReadAll"
                    class="vj-admin-notice-all-button"
                    title="Đánh dấu tất cả thông báo là đã đọc"
                >

                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path d="M2 12l4 4L16 6"/>
                        <path d="M10 16l2 2L22 8"/>
                    </svg>

                    Đã đọc

                </button>

            </form>

        @elseif($vjNoticeItems->isNotEmpty())

            <div class="vj-admin-notice-all-done">

                <svg
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M2 12l4 4L16 6"/>
                    <path d="M10 16l2 2L22 8"/>
                </svg>

                Tất cả thông báo đã được đọc.

            </div>

        @endif

        {{-- ============================================= --}}
        {{-- DANH SÁCH THÔNG BÁO --}}
        {{-- ============================================= --}}

        <div class="vj-admin-notice-list">

            @forelse($vjNoticeItems as $notice)

                <div
                    class="vj-admin-notice-row
                    {{ $notice->status === 'unread' ? 'is-unread' : '' }}"
                >

                    {{-- BẤM NỘI DUNG ĐỂ CHUYỂN ĐẾN CHỨC NĂNG --}}

                    <form
                        class="vj-admin-notice-form"
                        method="POST"
                        action="{{ route(
                            'admin.notifications.read',
                            $notice->id
                        ) }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="vj-admin-notice-item
                            {{ $notice->status === 'unread' ? 'is-unread' : '' }}"
                        >

                            <span class="vj-admin-notice-category">

                                {{ $notice->adminSectionLabel() }}

                            </span>

                            <span class="vj-admin-notice-title">

                                {{ $notice->title }}

                            </span>

                            <span class="vj-admin-notice-message">

                                {{ $notice->message }}

                            </span>

                            <span class="vj-admin-notice-time">

                                {{ $notice->created_at?->diffForHumans() }}

                            </span>

                        </button>

                    </form>

                    {{-- ============================================= --}}
                    {{-- NÚT TICK RIÊNG ĐỂ ĐÁNH DẤU ĐÃ ĐỌC --}}
                    {{-- ============================================= --}}

                    @if($notice->status === 'unread')

                        <form
                            method="POST"
                            class="vj-admin-notice-read-form"
                            action="{{ route(
                                'admin.notifications.read',
                                $notice->id
                            ) }}"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="mark_only"
                                value="1"
                            >

                            <button
                                type="submit"
                                class="vj-admin-notice-read-button"
                                title="Đánh dấu đã đọc"
                                aria-label="Đánh dấu đã đọc"
                            >

                                <svg
                                    viewBox="0 0 24 24"
                                    aria-hidden="true"
                                >
                                    <path d="M5 12l4 4L19 6"/>
                                </svg>

                            </button>

                        </form>

                    @else

                        {{-- DẤU TICK XANH KHI ĐÃ ĐỌC --}}

                        <span
                            class="vj-admin-notice-read-done"
                            title="Đã đọc"
                            role="img"
                            aria-label="Đã đọc"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path d="M5 12l4 4L19 6"/>
                            </svg>

                        </span>

                    @endif

                </div>

            @empty

                <div class="vj-admin-notice-empty">

                    Hiện chưa có thông báo.

                </div>

            @endforelse

        </div>

    </div>

</details>

{{-- ============================================= --}}
{{-- THÔNG BÁO NỔI TRÊN TẤT CẢ CÁC TRANG ADMIN --}}
{{-- ============================================= --}}

@if($vjNoticeLatest)

    <div
        class="vj-admin-notice-popup"
        id="vjAdminNoticePopup"
        role="status"
    >

        <div class="vj-admin-notice-popup-heading">

            <svg
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>

            THÔNG BÁO MỚI

        </div>

        <span class="vj-admin-notice-category">

            {{ $vjNoticeLatest->adminSectionLabel() }}

        </span>

        <span class="vj-admin-notice-title">

            {{ $vjNoticeLatest->title }}

        </span>

        <span class="vj-admin-notice-message">

            {{ $vjNoticeLatest->message }}

        </span>

        <span class="vj-admin-notice-time">

            {{ $vjNoticeLatest->created_at?->diffForHumans() }}

        </span>

    </div>

@endif

<script>
(function () {

    /*
    |--------------------------------------------------------------------------
    | ĐỒNG BỘ SỐ THÔNG BÁO TRÊN MENU
    |--------------------------------------------------------------------------
    */

    const menuNotifications = @json($vjNoticeMenu);

    function normalizeUrl(value) {
        try {
            const url = new URL(value, window.location.href);

            return url.origin
                + url.pathname.replace(/\/+$/, '');

        } catch (error) {
            return '';
        }
    }

    function updateMenuNotifications() {

        const menuLinks = document.querySelectorAll(
            '.sidebar .menu a.menu-link'
        );

        menuLinks.forEach(function (link) {

            const oldBadge = link.querySelector(
                '.vj-admin-notice-menu-count'
            );

            if (oldBadge) {
                oldBadge.remove();
            }

            const currentUrl = normalizeUrl(link.href);

            const item = menuNotifications.find(
                function (notification) {

                    return normalizeUrl(
                        notification.url
                    ) === currentUrl;

                }
            );

            if (!item || Number(item.count) <= 0) {
                return;
            }

            const badge = document.createElement('span');

            badge.className =
                'vj-admin-notice-menu-count';

            badge.textContent =
                String(item.count);

            badge.setAttribute(
                'aria-label',
                item.count + ' thông báo chưa đọc'
            );

            link.appendChild(badge);

        });

    }

    /*
    |--------------------------------------------------------------------------
    | BỔ SUNG: CHỌN TẤT CẢ VÀ ĐÁNH DẤU ĐÃ ĐỌC
    |--------------------------------------------------------------------------
    */

    const selectAll = document.getElementById(
        'vjAdminNoticeSelectAll'
    );

    const readAllButton = document.getElementById(
        'vjAdminNoticeReadAll'
    );

    const readAllForm = document.getElementById(
        'vjAdminNoticeAllForm'
    );

    if (selectAll && readAllButton && readAllForm) {

        function updateReadAllButton() {

            readAllButton.disabled = !selectAll.checked;

        }

        selectAll.addEventListener(
            'change',
            updateReadAllButton
        );

        updateReadAllButton();

        readAllForm.addEventListener(
            'submit',
            function (event) {

                if (!selectAll.checked) {

                    event.preventDefault();

                    return;

                }

                // Ngăn bấm nhiều lần khi đang xử lý.

                readAllButton.disabled = true;

                readAllButton.textContent =
                    'Đang xử lý...';

            }
        );

    }

    /*
    |--------------------------------------------------------------------------
    | ĐÓNG KHUNG THÔNG BÁO
    |--------------------------------------------------------------------------
    */

    const notice = document.getElementById(
        'vjAdminNotice'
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
    |--------------------------------------------------------------------------
    | TỰ ẨN THÔNG BÁO NỔI SAU 5 GIÂY
    |--------------------------------------------------------------------------
    */

    const popup = document.getElementById(
        'vjAdminNoticePopup'
    );

    if (popup) {

        setTimeout(function () {

            popup.style.display = 'none';

        }, 5000);

    }

    /*
    |--------------------------------------------------------------------------
    | ẨN POPUP KHI ADMIN MỞ DANH SÁCH THÔNG BÁO
    |--------------------------------------------------------------------------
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
    |--------------------------------------------------------------------------
    | KHỞI TẠO SỐ THÔNG BÁO
    |--------------------------------------------------------------------------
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
