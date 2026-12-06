@php

    $isEditingFlight = isset($flight);

    $serverTime = now(\App\Models\Flight::TIMEZONE);

    $originalDeparture = $isEditingFlight
        ? $flight->departureDateTime()->getTimestamp()
        : null;

    $originalArrival = $isEditingFlight
        ? $flight->arrivalDateTime()->getTimestamp()
        : null;

@endphp

<style>

    /* KHUNG THỜI GIAN HIỆN TẠI */

    .flight-realtime-box {
        margin-bottom: 22px;
        padding: 15px 16px;
        border: 1px solid #d4e4ee;
        border-left: 4px solid #003b70;
        border-radius: 7px;
        background: #edf5fb;
        color: #526b7a;
        font-size: 11px;
        line-height: 1.8;
    }

    .flight-realtime-clock {
        color: #003b70;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
        font-variant-numeric: tabular-nums;
    }

    .flight-realtime-message {
        margin-top: 8px;
        font-weight: 700;
    }

    .flight-realtime-message.valid {
        color: #198754;
    }

    .flight-realtime-message.invalid {
        color: #dc3545;
    }

    .flight-realtime-details {
        margin-top: 12px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .flight-realtime-item {
        background: white;
        border: 1px solid #dfe6eb;
        border-radius: 6px;
        padding: 10px 12px;
    }

    .flight-realtime-item span {
        display: block;
        color: #74818c;
        font-size: 9px;
    }

    .flight-realtime-item strong {
        color: #003b70;
        font-size: 12px;
    }

    /* BỘ CHỌN GIỜ 24 TIẾNG */

    .flight-time-select-group {
        display: grid;
        grid-template-columns: 1fr 12px 1fr;
        gap: 8px;
        align-items: center;
        width: 100%;
    }

    .flight-time-select-group select {
        width: 100%;
        height: 45px;
        padding: 0 12px;
        border: 1px solid #d5dee5;
        border-radius: 7px;
        background: white;
        color: #344653;
        font-size: 12px;
        cursor: pointer;
    }

    .flight-time-select-group select:focus {
        outline: none;
        border-color: #003b70;
        box-shadow:
            0 0 0 3px rgba(0, 59, 112, 0.07);
    }

    .flight-time-select-group select:disabled {
        background: #eef1f4;
        color: #929ca4;
        cursor: not-allowed;
    }

    .flight-time-separator {
        text-align: center;
        color: #003b70;
        font-size: 17px;
        font-weight: 800;
    }

    .flight-time-field-note {
        margin-top: 7px;
        color: #74818c;
        font-size: 10px;
        line-height: 1.6;
    }

    .flight-time-field-note.valid {
        color: #198754;
    }

    .flight-time-field-note.invalid {
        color: #dc3545;
    }

    @media (max-width: 650px) {

        .flight-realtime-details {
            grid-template-columns: 1fr;
        }

    }

</style>

{{-- KHUNG THỜI GIAN THỰC --}}

<div
    class="flight-realtime-box"
    id="flight-realtime-box"
>

    <div>
        Thời gian hiện tại (giờ Việt Nam)
    </div>

    <div
        class="flight-realtime-clock"
        id="flight-realtime-clock"
    >

        {{ $serverTime->format('H:i:s - d/m/Y') }}

    </div>

    <div>

        Hệ thống tự động đóng bán vé trước giờ khởi hành
        <strong>60 phút</strong>.

    </div>

    <div>

        Mở check-in trước
        <strong>120 phút</strong>,

        đóng check-in trước
        <strong>40 phút</strong>.

    </div>

    <div class="flight-realtime-details">

        <div class="flight-realtime-item">

            <span>
                Hạn đặt vé
            </span>

            <strong id="preview-booking-close">
                ---
            </strong>

        </div>

        <div class="flight-realtime-item">

            <span>
                Giờ đến dự kiến
            </span>

            <strong id="preview-arrival">
                ---
            </strong>

        </div>

        <div class="flight-realtime-item">

            <span>
                Mở check-in
            </span>

            <strong id="preview-checkin-open">
                ---
            </strong>

        </div>

        <div class="flight-realtime-item">

            <span>
                Đóng check-in
            </span>

            <strong id="preview-checkin-close">
                ---
            </strong>

        </div>

    </div>

    <div
        id="flight-realtime-message"
        class="flight-realtime-message"
        aria-live="polite"
    ></div>

</div>

<script>

    (function () {

        function initializeFlightTime() {

            /*
            |--------------------------------------------------------------------------
            | LẤY CÁC TRƯỜNG NHẬP LIỆU GỐC
            |--------------------------------------------------------------------------
            */

            const dateInput =
                document.getElementById('flight_date');

            const departureInput =
                document.getElementById('departure_time');

            const arrivalInput =
                document.getElementById('arrival_time');

            const statusInput =
                document.getElementById('status');

            if (
                !dateInput
                || !departureInput
                || !arrivalInput
                || !statusInput
            ) {

                return;

            }

            const form =
                dateInput.closest('form');

            const editing =
                @json($isEditingFlight);

            const originalDeparture =
                @json($originalDeparture);

            const originalArrival =
                @json($originalArrival);

            /*
            |--------------------------------------------------------------------------
            | THỜI GIAN MÁY CHỦ LARAVEL
            |--------------------------------------------------------------------------
            */

            const serverNow =
                {{ $serverTime->getTimestamp() }} * 1000;

            const startedAt =
                performance.now();

            const bookingCloseMinutes =
                {{ \App\Models\Flight::BOOKING_CLOSE_MINUTES }};

            const checkInOpenMinutes =
                {{ \App\Models\Flight::CHECKIN_OPEN_MINUTES }};

            const checkInCloseMinutes =
                {{ \App\Models\Flight::CHECKIN_CLOSE_MINUTES }};

            function currentServerTime() {

                return serverNow
                    + performance.now()
                    - startedAt;

            }

            /*
            |--------------------------------------------------------------------------
            | ĐỊNH DẠNG NGÀY GIỜ VIỆT NAM
            |--------------------------------------------------------------------------
            */

            const dateFormatter =
                new Intl.DateTimeFormat(
                    'en-GB',
                    {
                        timeZone: 'Asia/Ho_Chi_Minh',
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit'
                    }
                );

            const timeFormatter =
                new Intl.DateTimeFormat(
                    'en-GB',
                    {
                        timeZone: 'Asia/Ho_Chi_Minh',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hourCycle: 'h23'
                    }
                );

            function formatTime(timestamp) {

                const date =
                    new Date(timestamp);

                return timeFormatter.format(date)
                    + ' - '
                    + dateFormatter.format(date);

            }

            function getVietnamParts(timestamp) {

                const formatter =
                    new Intl.DateTimeFormat(
                        'en-GB',
                        {
                            timeZone: 'Asia/Ho_Chi_Minh',
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit',
                            hourCycle: 'h23'
                        }
                    );

                const result = {};

                formatter.formatToParts(
                    new Date(timestamp)
                ).forEach(function (part) {

                    result[part.type] =
                        part.value;

                });

                return {

                    date:
                        result.year
                        + '-'
                        + result.month
                        + '-'
                        + result.day,

                    hour:
                        Number(result.hour),

                    minute:
                        Number(result.minute),

                    time:
                        result.hour
                        + ':'
                        + result.minute

                };

            }

            function pad(value) {

                return String(value).padStart(2, '0');

            }

            function parseVietnamTime(date, time) {

                if (!date || !time) {

                    return NaN;

                }

                const normalizedTime =
                    time.length === 5
                        ? time + ':00'
                        : time;

                return Date.parse(
                    date
                    + 'T'
                    + normalizedTime
                    + '+07:00'
                );

            }

            function setText(id, value) {

                const element =
                    document.getElementById(id);

                if (element) {

                    element.textContent =
                        value;

                }

            }

            /*
            |--------------------------------------------------------------------------
            | TẠO BỘ CHỌN GIỜ 24 TIẾNG
            |--------------------------------------------------------------------------
            |
            | Giữ nguyên ID và name của input gốc.
            | Không thay đổi dữ liệu gửi lên Controller.
            |
            */

            function createTimePicker(input, prefix) {

                const originalValue =
                    input.value || '';

                const selectedHour =
                    originalValue
                        ? originalValue.substring(0, 2)
                        : '';

                const selectedMinute =
                    originalValue
                        ? originalValue.substring(3, 5)
                        : '';

                /*
                 * Giữ input gốc để gửi dữ liệu.
                 */

                input.type = 'hidden';

                input.value =
                    originalValue;

                const group =
                    document.createElement('div');

                group.className =
                    'flight-time-select-group';

                group.id =
                    prefix + '-picker';

                /*
                 * Ô chọn giờ.
                 */

                const hourSelect =
                    document.createElement('select');

                hourSelect.id =
                    prefix + '-hour';

                hourSelect.required = true;

                hourSelect.setAttribute(
                    'aria-label',
                    prefix === 'departure'
                        ? 'Giờ khởi hành'
                        : 'Giờ đến'
                );

                /*
                 * Dấu phân cách.
                 */

                const separator =
                    document.createElement('span');

                separator.className =
                    'flight-time-separator';

                separator.textContent = ':';

                /*
                 * Ô chọn phút.
                 */

                const minuteSelect =
                    document.createElement('select');

                minuteSelect.id =
                    prefix + '-minute';

                minuteSelect.required = true;

                minuteSelect.setAttribute(
                    'aria-label',
                    prefix === 'departure'
                        ? 'Phút khởi hành'
                        : 'Phút đến'
                );

                group.appendChild(hourSelect);

                group.appendChild(separator);

                group.appendChild(minuteSelect);

                input.insertAdjacentElement(
                    'afterend',
                    group
                );

                /*
                 * Cập nhật label để trỏ đến ô chọn giờ.
                 */

                const label =
                    document.querySelector(
                        'label[for="' + input.id + '"]'
                    );

                if (label) {

                    label.htmlFor =
                        hourSelect.id;

                }

                /*
                 * Ghi chú thời gian.
                 */

                let note =
                    document.getElementById(
                        prefix + '-time-note'
                    );

                if (!note) {

                    note =
                        document.createElement('div');

                    note.id =
                        prefix + '-time-note';

                    group.insertAdjacentElement(
                        'afterend',
                        note
                    );

                }

                note.className =
                    'flight-time-field-note';

                return {

                    input: input,

                    hour: hourSelect,

                    minute: minuteSelect,

                    note: note,

                    selectedHour: selectedHour,

                    selectedMinute: selectedMinute,

                    initialValue: originalValue

                };

            }

            const departurePicker =
                createTimePicker(
                    departureInput,
                    'departure'
                );

            const arrivalPicker =
                createTimePicker(
                    arrivalInput,
                    'arrival'
                );

            /*
            |--------------------------------------------------------------------------
            | TẠO DANH SÁCH GIỜ VÀ PHÚT
            |--------------------------------------------------------------------------
            */

            function fillOptions(
                select,
                start,
                end,
                selected,
                placeholder
            ) {

                select.innerHTML = '';

                const emptyOption =
                    document.createElement('option');

                emptyOption.value = '';

                emptyOption.textContent =
                    placeholder;

                select.appendChild(emptyOption);

                for (
                    let number = start;
                    number <= end;
                    number++
                ) {

                    const value =
                        pad(number);

                    const option =
                        document.createElement('option');

                    option.value =
                        value;

                    option.textContent =
                        value;

                    select.appendChild(option);

                }

                const selectedExists =
                    Array.from(select.options)
                        .some(function (option) {

                            return option.value
                                === selected;

                        });

                select.value =
                    selectedExists
                        ? selected
                        : '';

            }

            /*
            |--------------------------------------------------------------------------
            | KHỞI TẠO BỘ CHỌN GIỜ ĐẾN
            |--------------------------------------------------------------------------
            */

            fillOptions(
                arrivalPicker.hour,
                0,
                23,
                arrivalPicker.selectedHour,
                'Giờ'
            );

            fillOptions(
                arrivalPicker.minute,
                0,
                59,
                arrivalPicker.selectedMinute,
                'Phút'
            );

            /*
            |--------------------------------------------------------------------------
            | KHỞI TẠO BỘ CHỌN GIỜ KHỞI HÀNH
            |--------------------------------------------------------------------------
            */

            fillOptions(
                departurePicker.hour,
                0,
                23,
                departurePicker.selectedHour,
                'Giờ'
            );

            fillOptions(
                departurePicker.minute,
                0,
                59,
                departurePicker.selectedMinute,
                'Phút'
            );

            /*
            |--------------------------------------------------------------------------
            | ĐỒNG BỘ DỮ LIỆU VÀO INPUT GỐC
            |--------------------------------------------------------------------------
            */

            function syncTimeValue(picker) {

                const hour =
                    picker.hour.value;

                const minute =
                    picker.minute.value;

                if (hour === '' || minute === '') {

                    picker.input.value = '';

                    return;

                }

                const newValue =
                    hour + ':' + minute;

                /*
                 * Giữ nguyên số giây của lịch bay cũ
                 * nếu Admin không thay đổi giờ.
                 */

                if (
                    editing
                    && picker.initialValue
                    && picker.initialValue.substring(0, 5)
                        === newValue
                ) {

                    picker.input.value =
                        picker.initialValue;

                } else {

                    picker.input.value =
                        newValue;

                }

            }

            /*
            |--------------------------------------------------------------------------
            | HIỂN THỊ GHI CHÚ
            |--------------------------------------------------------------------------
            */

            function showPickerNote(
                picker,
                text,
                valid
            ) {

                picker.note.textContent =
                    text;

                picker.note.className =
                    'flight-time-field-note '
                    + (valid ? 'valid' : 'invalid');

            }

            function showMessage(text, valid) {

                const message =
                    document.getElementById(
                        'flight-realtime-message'
                    );

                if (!message) {

                    return;

                }

                message.textContent =
                    text;

                message.className =
                    'flight-realtime-message '
                    + (valid ? 'valid' : 'invalid');

            }

            /*
            |--------------------------------------------------------------------------
            | TÍNH THỜI GIAN KHỞI HÀNH SỚM NHẤT
            |--------------------------------------------------------------------------
            */

            function getMinimumDeparture(now) {

                /*
                 * Nếu đang mở bán:
                 * Phải còn trên 60 phút mới được khởi hành.
                 *
                 * Nếu không mở bán:
                 * Giờ khởi hành phải lớn hơn hiện tại.
                 */

                const minimumMinutes =
                    statusInput.value === 'open'
                        ? bookingCloseMinutes
                        : 0;

                const minimumTimestamp =
                    (
                        Math.floor(
                            (
                                now
                                + minimumMinutes * 60000
                            ) / 60000
                        ) + 1
                    ) * 60000;

                return getVietnamParts(
                    minimumTimestamp
                );

            }

            /*
            |--------------------------------------------------------------------------
            | LỌC GIỜ KHỞI HÀNH HỢP LỆ
            |--------------------------------------------------------------------------
            */

            let lastFilterKey = '';

            function filterDepartureTime(
                forceUpdate = false
            ) {

                const now =
                    currentServerTime();

                const minimum =
                    getMinimumDeparture(now);

                const selectedDate =
                    dateInput.value;

                const selectedHour =
                    departurePicker.hour.value;

                const selectedMinute =
                    departurePicker.minute.value;

                /*
                 * Giữ nguyên lịch bay đã khởi hành.
                 * Admin vẫn có thể sửa các thông tin khác.
                 */

                const historicalFlight =
                    editing
                    && originalDeparture !== null
                    && originalDeparture * 1000 <= now;

                /*
                 * Nếu là chuyến cũ:
                 * Không tự động xóa giờ đã lưu.
                 */

                if (historicalFlight) {

                    showPickerNote(
                        departurePicker,
                        'Chuyến bay đã đến giờ khởi hành. '
                        + 'Không được thay đổi lịch bay.',
                        false
                    );

                    syncTimeValue(departurePicker);

                    return;

                }

                /*
                 * Giới hạn ngày khi thêm hoặc sửa
                 * chuyến bay chưa khởi hành.
                 */

                dateInput.min =
                    minimum.date;

                /*
                 * Chỉ mặc định hôm nay khi thêm chuyến.
                 */

                if (
                    !editing
                    && !dateInput.value
                ) {

                    dateInput.value =
                        minimum.date;

                }

                const activeDate =
                    dateInput.value;

                /*
                 * Không tạo lại danh sách mỗi giây
                 * nếu giới hạn vẫn chưa thay đổi.
                 */

                const filterKey =
                    activeDate
                    + '|'
                    + minimum.date
                    + '|'
                    + minimum.time
                    + '|'
                    + selectedHour
                    + '|'
                    + statusInput.value;

                if (
                    !forceUpdate
                    && filterKey === lastFilterKey
                ) {

                    return;

                }

                lastFilterKey =
                    filterKey;

                /*
                 * Nếu ngày đã chọn không còn hợp lệ.
                 */

                if (
                    !activeDate
                    || activeDate < minimum.date
                ) {

                    fillOptions(
                        departurePicker.hour,
                        0,
                        -1,
                        '',
                        'Giờ'
                    );

                    fillOptions(
                        departurePicker.minute,
                        0,
                        -1,
                        '',
                        'Phút'
                    );

                    departurePicker.hour.disabled =
                        true;

                    departurePicker.minute.disabled =
                        true;

                    departureInput.value = '';

                    showPickerNote(
                        departurePicker,
                        'Ngày này không còn đủ thời gian '
                        + 'để tạo chuyến bay.',
                        false
                    );

                    return;

                }

                departurePicker.hour.disabled =
                    false;

                departurePicker.minute.disabled =
                    false;

                /*
                 * Nếu ngày bay là ngày sớm nhất:
                 * Chỉ hiện các giờ hợp lệ.
                 */

                let minHour = 0;

                if (
                    activeDate === minimum.date
                ) {

                    minHour =
                        minimum.hour;

                }

                fillOptions(
                    departurePicker.hour,
                    minHour,
                    23,
                    selectedHour,
                    'Giờ'
                );

                /*
                 * Lọc phút tương ứng với giờ đã chọn.
                 */

                let minMinute = 0;

                if (
                    activeDate === minimum.date
                    && departurePicker.hour.value !== ''
                    && Number(departurePicker.hour.value)
                        === minimum.hour
                ) {

                    minMinute =
                        minimum.minute;

                }

                fillOptions(
                    departurePicker.minute,
                    minMinute,
                    59,
                    selectedMinute,
                    'Phút'
                );

                /*
                 * Cập nhật giá trị để gửi Controller.
                 */

                syncTimeValue(
                    departurePicker
                );

                /*
                 * Hiển thị giờ sớm nhất có thể chọn.
                 */

                if (
                    activeDate === minimum.date
                ) {

                    showPickerNote(
                        departurePicker,
                        'Giờ khởi hành sớm nhất: '
                        + minimum.time
                        + ' (giờ Việt Nam).',
                        true
                    );

                } else {

                    showPickerNote(
                        departurePicker,
                        'Có thể chọn từ 00:00 đến 23:59.',
                        true
                    );

                }

            }

            /*
            |--------------------------------------------------------------------------
            | LỌC GIỜ ĐẾN
            |--------------------------------------------------------------------------
            |
            | Cho phép chuyến bay đến ngày hôm sau.
            | Không cho giờ đến trùng giờ khởi hành.
            |
            */

            function filterArrivalTime() {

                const departureHour =
                    departurePicker.hour.value;

                const departureMinute =
                    departurePicker.minute.value;

                const arrivalHour =
                    arrivalPicker.hour.value;

                const arrivalMinute =
                    arrivalPicker.minute.value;

                fillOptions(
                    arrivalPicker.minute,
                    0,
                    59,
                    arrivalMinute,
                    'Phút'
                );

                /*
                 * Loại bỏ phút trùng giờ khởi hành.
                 */

                if (
                    departureHour !== ''
                    && departureMinute !== ''
                    && arrivalHour === departureHour
                ) {

                    Array.from(
                        arrivalPicker.minute.options
                    ).forEach(function (option) {

                        if (
                            option.value
                            === departureMinute
                        ) {

                            option.remove();

                        }

                    });

                }

                syncTimeValue(
                    arrivalPicker
                );

            }

            /*
            |--------------------------------------------------------------------------
            | XÓA THÔNG TIN XEM TRƯỚC
            |--------------------------------------------------------------------------
            */

            function clearPreview() {

                setText(
                    'preview-booking-close',
                    '---'
                );

                setText(
                    'preview-arrival',
                    '---'
                );

                setText(
                    'preview-checkin-open',
                    '---'
                );

                setText(
                    'preview-checkin-close',
                    '---'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | KIỂM TRA THỜI GIAN CHUYẾN BAY
            |--------------------------------------------------------------------------
            */

            function validateFlightTime() {

                const now =
                    currentServerTime();

                dateInput.setCustomValidity('');

                departurePicker.hour
                    .setCustomValidity('');

                departurePicker.minute
                    .setCustomValidity('');

                arrivalPicker.hour
                    .setCustomValidity('');

                arrivalPicker.minute
                    .setCustomValidity('');

                statusInput.setCustomValidity('');

                const departureAt =
                    parseVietnamTime(
                        dateInput.value,
                        departureInput.value
                    );

                let arrivalAt =
                    parseVietnamTime(
                        dateInput.value,
                        arrivalInput.value
                    );

                /*
                 * Chưa nhập đủ ngày và giờ.
                 */

                if (
                    !Number.isFinite(departureAt)
                    || !Number.isFinite(arrivalAt)
                ) {

                    clearPreview();

                    showMessage(
                        'Vui lòng chọn đầy đủ ngày, '
                        + 'giờ khởi hành và giờ đến.',
                        false
                    );

                    return false;

                }

                /*
                 * Không cho giờ đến bằng giờ đi.
                 */

                if (arrivalAt === departureAt) {

                    const error =
                        'Giờ đến không được trùng '
                        + 'giờ khởi hành.';

                    arrivalPicker.minute
                        .setCustomValidity(error);

                    showMessage(error, false);

                    return false;

                }

                /*
                 * Chuyến bay qua đêm.
                 */

                if (arrivalAt < departureAt) {

                    arrivalAt +=
                        24 * 60 * 60 * 1000;

                    showPickerNote(
                        arrivalPicker,
                        'Chuyến bay đến vào ngày hôm sau.',
                        true
                    );

                } else {

                    showPickerNote(
                        arrivalPicker,
                        'Chuyến bay đến trong cùng ngày.',
                        true
                    );

                }

                /*
                 * Tính các mốc thời gian.
                 */

                const bookingClosesAt =
                    departureAt
                    - bookingCloseMinutes * 60000;

                const checkInOpensAt =
                    departureAt
                    - checkInOpenMinutes * 60000;

                const checkInClosesAt =
                    departureAt
                    - checkInCloseMinutes * 60000;

                setText(
                    'preview-booking-close',
                    formatTime(bookingClosesAt)
                );

                setText(
                    'preview-arrival',
                    formatTime(arrivalAt)
                );

                setText(
                    'preview-checkin-open',
                    formatTime(checkInOpensAt)
                );

                setText(
                    'preview-checkin-close',
                    formatTime(checkInClosesAt)
                );

                /*
                 * Kiểm tra lịch bay có thay đổi không.
                 */

                const scheduleChanged =
                    !editing
                    || departureAt
                        !== originalDeparture * 1000
                    || arrivalAt
                        !== originalArrival * 1000;

                /*
                 * Không cho tạo lịch bay quá khứ.
                 */

                if (
                    scheduleChanged
                    && departureAt <= now
                ) {

                    const error =
                        'Ngày giờ khởi hành phải '
                        + 'lớn hơn thời gian hiện tại.';

                    departurePicker.hour
                        .setCustomValidity(error);

                    showMessage(error, false);

                    return false;

                }

                /*
                 * Không đổi lịch chuyến đã khởi hành.
                 */

                if (
                    editing
                    && scheduleChanged
                    && originalDeparture * 1000 <= now
                ) {

                    const error =
                        'Không thể thay đổi lịch bay '
                        + 'của chuyến đã khởi hành.';

                    departurePicker.hour
                        .setCustomValidity(error);

                    showMessage(error, false);

                    return false;

                }

                /*
                 * Không mở bán khi đã hết hạn đặt vé.
                 */

                if (
                    statusInput.value === 'open'
                    && now >= bookingClosesAt
                ) {

                    const error =
                        'Không thể mở bán. Chuyến bay '
                        + 'phải còn trên 60 phút '
                        + 'trước giờ khởi hành.';

                    statusInput.setCustomValidity(
                        error
                    );

                    showMessage(error, false);

                    return false;

                }

                /*
                 * Không hoàn thành trước giờ đến.
                 */

                if (
                    statusInput.value === 'completed'
                    && now < arrivalAt
                ) {

                    const error =
                        'Chưa đến giờ hạ cánh dự kiến '
                        + 'nên không thể chọn hoàn thành.';

                    statusInput.setCustomValidity(
                        error
                    );

                    showMessage(error, false);

                    return false;

                }

                showMessage(
                    'Thông tin thời gian chuyến bay hợp lệ.',
                    true
                );

                return true;

            }

            /*
            |--------------------------------------------------------------------------
            | CẬP NHẬT ĐỒNG HỒ
            |--------------------------------------------------------------------------
            */

            function updateClock() {

                setText(
                    'flight-realtime-clock',
                    formatTime(
                        currentServerTime()
                    )
                );

            }

            /*
            |--------------------------------------------------------------------------
            | KHI THAY ĐỔI NGÀY BAY
            |--------------------------------------------------------------------------
            */

            dateInput.addEventListener(
                'change',
                function () {

                    lastFilterKey = '';

                    filterDepartureTime(true);

                    filterArrivalTime();

                    validateFlightTime();

                }
            );

            /*
            |--------------------------------------------------------------------------
            | KHI THAY ĐỔI GIỜ KHỞI HÀNH
            |--------------------------------------------------------------------------
            */

            departurePicker.hour.addEventListener(
                'change',
                function () {

                    lastFilterKey = '';

                    filterDepartureTime(true);

                    syncTimeValue(
                        departurePicker
                    );

                    filterArrivalTime();

                    validateFlightTime();

                }
            );

            departurePicker.minute.addEventListener(
                'change',
                function () {

                    syncTimeValue(
                        departurePicker
                    );

                    filterArrivalTime();

                    validateFlightTime();

                }
            );

            /*
            |--------------------------------------------------------------------------
            | KHI THAY ĐỔI GIỜ ĐẾN
            |--------------------------------------------------------------------------
            */

            arrivalPicker.hour.addEventListener(
                'change',
                function () {

                    filterArrivalTime();

                    validateFlightTime();

                }
            );

            arrivalPicker.minute.addEventListener(
                'change',
                function () {

                    syncTimeValue(
                        arrivalPicker
                    );

                    validateFlightTime();

                }
            );

            /*
            |--------------------------------------------------------------------------
            | KHI THAY ĐỔI TRẠNG THÁI CHUYẾN BAY
            |--------------------------------------------------------------------------
            */

            statusInput.addEventListener(
                'change',
                function () {

                    lastFilterKey = '';

                    filterDepartureTime(true);

                    filterArrivalTime();

                    validateFlightTime();

                }
            );

            /*
            |--------------------------------------------------------------------------
            | KIỂM TRA LẠI TRƯỚC KHI LƯU
            |--------------------------------------------------------------------------
            */

            if (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        filterDepartureTime(true);

                        syncTimeValue(
                            departurePicker
                        );

                        syncTimeValue(
                            arrivalPicker
                        );

                        if (!validateFlightTime()) {

                            event.preventDefault();

                            form.reportValidity();

                        }

                    }
                );

            }

            /*
            |--------------------------------------------------------------------------
            | KHỞI TẠO
            |--------------------------------------------------------------------------
            */

            if (
                !editing
                && !dateInput.value
            ) {

                dateInput.value =
                    getMinimumDeparture(
                        currentServerTime()
                    ).date;

            }

            syncTimeValue(
                departurePicker
            );

            syncTimeValue(
                arrivalPicker
            );

            updateClock();

            filterDepartureTime(true);

            filterArrivalTime();

            validateFlightTime();

            /*
            |--------------------------------------------------------------------------
            | TỰ ĐỘNG CẬP NHẬT MỖI GIÂY
            |--------------------------------------------------------------------------
            */

            setInterval(
                function () {

                    updateClock();

                    filterDepartureTime();

                    validateFlightTime();

                },
                1000
            );

            document.addEventListener(
                'visibilitychange',
                function () {

                    if (!document.hidden) {

                        updateClock();

                        filterDepartureTime(true);

                        filterArrivalTime();

                        validateFlightTime();

                    }

                }
            );

        }

        /*
        |--------------------------------------------------------------------------
        | CHỜ GIAO DIỆN TẢI HOÀN TẤT
        |--------------------------------------------------------------------------
        */

        if (
            document.readyState === 'loading'
        ) {

            document.addEventListener(
                'DOMContentLoaded',
                initializeFlightTime
            );

        } else {

            initializeFlightTime();

        }

    })();

</script>