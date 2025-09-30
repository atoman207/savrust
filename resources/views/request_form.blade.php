<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レポート送信フォーム</title>
    <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@400;600;700;800&family=Noto+Serif+JP:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 24px;
            font-family: 'Shippori Mincho', 'Yu Mincho', 'Hiragino Mincho ProN', 'Noto Serif JP', serif;
            font-weight: 700;
            letter-spacing: 0.02em;
            font-size: 1.8rem;
            line-height: 1.3;
        }
        .form-group {
            margin-bottom: 20px;
        }
        h2 {
            font-family: 'Noto Serif JP', 'Yu Mincho', 'Hiragino Mincho ProN', serif;
            font-weight: 700;
            font-size: 1.5rem;
            line-height: 1.3;
            letter-spacing: 0.02em;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        .required {
            color: red;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .row {
            display: flex;
            gap: 20px;
        }
        .col {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 レポート送信フォーム</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('submitForm') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="company">会社名 <span class="required">*</span></label>
                        <input type="text" id="company" name="company" value="{{ old('company') }}" required>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="person">担当者名 <span class="required">*</span></label>
                        <input type="text" id="person" name="person" value="{{ old('person') }}" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="site">現場・店舗</label>
                        <input type="text" id="site" name="site" value="{{ old('site') }}">
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="store">店舗名</label>
                        <input type="text" id="store" name="store" value="{{ old('store') }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="work_type">工事分類 <span class="required">*</span></label>
                        <input type="text" id="work_type" name="work_type" value="{{ old('work_type') }}" required>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="task_type">作業分類 <span class="required">*</span></label>
                        <input type="text" id="task_type" name="task_type" value="{{ old('task_type') }}" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="request_detail">依頼内容</label>
                <textarea id="request_detail" name="request_detail">{{ old('request_detail') }}</textarea>
            </div>

            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="start_time">作業開始時間</label>
                        <input type="datetime-local" id="start_time" name="start_time" value="{{ old('start_time') }}">
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="end_time">作業終了時間</label>
                        <input type="datetime-local" id="end_time" name="end_time" value="{{ old('end_time') }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="visit_status">訪問状況 <span class="required">*</span></label>
                <select id="visit_status" name="visit_status" required>
                    <option value="">選択してください</option>
                    <option value="完了" {{ old('visit_status') == '完了' ? 'selected' : '' }}>完了</option>
                    <option value="未完了" {{ old('visit_status') == '未完了' ? 'selected' : '' }}>未完了</option>
                    <option value="再訪問必要" {{ old('visit_status') == '再訪問必要' ? 'selected' : '' }}>再訪問必要</option>
                </select>
            </div>

            <div class="form-group">
                <label for="repair_place">修理場所</label>
                <input type="text" id="repair_place" name="repair_place" value="{{ old('repair_place') }}">
            </div>

            <div class="form-group">
                <label for="visit_status_detail">訪問時状況</label>
                <textarea id="visit_status_detail" name="visit_status_detail">{{ old('visit_status_detail') }}</textarea>
            </div>

            <div class="form-group">
                <label for="work_detail">作業詳細</label>
                <textarea id="work_detail" name="work_detail">{{ old('work_detail') }}</textarea>
            </div>

            <div class="form-group">
                <label for="images">画像添付 (最大10枚、合計5MBまで)</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*">
            </div>

            <div class="form-group">
                <label for="signature">署名</label>
                <input type="text" id="signature" name="signature" value="{{ old('signature') }}" placeholder="署名データ">
            </div>

            <button type="submit">📧 レポートを送信</button>
        </form>
    </div>
</body>
</html>
