<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập - Tìm đồ thất lạc TVU</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f6fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        /* KHUNG ĐĂNG NHẬP */
        .container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            background: white;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,.12);
        }

        /* BÊN TRÁI */
        .left {
            width: 43%;
            background: linear-gradient(145deg, #8e1027, #c5223d);
            color: white;
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 45px;
        }

        .logo img {
            width: 95px;
            height: 95px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 7px;
        }

        .logo span {
            font-size: 38px;
            font-weight: bold;
        }

        .left h1 {
            font-size: 34px;
            line-height: 1.4;
            margin-bottom: 20px;
        }

        .left p {
            line-height: 1.9;
            color: #ffe6ea;
            font-size: 16px;
        }

        /* BÊN PHẢI */
        .right {
            flex: 1;
            padding: 75px 75px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            color: #292929;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 40px;
            font-size: 15px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 15px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 17px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #a71932;
            box-shadow: 0 0 0 3px rgba(167,25,50,.08);
        }

        /* NÚT ĐĂNG NHẬP */
        .btn {
            width: 100%;
            padding: 17px;
            background: #a71932;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #811226;
        }

        /* THÔNG BÁO LỖI */
        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 7px;
        }

        /* ĐĂNG KÝ */
        .register {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 15px;
        }

        .register a {
            color: #a71932;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }

        /* QUAY VỀ TRANG CHỦ */
        .back {
            text-align: center;
            margin-top: 25px;
        }

        .back a {
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }

        .back a:hover {
            color: #a71932;
        }

        /* ĐIỆN THOẠI */
        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .container {
                max-width: 480px;
                min-height: auto;
                flex-direction: column;
            }

            .left {
                width: 100%;
                padding: 30px;
            }

            .logo {
                margin-bottom: 25px;
            }

            .logo img {
                width: 65px;
                height: 65px;
            }

            .logo span {
                font-size: 30px;
            }

            .left h1 {
                font-size: 25px;
            }

            .left p {
                font-size: 14px;
            }

            .right {
                padding: 35px 25px;
            }

            .right h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- KHUNG GIỚI THIỆU -->
    <div class="left">

        <div class="logo">

            <img src="{{ asset('images/logo-tvu.png') }}"
                 alt="Logo Đại học Trà Vinh">

            <span>TVU</span>

        </div>

        <h1>
            Tìm lại điều bạn đã đánh mất
        </h1>

        <p>
            Hệ thống hỗ trợ sinh viên Đại học Trà Vinh
            đăng tin, tìm kiếm và nhận lại đồ thất lạc
            một cách nhanh chóng.
        </p>

    </div>

    <!-- KHUNG ĐĂNG NHẬP -->
    <div class="right">

        <h2>Đăng nhập</h2>

        <p class="subtitle">
            Chào mừng bạn quay trở lại hệ thống
        </p>

        @if ($errors->any())
            <div class="error" style="margin-bottom:15px">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Nhập địa chỉ email"
                    required
                >

            </div>

            <div class="form-group">

                <label>Mật khẩu</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Nhập mật khẩu"
                    required
                >

            </div>

            <button type="submit" class="btn">
                Đăng nhập
            </button>

        </form>

        <div class="register">

            Chưa có tài khoản?

            <a href="{{ route('register') }}">
                Đăng ký ngay
            </a>

        </div>

        <div class="back">

            <a href="{{ url('/') }}">
                ← Quay về trang chủ
            </a>

        </div>

    </div>

</div>

</body>
</html>
