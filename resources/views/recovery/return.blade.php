<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi yêu cầu trả đồ - TVU</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f8f4;
            color: #333;
        }

        header {
            background: #16834b;
            padding: 15px 8%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 18px;
            color: white;
            text-decoration: none;
        }

        .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
        }

        .container {
            max-width: 750px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0001;
        }

        h2 {
            color: #16834b;
            margin-bottom: 20px;
        }

        .post-info {
            background: #f0f8f2;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 15px 0 7px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #16834b;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #ffe6e6;
            color: #b00020;
        }

        .alert-success {
            background: #d9f5e4;
            color: #087b46;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        button, .back {
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        button {
            background: #16834b;
        }

        button:hover {
            background: #10663a;
        }

        .back {
            background: #777;
        }

        .back:hover {
            background: #555;
        }

        @media(max-width: 600px) {
            header {
                padding: 15px;
            }

            .logo {
                width: 60px;
                height: 60px;
            }

            .container {
                margin: 15px;
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons button,
            .buttons a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="brand">

        <img src="{{ asset('images/logo-tvu.png') }}"
             class="logo"
             alt="Logo TVU">

        <div>
            <h2 style="color:white;margin-bottom:5px">
                TVU - THẤT LẠC
            </h2>
            <p>Đại học Trà Vinh</p>
        </div>

    </a>
</header>

<div class="container">

    <h2>GỬI YÊU CẦU TRẢ ĐỒ</h2>

    <p style="margin-bottom:20px">
        Vui lòng điền thông tin để quản trị viên xác minh
        và hỗ trợ trả đồ cho người bị mất.
    </p>

    <!-- THÔNG TIN BÀI ĐĂNG -->
    <div class="post-info">

        <strong>Bài đăng cần trả đồ:</strong>

        <p>
            <strong>Tiêu đề:</strong>
            {{ $post->title }}
        </p>

        <p>
            <strong>Người bị mất:</strong>
            {{ $post->user->name ?? 'Không rõ' }}
        </p>

        <p>
            <strong>Địa điểm mất:</strong>
            {{ $post->location }}
        </p>

    </div>

    <!-- THÔNG BÁO -->
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            Vui lòng kiểm tra lại thông tin đã nhập.
        </div>
    @endif

    <!-- FORM GỬI YÊU CẦU -->
    <form action="{{ route('recovery.return.store', $post->id) }}"
          method="POST">

        @csrf

        <!-- NGÀY NHẶT -->
        <label>Ngày nhặt được đồ</label>

        <input type="date"
               name="found_at"
               value="{{ old('found_at') }}">

        @error('found_at')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- ĐỊA ĐIỂM NHẶT -->
        <label>Địa điểm nhặt được đồ *</label>

        <input type="text"
               name="found_location"
               value="{{ old('found_location') }}"
               placeholder="Ví dụ: Thư viện, phòng học, khu B2..."
               maxlength="255"
               required>

        @error('found_location')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- ĐẶC ĐIỂM NHẬN DẠNG -->
        <label>Đặc điểm để nhận dạng món đồ *</label>

        <textarea name="identifying_details"
                  maxlength="2000"
                  required
                  placeholder="Mô tả màu sắc, nhãn hiệu, đặc điểm riêng...">{{ old('identifying_details') }}</textarea>

        @error('identifying_details')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- MÔ TẢ THÊM -->
        <label>Mô tả thêm</label>

        <textarea name="description"
                  maxlength="3000"
                  placeholder="Thông tin bổ sung...">{{ old('description') }}</textarea>

        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- SỐ ĐIỆN THOẠI -->
        <label>Số điện thoại liên hệ *</label>

        <input type="tel"
               name="phone"
               value="{{ old('phone') }}"
               placeholder="Nhập số điện thoại"
               maxlength="20"
               required>

        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- NÚT CHỨC NĂNG -->
        <div class="buttons">

            <button type="submit">
                GỬI YÊU CẦU TRẢ ĐỒ
            </button>

            <a href="{{ route('posts.show', $post->id) }}"
               class="back">
                Quay lại
            </a>

        </div>

    </form>

</div>

</body>
</html>
