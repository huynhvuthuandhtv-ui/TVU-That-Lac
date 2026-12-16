<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký nhận lại đồ - TVU THẤT LẠC</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f6f3;
            color: #333;
        }

        header {
            background: #075b39;
            color: white;
            padding: 20px 7%;
        }

        header h2 {
            font-size: 24px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 15px;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #075b39;
            text-align: center;
            margin-bottom: 12px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .item-info {
            background: #edf7f0;
            border-left: 5px solid #087b46;
            padding: 18px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .item-info h3 {
            color: #075b39;
            margin-bottom: 10px;
        }

        .item-info p {
            margin: 7px 0;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #087b46;
        }

        .required {
            color: red;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 6px;
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            background: #ffecec;
            color: #b00020;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .back-btn {
            padding: 13px 20px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        button {
            background: #087b46;
            color: white;
            flex: 1;
        }

        button:hover {
            background: #075b39;
        }

        .back-btn {
            background: #ddd;
            color: #333;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #666;
        }

        @media (max-width: 600px) {
            .form-box {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>
        <a href="{{ url('/') }}">TVU - THẤT LẠC</a>
    </h2>
</header>

<div class="container">

    <div class="form-box">

        <h1>ĐĂNG KÝ NHẬN LẠI ĐỒ</h1>

        <p class="subtitle">
            Vui lòng cung cấp thông tin để quản trị viên xác minh.
        </p>

        {{-- Thông tin bài đăng --}}
        <div class="item-info">

            <h3>Thông tin món đồ đang tìm chủ</h3>

            <p>
                <strong>Tên món đồ:</strong>
                {{ $post->title }}
            </p>

            <p>
                <strong>Địa điểm tìm thấy:</strong>
                {{ $post->location }}
            </p>

            <p>
                <strong>Mô tả:</strong>
                {{ $post->description }}
            </p>

            @if($post->event_date)
                <p>
                    <strong>Ngày đăng sự việc:</strong>
                    {{ $post->event_date }}
                </p>
            @endif

        </div>

        {{-- Hiển thị thông báo lỗi --}}
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                Vui lòng kiểm tra lại thông tin đã nhập.
            </div>
        @endif

        {{-- Form đăng ký nhận lại --}}
        <form action="{{ route('recovery.store', $post->id) }}"
              method="POST">

            @csrf

            {{-- Thời gian bị mất --}}
            <div class="form-group">

                <label for="lost_at">
                    Thời gian bạn bị mất đồ
                </label>

                <input
                    type="datetime-local"
                    id="lost_at"
                    name="lost_at"
                    value="{{ old('lost_at') }}"
                >

                @error('lost_at')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Địa điểm bị mất --}}
            <div class="form-group">

                <label for="lost_location">
                    Địa điểm bạn bị mất đồ
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="lost_location"
                    name="lost_location"
                    value="{{ old('lost_location') }}"
                    placeholder="Ví dụ: Phòng học, thư viện, sân trường..."
                    required
                >

                @error('lost_location')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Đặc điểm nhận dạng --}}
            <div class="form-group">

                <label for="identifying_details">
                    Đặc điểm nhận dạng món đồ
                    <span class="required">*</span>
                </label>

                <textarea
                    id="identifying_details"
                    name="identifying_details"
                    placeholder="Mô tả màu sắc, nhãn hiệu, đặc điểm riêng, vật dụng bên trong..."
                    required
                >{{ old('identifying_details') }}</textarea>

                @error('identifying_details')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Mô tả bổ sung --}}
            <div class="form-group">

                <label for="description">
                    Thông tin bổ sung
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Cung cấp thêm thông tin nếu có..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Số điện thoại --}}
            <div class="form-group">

                <label for="phone">
                    Số điện thoại liên hệ
                    <span class="required">*</span>
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Nhập số điện thoại liên hệ"
                    required
                >

                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Nút chức năng --}}
            <div class="buttons">

                <a href="{{ route('posts.index') }}"
                   class="back-btn">
                    Quay lại
                </a>

                <button type="submit">
                    GỬI YÊU CẦU NHẬN LẠI
                </button>

            </div>

        </form>

    </div>

</div>

<footer>
    Website tìm kiếm đồ thất lạc - Đại học Trà Vinh
    <br>
    Hỗ trợ sinh viên kết nối và tìm lại tài sản.
</footer>

</body>
</html>
