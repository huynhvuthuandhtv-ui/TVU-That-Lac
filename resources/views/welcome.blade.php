<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tìm đồ thất lạc - Đại học Trà Vinh</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        /* THANH ĐẦU TRANG */
        header {
            background: #075b39;
            color: white;
            padding: 12px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* LOGO VÀ TÊN WEBSITE */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
            cursor: pointer;
        }

        .logo:hover {
            color: white;
        }

        .logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 4px;
        }

        .logo h2 {
            font-size: 23px;
        }

        .logo p {
            font-size: 13px;
            margin-top: 5px;
        }

        /* MENU ĐIỀU HƯỚNG */
        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #f0a52b;
        }

        nav span {
            font-size: 14px;
        }

        nav button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* PHẦN TÌM KIẾM VÀ ẢNH NỀN */
        .hero {
            background:
                linear-gradient(
                    rgba(0, 75, 45, 0.68),
                    rgba(0, 75, 45, 0.68)
                ),
                url("{{ asset('images/nen-tvu.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            color: white;
            text-align: center;
            padding: 85px 20px;
            min-height: 300px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 25px;
        }

        /* THANH TÌM KIẾM */
        .search-box {
            max-width: 600px;
            margin: auto;
            display: flex;
            background: white;
            padding: 6px;
            border-radius: 8px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            padding: 13px;
            border: none;
            outline: none;
            font-size: 15px;
        }

        .search-box button {
            background: #f0a52b;
            border: none;
            padding: 12px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-box button:hover {
            background: #dc921c;
        }

        /* NỘI DUNG CHÍNH */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 25px;
            color: #075b39;
        }

        /* DANH MỤC */
        .categories {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .category {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px #00000010;
            text-decoration: none;
            transition: 0.2s;
        }

        .category:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px #00000020;
        }

        .category h3 {
            color: #075b39;
            margin-bottom: 10px;
        }

        .category p {
            color: #666;
            font-size: 14px;
        }

        /* NÚT XEM TẤT CẢ BÀI ĐĂNG */
        .all-posts {
            display: inline-block;
            padding: 12px 24px;
            background: #f0a52b;
            color: #222;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .all-posts:hover {
            background: #dc921c;
        }

        /* KHU VỰC ĐĂNG TIN */
        .notice {
            margin-top: 40px;
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }

        .notice h2 {
            color: #075b39;
            margin-bottom: 12px;
        }

        .post-button {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 25px;
            background: #087849;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .post-button:hover {
            background: #06452d;
        }

        /* CHÂN TRANG */
        footer {
            margin-top: 50px;
            padding: 25px;
            text-align: center;
            background: #06452d;
            color: white;
            line-height: 1.8;
        }

        /* GIAO DIỆN ĐIỆN THOẠI */
        @media (max-width: 600px) {
            header {
                padding: 18px;
                justify-content: center;
            }

            .logo {
                width: 100%;
                justify-content: center;
            }

            .logo img {
                width: 50px;
                height: 50px;
            }

            nav {
                justify-content: center;
                gap: 12px;
            }

            .hero {
                padding: 55px 15px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .hero p {
                font-size: 15px;
            }

            .search-box button {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<!-- THANH ĐẦU TRANG -->
<header>

    <!-- BẤM LOGO ĐỂ QUAY VỀ TRANG CHỦ -->
    <a href="{{ url('/') }}" class="logo">

        <img src="{{ asset('images/logo-tvu.png') }}"
             alt="Logo Đại học Trà Vinh">

        <div>
            <h2>TVU - THẤT LẠC</h2>
            <p>Hệ thống tìm kiếm đồ thất lạc</p>
        </div>

    </a>

    <!-- MENU -->
    <nav>

        <a href="/">Trang chủ</a>

        <a href="{{ route('posts.index') }}">
            Tất cả bài đăng
        </a>

        @auth

            <a href="{{ route('posts.create') }}">
                Đăng tin mới
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.posts.index') }}">
                    Quản trị
                </a>
            @endif

            <span>
                Xin chào, {{ Auth::user()->name }}
            </span>

            <form method="POST"
                  action="{{ route('logout') }}"
                  style="display:inline">

                @csrf

                <button type="submit">
                    Đăng xuất
                </button>

            </form>

        @else

            <a href="{{ route('login') }}">
                Đăng nhập
            </a>

            <a href="{{ route('register') }}">
                Đăng ký
            </a>

        @endauth

    </nav>

</header>

<!-- PHẦN TÌM KIẾM -->
<section class="hero">

    <h1>TÌM KIẾM ĐỒ THẤT LẠC</h1>

    <p>
        Kết nối người mất đồ và người nhặt được
        tại Đại học Trà Vinh
    </p>

    <form class="search-box"
          action="{{ route('posts.index') }}"
          method="GET">

        <input
            type="text"
            name="q"
            placeholder="Nhập tên đồ vật cần tìm..."
        >

        <button type="submit">
            Tìm kiếm
        </button>

    </form>

</section>

<!-- NỘI DUNG CHÍNH -->
<div class="container">

    <h2 class="section-title">
        DANH MỤC ĐỒ THẤT LẠC
    </h2>

    <div style="text-align:center;">

        <a href="{{ route('posts.index') }}"
           class="all-posts">

            Xem tất cả bài đăng

        </a>

    </div>

    <!-- DANH SÁCH DANH MỤC -->
    <div class="categories">

        <a href="{{ route('posts.index', ['q' => 'Điện thoại']) }}"
           class="category">

            <h3>Điện thoại</h3>
            <p>Điện thoại và phụ kiện</p>

        </a>

        <a href="{{ route('posts.index', ['q' => 'Ví tiền']) }}"
           class="category">

            <h3>Ví tiền</h3>
            <p>Ví tiền và tiền mặt</p>

        </a>

        <a href="{{ route('posts.index', ['q' => 'Giấy tờ']) }}"
           class="category">

            <h3>Giấy tờ</h3>
            <p>Giấy tờ cá nhân và tài liệu</p>

        </a>

        <a href="{{ route('posts.index', ['q' => 'Chìa khóa']) }}"
           class="category">

            <h3>Chìa khóa</h3>
            <p>Các loại chìa khóa</p>

        </a>

    </div>

    <!-- KHU VỰC ĐĂNG TIN -->
    <div class="notice">

        <h2>BẠN ĐANG CẦN TÌM ĐỒ?</h2>

        <p>
            Hãy đăng thông tin về món đồ bị mất hoặc
            thông báo khi bạn nhặt được đồ.
        </p>

        @auth

            <a href="{{ route('posts.create') }}"
               class="post-button">

                Đăng tin mới

            </a>

        @else

            <a href="{{ route('login') }}"
               class="post-button">

                Đăng nhập để đăng tin

            </a>

        @endauth

    </div>

</div>

<!-- CHÂN TRANG -->
<footer>

    <p>
        Website tìm kiếm đồ thất lạc - Đại học Trà Vinh
    </p>

    <p>
        Hỗ trợ sinh viên kết nối và tìm lại tài sản
    </p>

</footer>

</body>
</html>
