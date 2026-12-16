<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý yêu cầu - TVU</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f3f6f4;
            color: #333;
        }

        header {
            background: #087b43;
            color: white;
            padding: 16px 5%;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        header img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 4px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        header h2 {
            margin: 0;
        }

        header p {
            margin-bottom: 0;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card {
            background: white;
            padding: 22px;
            margin: 18px 0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #087b43;
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #087b43;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 8px;
        }

        .btn:hover {
            background: #065f35;
        }

        .status,
        .type {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #a16207;
        }

        .approved {
            background: #dcfce7;
            color: #087b43;
        }

        .rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        .claim {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .return {
            background: #ffedd5;
            color: #c2410c;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .back {
            color: #087b43;
            text-decoration: none;
        }

        .pagination {
            margin-top: 25px;
        }

        .info {
            line-height: 1.7;
        }

        @media (max-width: 600px) {
            main {
                padding: 12px;
            }

            .card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/">
        <img src="{{ asset('images/logo-tvu.png') }}" alt="Logo TVU">
    </a>

    <div>
        <h2>
            <a href="/">TVU - THẤT LẠC</a>
        </h2>

        <p>Hệ thống quản lý đồ thất lạc Đại học Trà Vinh</p>
    </div>
</header>

<main>

    <div class="heading">
        <h2>QUẢN LÝ YÊU CẦU</h2>

        <a class="back" href="{{ route('admin.posts.index') }}">
            ← Quản lý bài đăng
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <p>
        Tổng số yêu cầu:
        <strong>{{ $requests->total() }}</strong>
    </p>

    @forelse($requests as $item)

        <div class="card">

            <h3>
                {{ $item->post->title ?? 'Bài đăng không còn tồn tại' }}
            </h3>

            <div class="info">

                <p>
                    <strong>Loại yêu cầu:</strong>

                    @if($item->request_type === 'return')
                        <span class="type return">
                            NGƯỜI NHẶT ĐƯỢC MUỐN TRẢ ĐỒ
                        </span>
                    @else
                        <span class="type claim">
                            NGƯỜI MẤT ĐỒ MUỐN NHẬN LẠI
                        </span>
                    @endif
                </p>

                <p>
                    <strong>Người gửi yêu cầu:</strong>
                    {{ $item->user->name ?? 'Không xác định' }}
                </p>

                <p>
                    <strong>Số điện thoại:</strong>
                    {{ $item->phone ?? 'Chưa cung cấp' }}
                </p>

                @if($item->request_type === 'return')

                    <p>
                        <strong>Ngày nhặt được:</strong>
                        {{ $item->found_at ? \Carbon\Carbon::parse($item->found_at)->format('d/m/Y') : 'Chưa cung cấp' }}
                    </p>

                    <p>
                        <strong>Nơi nhặt được:</strong>
                        {{ $item->found_location ?? 'Chưa cung cấp' }}
                    </p>

                @else

                    <p>
                        <strong>Ngày thất lạc:</strong>
                        {{ $item->lost_at ? \Carbon\Carbon::parse($item->lost_at)->format('d/m/Y') : 'Chưa cung cấp' }}
                    </p>

                    <p>
                        <strong>Nơi thất lạc:</strong>
                        {{ $item->lost_location ?? 'Chưa cung cấp' }}
                    </p>

                @endif

                <p>
                    <strong>Ngày gửi yêu cầu:</strong>
                    {{ $item->created_at->format('d/m/Y H:i') }}
                </p>

                <p>
                    <strong>Trạng thái:</strong>

                    @if($item->status === 'pending')
                        <span class="status pending">Chờ xử lý</span>
                    @elseif($item->status === 'approved')
                        <span class="status approved">Đã duyệt</span>
                    @elseif($item->status === 'rejected')
                        <span class="status rejected">Đã từ chối</span>
                    @else
                        <span class="status">{{ $item->status }}</span>
                    @endif
                </p>

            </div>

            <a class="btn"
               href="{{ route('admin.recovery-requests.show', $item->id) }}">
                XEM CHI TIẾT
            </a>

        </div>

    @empty

        <div class="card empty">
            <h3>Chưa có yêu cầu nào</h3>

            <p>
                Hiện tại chưa có người dùng gửi yêu cầu nhận lại hoặc trả đồ.
            </p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $requests->links() }}
    </div>

</main>

</body>
</html>
