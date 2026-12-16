<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý bài đăng - TVU Thất Lạc</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263238;
            background:
                radial-gradient(circle at 10% 15%, rgba(0, 128, 80, 0.13), transparent 28%),
                radial-gradient(circle at 90% 80%, rgba(34, 139, 94, 0.13), transparent 30%),
                linear-gradient(135deg, #e8f5ee, #f4f8f6, #e5f1eb);
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            background: linear-gradient(120deg, #087b48, #11965c);
            color: white;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 4px 15px rgba(0, 80, 45, 0.2);
        }

        .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 5px;
        }

        .header-text h2 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .header-text p {
            margin: 0;
            font-size: 15px;
        }

        /* NỘI DUNG */
        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .top h2 {
            color: #126b43;
            margin: 0;
            font-size: 25px;
        }

        .total {
            margin-top: 12px;
            color: #555;
        }

        /* NÚT */
        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .blue {
            background: #2867d8;
        }

        .green {
            background: #16834e;
        }

        .red {
            background: #dc3545;
        }

        .orange {
            background: #e56b16;
        }

        /* THẺ BÀI ĐĂNG */
        .post-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 15px;
            padding: 23px;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(0, 70, 40, 0.09);
            border: 1px solid rgba(20, 120, 75, 0.08);
            transition: 0.2s;
        }

        .post-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 25px rgba(0, 70, 40, 0.14);
        }

        .post-card h3 {
            color: #087b48;
            margin-top: 0;
            margin-bottom: 16px;
        }

        .post-info {
            margin: 10px 0;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background: #fff0c2;
            color: #946200;
        }

        .approved {
            background: #d9f5e5;
            color: #087b48;
        }

        .rejected {
            background: #ffe0e0;
            color: #b42323;
        }

        .resolved {
            background: #dceaff;
            color: #2459a6;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .actions form {
            margin: 0;
        }

        /* THÔNG BÁO */
        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #d9f5e5;
            color: #087b48;
        }

        .error {
            background: #ffe0e0;
            color: #b42323;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            background: white;
            border-radius: 14px;
            color: #777;
        }

        .pagination {
            margin: 25px 0;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #087b48;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .header {
                padding: 14px 18px;
            }

            .logo {
                width: 58px;
                height: 58px;
            }

            .header-text h2 {
                font-size: 19px;
            }

            .container {
                margin-top: 25px;
            }

            .top h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER CÓ LOGO -->
    <div class="header">

        <a href="/" title="Về trang chủ">
            <img
                src="{{ asset('images/logo-tvu.png') }}"
                alt="Logo Đại học Trà Vinh"
                class="logo"
            >
        </a>

        <div class="header-text">
            <h2>TVU - THẤT LẠC</h2>
            <p>Hệ thống quản lý đồ thất lạc Đại học Trà Vinh</p>
        </div>

    </div>

    <div class="container">

        <!-- TIÊU ĐỀ -->
        <div class="top">

            <div>
                <h2>QUẢN LÝ BÀI ĐĂNG</h2>

                <div class="total">
                    Tổng số bài đăng:
                    <strong>{{ $posts->total() }}</strong>
                </div>
            </div>

            <a
                href="{{ route('admin.recovery-requests.index') }}"
                class="btn blue"
            >
                QUẢN LÝ YÊU CẦU
            </a>

        </div>

        <!-- THÔNG BÁO -->
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- DANH SÁCH BÀI ĐĂNG -->
        @forelse($posts as $post)

            <div class="post-card">

                <h3>{{ $post->title }}</h3>

                <div class="post-info">
                    <strong>Loại bài đăng:</strong>

                    @if($post->type === 'found')
                        ĐÃ NHẶT ĐƯỢC ĐỒ
                    @else
                        ĐANG TÌM ĐỒ BỊ MẤT
                    @endif
                </div>

                <div class="post-info">
                    <strong>Danh mục:</strong>
                    {{ $post->category->name ?? 'Chưa phân loại' }}
                </div>

                <div class="post-info">
                    <strong>Người đăng:</strong>
                    {{ $post->user->name ?? 'Không xác định' }}
                </div>

                <div class="post-info">
                    <strong>Địa điểm:</strong>
                    {{ $post->location }}
                </div>

                <div class="post-info">
                    <strong>Ngày xảy ra:</strong>

                    {{ $post->event_date
                        ? \Carbon\Carbon::parse($post->event_date)->format('d/m/Y')
                        : 'Chưa cập nhật' }}
                </div>

                <div class="post-info">
                    <strong>Mô tả:</strong>
                    <p>{{ $post->description }}</p>
                </div>

                <div class="post-info">
                    <strong>Trạng thái:</strong>

                    @if($post->status === 'pending')
                        <span class="status pending">Chờ duyệt</span>

                    @elseif($post->status === 'approved')
                        <span class="status approved">Đã duyệt</span>

                    @elseif($post->status === 'rejected')
                        <span class="status rejected">Đã từ chối</span>

                    @elseif($post->status === 'resolved')
                        <span class="status resolved">Đã giải quyết</span>

                    @endif
                </div>

                <!-- CÁC NÚT CHỨC NĂNG -->
                <div class="actions">

                    @if($post->status === 'pending')

                        <!-- DUYỆT -->
                        <form
                            action="{{ route('admin.posts.approve', $post->id) }}"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc muốn duyệt bài đăng này?')"
                        >
                            @csrf

                            <button type="submit" class="btn green">
                                DUYỆT BÀI
                            </button>
                        </form>

                        <!-- TỪ CHỐI -->
                        <form
                            action="{{ route('admin.posts.reject', $post->id) }}"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc muốn từ chối bài đăng này?')"
                        >
                            @csrf

                            <button type="submit" class="btn red">
                                TỪ CHỐI
                            </button>
                        </form>

                    @endif

                    <!-- CHỈ ADMIN GỐC ĐƯỢC XÓA -->
                    @if(auth()->check() && auth()->user()->email === 'admin@gmail.com')

                        <form
                            action="{{ route('admin.posts.destroy', $post->id) }}"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc muốn xóa bài đăng này? Các yêu cầu nhận lại liên quan cũng sẽ bị xóa!')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn orange">
                                XÓA BÀI ĐĂNG
                            </button>
                        </form>

                    @endif

                </div>

            </div>

        @empty

            <div class="empty">
                <h3>Chưa có bài đăng nào</h3>
                <p>Hiện tại hệ thống chưa có bài đăng.</p>
            </div>

        @endforelse

        <!-- PHÂN TRANG -->
        <div class="pagination">
            {{ $posts->links() }}
        </div>

        <a href="/" class="back">
            ← Quay về trang chủ
        </a>

    </div>

</body>
</html>
