<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng tin - Tìm đồ thất lạc TVU</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f6fa;
            padding: 35px 15px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #a71932;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #444;
            margin-bottom: 9px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #a71932;
            box-shadow: 0 0 0 3px rgba(167,25,50,.08);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .hint {
            color: #888;
            font-size: 12px;
            margin-top: 7px;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .error-box {
            background: #fff0f0;
            border: 1px solid #ffcaca;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .notice {
            background: #fff5e8;
            color: #885b17;
            border: 1px solid #ffe0aa;
            padding: 14px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .submit {
            background: #a71932;
            color: white;
        }

        .submit:hover {
            background: #811226;
        }

        .cancel {
            background: #eee;
            color: #555;
        }

        .cancel:hover {
            background: #ddd;
        }

        @media(max-width: 600px) {
            .container {
                padding: 22px 18px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Đăng tin thất lạc</h1>
        <p>Chia sẻ thông tin để cộng đồng sinh viên TVU cùng hỗ trợ bạn.</p>
    </div>

    <div class="notice">
        <strong>Lưu ý:</strong> Tin đăng sẽ được gửi đến hệ thống
        và chờ duyệt trước khi hiển thị công khai.
        Không đăng mật khẩu hoặc thông tin cá nhân nhạy cảm.
    </div>

    @if (session('success'))
        <div style="background:#e8f5e9;color:#256b32;padding:14px;border-radius:8px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            <strong style="color:#c62828;">Vui lòng kiểm tra lại:</strong>

            @foreach ($errors->all() as $error)
                <div class="error">{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('posts.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="form-group">
                <label>Loại tin *</label>

                <select name="type" required>
                    <option value="">-- Chọn loại tin --</option>

                    <option value="lost" {{ old('type') == 'lost' ? 'selected' : '' }}>
                        Tôi bị mất đồ
                    </option>

                    <option value="found" {{ old('type') == 'found' ? 'selected' : '' }}>
                        Tôi nhặt được đồ
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Danh mục *</label>

                <select name="category_id" required>
                    <option value="">-- Chọn danh mục --</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <div class="form-group">
            <label>Tên đồ vật *</label>

            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   placeholder="Ví dụ: Ví màu đen, điện thoại Samsung..."
                   maxlength="255"
                   required>
        </div>

        <div class="form-group">
            <label>Mô tả chi tiết *</label>

            <textarea name="description"
                      placeholder="Mô tả đặc điểm nhận dạng của đồ vật..."
                      required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Địa điểm mất hoặc nhặt được *</label>

            <input type="text"
                   name="location"
                   value="{{ old('location') }}"
                   placeholder="Ví dụ: Khu A, Đại học Trà Vinh..."
                   maxlength="255"
                   required>
        </div>

        <div class="form-group">
            <label>Ngày mất hoặc nhặt được</label>

            <input type="date"
                   name="event_date"
                   value="{{ old('event_date') }}">
        </div>

        <div class="form-group">
            <label>Hình ảnh đồ vật</label>

            <input type="file"
                   name="image"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <p class="hint">
                Chấp nhận JPG, JPEG, PNG, WEBP.
                Dung lượng tối đa 5 MB.
            </p>
        </div>

        <div class="buttons">

            <button type="button"
                    class="cancel"
                    onclick="window.location.href='{{ route('posts.index') }}'">
                Quay lại
            </button>

            <button type="submit" class="submit" id="submitBtn">
                Gửi tin đăng
            </button>

        </div>

    </form>

</div>

</body>
</html>
