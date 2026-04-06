<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Máy tính Cơ bản & Giải Phương Trình</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #000000;
            --primary-hover: #333333;
            --bg-color: #f8fafc;
            --surface: #ffffff;
            --surface-hover: #f1f5f9;
            --text-main: #000000;
            --text-muted: #64748b;
            --error: #ef4444;
            --success: #10b981;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
            color: var(--primary);
        }

        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
            color: var(--text-muted);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .input-group:focus-within label {
            color: var(--primary);
        }

        .input-group input[type="number"],
        .input-group input[type="text"] {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 1.2rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input[type="number"]:focus,
        .input-group input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.1);
            background: #ffffff;
        }

        .input-group input.is-invalid {
            border-color: var(--error);
            background: rgba(239, 68, 68, 0.05);
        }

        .input-group input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .input-group input[type="number"]::placeholder,
        .input-group input[type="text"]::placeholder {
            color: rgba(100, 116, 139, 0.5);
            font-size: 1rem;
        }

        .error-msg {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 6px;
            display: flex;
            align-items: center;
        }

        .operations {
            margin-bottom: 30px;
        }

        .operations>p {
            margin-bottom: 12px;
            font-size: 0.95rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .radio-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .radio-label:hover {
            background: var(--surface-hover);
        }

        .radio-label input[type="radio"] {
            display: none;
        }

        .radio-custom {
            width: 20px;
            height: 20px;
            border: 2px solid var(--border);
            border-radius: 50%;
            margin-right: 12px;
            position: relative;
            background: var(--surface);
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .radio-label input[type="radio"]:checked+.radio-custom {
            border-color: var(--primary);
        }

        .radio-label input[type="radio"]:checked+.radio-custom::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
        }

        .radio-label.selected {
            border-color: var(--primary);
            background: rgba(0, 0, 0, 0.05);
        }

        .buttons {
            display: flex;
            gap: 16px;
        }

        button {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .btn-submit {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-reset {
            background: rgba(100, 116, 139, 0.05);
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-reset:hover {
            background: rgba(100, 116, 139, 0.1);
            border-color: rgba(100, 116, 139, 0.2);
        }

        .btn-reset:active {
            transform: scale(0.98);
        }

        .result-box {
            margin-top: 30px;
            padding: 24px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 16px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .result-box strong {
            display: block;
            color: var(--success);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .result-box span {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-main);
            position: relative;
            z-index: 1;
        }

        /* Mobile responsive */
        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
                border-radius: 20px;
            }

            h1 {
                font-size: 1.5rem;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Máy Tính & Giải Phương Trình</h1>

        <form method="POST" action="{{ route('calculate') }}" id="calcForm">
            @csrf

            <div class="input-group">
                <label for="a">Hệ số a</label>
                <input type="text" name="a" id="a" value="{{ old('a', $a ?? '') }}" 
                    class="@error('a') is-invalid @enderror" placeholder="Nhập số..." autofocus oninput="hideError('a')">
                <div class="error-msg error-hideable" id="error-a" style="{{ $errors->has('a') ? '' : 'display:none' }}">
                    ❖ {{ $errors->first('a') ?: 'Vui lòng nhập hệ số a là một số hợp lệ.' }}
                </div>
            </div>

            <div class="input-group">
                <label for="b">Hệ số b</label>
                <input type="text" name="b" id="b" value="{{ old('b', $b ?? '') }}" 
                    class="@error('b') is-invalid @enderror" placeholder="Nhập số..." oninput="hideError('b')">
                <div class="error-msg error-hideable" id="error-b" style="{{ $errors->has('b') ? '' : 'display:none' }}">
                    ❖ {{ $errors->first('b') ?: 'Vui lòng nhập hệ số b là một số hợp lệ.' }}
                </div>
            </div>

            <div class="operations">
                <p>Chọn chế độ tính toán</p>

                <div class="radio-grid" style="margin-bottom: 20px;">
                    <label class="radio-label {{ (old('mode', $mode ?? 'linear') == 'linear') ? 'selected' : '' }}" id="label-mode-linear">
                        <input type="radio" name="mode" value="linear" id="mode-linear" onchange="toggleMode()" {{ (old('mode', $mode ?? 'linear') == 'linear') ? 'checked' : '' }}>
                        <div class="radio-custom"></div>
                        Giải phương trình bậc nhất (ax + b = 0)
                    </label>

                    <label class="radio-label {{ (old('mode', $mode ?? '') == 'calc') ? 'selected' : '' }}" id="label-mode-calc">
                        <input type="radio" name="mode" value="calc" id="mode-calc" onchange="toggleMode()" {{ (old('mode', $mode ?? '') == 'calc') ? 'checked' : '' }}>
                        <div class="radio-custom"></div>
                        Bảng tính (Cộng, Trừ, Nhân, Chia)
                    </label>
                </div>

                <div id="calc-options" style="display: {{ (old('mode', $mode ?? 'linear') == 'calc') ? 'block' : 'none' }};">
                    <p>Chọn phép tính cho Bảng tính</p>
                    @error('operation')
                        <div class="error-msg" style="margin-bottom: 15px;">❖ {{ $message }}</div>
                    @enderror
                    <div class="radio-grid">
                        <label class="radio-label {{ (old('operation', $operation ?? 'add') == 'add') ? 'selected' : '' }}">
                            <input type="radio" name="operation" value="add" {{ (old('operation', $operation ?? 'add') == 'add') ? 'checked' : '' }}>
                            <div class="radio-custom"></div>
                            Phép Cộng (a + b)
                        </label>

                        <label class="radio-label {{ (old('operation', $operation ?? '') == 'subtract') ? 'selected' : '' }}">
                            <input type="radio" name="operation" value="subtract" {{ (old('operation', $operation ?? '') == 'subtract') ? 'checked' : '' }}>
                            <div class="radio-custom"></div>
                            Phép Trừ (a - b)
                        </label>

                        <label class="radio-label {{ (old('operation', $operation ?? '') == 'multiply') ? 'selected' : '' }}">
                            <input type="radio" name="operation" value="multiply" {{ (old('operation', $operation ?? '') == 'multiply') ? 'checked' : '' }}>
                            <div class="radio-custom"></div>
                            Phép Nhân (a * b)
                        </label>

                        <label class="radio-label {{ (old('operation', $operation ?? '') == 'divide') ? 'selected' : '' }}">
                            <input type="radio" name="operation" value="divide" {{ (old('operation', $operation ?? '') == 'divide') ? 'checked' : '' }}>
                            <div class="radio-custom"></div>
                            Phép Chia (a / b)
                        </label>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="final_operation" id="final_operation" value="{{ old('operation', $operation ?? 'linear') }}">

            <div class="buttons">
                <button type="submit" class="btn-submit" onclick="return prepareSubmit()">Bắt đầu Tính</button>
                <button type="button" class="btn-reset" onclick="resetForm()">Làm mới</button>
            </div>
        </form>

        @if(isset($result))
            <div id="resultDiv" class="result-box">
                <strong>Kết quả</strong>
                <span>{!! nl2br(e($result)) !!}</span>
            </div>
        @endif
    </div>

    <script>
        // Cập nhật hiệu ứng border và background cho thẻ label chứa radio btn
        function updateRadioSelection() {
            const allLabels = document.querySelectorAll('.radio-label');
            allLabels.forEach(label => label.classList.remove('selected'));
            
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            checkedRadios.forEach(radio => {
                const label = radio.closest('.radio-label');
                if(label) label.classList.add('selected');
            });
        }

        const radios = document.querySelectorAll('input[type="radio"]');
        radios.forEach(radio => {
            radio.addEventListener('change', updateRadioSelection);
        });

        function toggleMode() {
            const mode = document.querySelector('input[name="mode"]:checked');
            if (!mode) return;
            const calcOptions = document.getElementById('calc-options');
            if (mode.value === 'calc') {
                calcOptions.style.display = 'block';
            } else {
                calcOptions.style.display = 'none';
            }
            updateRadioSelection();
        }
        
        // Gọi 1 lần lúc trang load
        document.addEventListener('DOMContentLoaded', () => {
            toggleMode();
        });

        function prepareSubmit() {
            const a = document.getElementById('a');
            const b = document.getElementById('b');
            let isValid = true;

            if (a.value.trim() === '' || isNaN(a.value.trim())) {
                showError('a', 'Hệ số a phải là một giá trị số hợp lệ.');
                isValid = false;
            }

            if (b.value.trim() === '' || isNaN(b.value.trim())) {
                showError('b', 'Hệ số b phải là một giá trị số hợp lệ.');
                isValid = false;
            }

            if (!isValid) return false;

            const mode = document.querySelector('input[name="mode"]:checked');
            if (mode && mode.value === 'linear') {
                document.getElementById('final_operation').value = 'linear';
                document.querySelectorAll('input[name="operation"]').forEach(el => el.disabled = true);
                document.getElementById('final_operation').name = 'operation';
            }
            return true;
        }

        function showError(fieldId, message) {
            const input = document.getElementById(fieldId);
            const errorDiv = document.getElementById('error-' + fieldId);
            if (input) input.classList.add('is-invalid');
            if (errorDiv) {
                errorDiv.innerText = '❖ ' + message;
                errorDiv.style.display = 'flex';
            }
        }

        function hideError(fieldId) {
            const input = document.getElementById(fieldId);
            const errorDiv = document.getElementById('error-' + fieldId);
            if (input) input.classList.remove('is-invalid');
            if (errorDiv) errorDiv.style.display = 'none';
        }

        function resetForm() {
            // Xóa dữ liệu input
            document.getElementById('a').value = '';
            document.getElementById('b').value = '';

            // Ẩn kết quả nếu có
            const resultDiv = document.getElementById('resultDiv');
            if (resultDiv) {
                resultDiv.style.display = 'none';
            }

            // Ẩn thông báo lỗi và xóa class is-invalid
            const errorMsgs = document.querySelectorAll('.error-hideable');
            errorMsgs.forEach(msg => msg.style.display = 'none');
            document.querySelectorAll('input').forEach(input => input.classList.remove('is-invalid'));

            // Reset chế độ về "Giải phương trình"
            const linearMode = document.getElementById('mode-linear');
            if (linearMode) {
                linearMode.checked = true;
                toggleMode();
            }
            
            // Đặt phép tính về mặc định "Cộng" nếu Bảng tính được chọn trong tương lai
            const addOp = document.querySelector('input[name="operation"][value="add"]');
            if (addOp) addOp.checked = true;
            updateRadioSelection();

            // Đặt con trỏ vào ô hệ số a
            document.getElementById('a').focus();
        }
    </script>
</body>

</html>