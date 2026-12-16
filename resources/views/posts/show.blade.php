<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết bài đăng - TVU THẤT LẠC</title>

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
            color: white;
            padding: 15px 8%;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 18px;
            text-decoration: none;
            color: white;
            width: fit-content;
        }

        .header-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .header-text h1 {
            font-size: 24px;
            margin-bottom: 7px;
        }

        .header-text p {
            font-size: 14px;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0001;
        }

        h2 {
            color: #16834b;
            margin-bottom: 20px;
        }

        .post-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            background: #eee;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .info {
            line-height: 2;
            font-size: 16px;
        }

        .info strong {
            color: #16834b;
        }

        .description {
            margin-top: 20px;
            padding: 15px;
            background: #f3f8f4;
            border-radius: 8px;
            line-height: 1.7;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .green {
            background: #16834b;
        }

        .orange {
            background: #e58b19;
        }

        .gray {
            background: #777;
        }

        .message {
            background: #e2f5e8;
            color: #16834b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            header {
                padding: 15px;
            }

            .header-logo {
                width: 60px;
                height: 60px;
            }

            .header-text h1 {
                font-size: 18px;
            }

            .header-text p {
                font-size: 12px;
            }

            .container {
                margin: 15px;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="header-brand">
        <img
            src="{{ asset('images/logo-tvu.png') }}"
            alt="Logo Đại học Trà Vinh"
            class="header-logo">

        <div class="header-text">
            <h1>TVU - THẤT LẠC</h1>
            <p>Hệ thống tìm kiếm đồ thất lạc Đại học Trà Vinh</p>
        </div>
    </a>
</header>

<div class="container">

    <h2>CHI TIẾT BÀI ĐĂNG</h2>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if($post->image)
        <img
            src="{{ asset('storage/' . $post->image) }}"
            class="post-image"
            alt="Hình ảnh đồ thất lạc">
    @endif

    <div class="info">

        <p>
            <strong>Tiêu đề:</strong>
            {{ $post->title }}
        </p>

        <p>
            <strong>Loại tin:</strong>
            {{ $post->type == 'lost' ? 'Tìm đồ bị mất' : 'Đã tìm thấy đồ' }}
        </p>

        <p>
            <strong>Danh mục:</strong>
            {{ $post->category->name ?? 'Chưa phân loại' }}
        </p>

        <p>
            <strong>Địa điểm:</strong>
            {{ $post->location }}
        </p>

        <p>
            <strong>Ngày xảy ra:</strong>
            {{ $post->event_date ?? 'Chưa cập nhật' }}
        </p>

        <p>
            <strong>Người đăng:</strong>
            {{ $post->user->name ?? 'Không rõ' }}
        </p>

    </div>

    <div class="description">
        <strong>Mô tả chi tiết:</strong>
        <p>{{ $post->description }}</p>
    </div>

    <div class="buttons">

        <a href="{{ route('posts.index') }}" class="btn gray">
            Quay lại danh sách
        </a>

        @auth

            {{-- NGƯỜI BỊ MẤT ĐĂNG KÝ NHẬN LẠI ĐỒ --}}
            @if($post->type == 'found'
                && $post->status == 'approved'
                && $post->user_id != auth()->id())

                <a href="{{ route('recovery.create', $post->id) }}"
                   class="btn green">
                    Đăng ký nhận lại đồ
                </a>

            @endif

            {{-- NGƯỜI NHẶT ĐƯỢC GỬI YÊU CẦU TRẢ ĐỒ --}}
            @if($post->type == 'lost'
                && $post->status == 'approved'
                && $post->user_id != auth()->id())

                <a href="{{ route('recovery.return.create', $post->id) }}"
                   class="btn orange">
                    Tôi đã tìm thấy đồ này - Trả đồ
                </a>

            @endif

        @endauth

    </div>

</div>

</body>
</html>
