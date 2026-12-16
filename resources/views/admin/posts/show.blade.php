<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chi tiết bài đăng - TVU Thất Lạc</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #edf5f0;
            color: #333;
        }

        header {
            background: linear-gradient(120deg, #087b48, #15965c);
            color: white;
            padding: 18px 5%;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 4px;
        }

        header h2 {
            margin: 0 0 6px;
        }

        header p {
            margin: 0;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 15px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2.title {
            color: #087b48;
            margin-top: 0;
        }

        .info {
            margin: 15px 0;
            line-height: 1.6;
        }

        .info strong {
            color: #087b48;
        }

        .description {
            background: #f1f7f3;
            padding: 18px;
            border-radius: 10px;
            margin-top: 20px;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #e0f5e8;
            color: #087b48;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 13px 18px;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-align: center;
        }

        .green {
            background: #12834e;
        }

        .blue {
            background: #2867d8;
        }

        .gray {
            background: #777;
        }

        .btn:hover {
            opacity: 0.85;
        }

        @media(max-width: 600px) {
            .card {
                padding: 20px;
            }

            header h2 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/">
        <img
            src="{{ asset('images/logo-tvu.png') }}"
            alt="Logo TVU"
            class="logo"
        >
    </a>

    <div>
        <h2>TVU - THẤT LẠC</h2>
        <p>Hệ thống tìm kiếm và trao trả đồ thất lạc</p>
    </div>
</header>

<div class="container">

    <div class="card">

        <h2 class="title">CHI TIẾT BÀI ĐĂNG</h2>

        <div class="info">
            <strong>Tiêu đề:</strong>
            {{ $post->title }}
        </div>

        <div class="info">
            <strong>Loại tin:</strong>

            @if($post->type === 'lost')
                Tìm đồ bị mất
            @else
                Đã tìm thấy đồ
            @endif
        </div>

        <div class="info">
            <strong>Danh mục:</strong>
            {{ $post->category->name ?? 'Chưa phân loại' }}
        </div>

        <div class="info">
            <strong>Địa điểm:</strong>
            {{ $post->location }}
        </div>

        <div class="info">
            <strong>Ngày xảy ra:</strong>
            {{ $post->event_date
                ? \Carbon\Carbon::parse($post->event_date)->format('d/m/Y')
                : 'Chưa cập nhật' }}
        </div>

        <div class="info">
            <strong>Người đăng:</strong>
            {{ $post->user->name ?? 'Không xác định' }}
        </div>

        <div class="info">
            <strong>Trạng thái:</strong>

            @if($post->status === 'approved')
                <span class="status">Đã duyệt</span>
            @elseif($post->status === 'resolved')
                <span class="status">Đã giải quyết</span>
            @elseif($post->status === 'pending')
                <span class="status">Đang chờ duyệt</span>
            @else
                <span class="status">{{ $post->status }}</span>
            @endif
        </div>

        <div class="description">
            <strong>Mô tả chi tiết:</strong>
            <p>{{ $post->description }}</p>
        </div>

        <!-- CÁC CHỨC NĂNG LIÊN HỆ -->

        @if(
            auth()->check() &&
            $post->status === 'approved' &&
            auth()->id() != $post->user_id
        )

            <div class="actions">

                @if($post->type === 'found')

                    <a
                        href="{{ route('recovery.create', $post->id) }}"
                        class="btn green"
                    >
                        ĐĂNG KÝ NHẬN LẠI ĐỒ
                    </a>

                @elseif($post->type === 'lost')

                    <a
                        href="{{ route('recovery.return.create', $post->id) }}"
                        class="btn green"
                    >
                        TÔI ĐÃ NHẶT ĐƯỢC MÓN ĐỒ NÀY
                    </a>

                @endif

            </div>

        @elseif(!auth()->check())

            <p style="color:#b36b00; margin-top:20px;">
                Bạn cần đăng nhập để đăng ký nhận lại hoặc báo đã nhặt được đồ.
            </p>

            <a href="{{ route('login') }}" class="btn blue">
                ĐĂNG NHẬP
            </a>

        @endif

        <div class="actions">
            <a href="{{ route('posts.index') }}" class="btn gray">
                QUAY LẠI DANH SÁCH
            </a>
        </div>

    </div>

</div>

</body>
</html>
