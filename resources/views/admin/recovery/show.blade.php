<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chi tiết yêu cầu - TVU</title>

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
            padding: 18px 5%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .brand img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
        }

        .brand a {
            color: white;
            text-decoration: none;
        }

        .brand h2 {
            margin: 0;
            font-size: 23px;
        }

        .brand p {
            margin: 8px 0 0;
            font-size: 14px;
        }

        main {
            max-width: 900px;
            margin: 35px auto;
            padding: 20px;
        }

        .page-title {
            color: #087b43;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .section-title {
            color: #087b43;
            border-bottom: 2px solid #e5eee8;
            padding-bottom: 12px;
            margin-top: 10px;
        }

        .info {
            margin: 15px 0;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .status, .type {
            display: inline-block;
            padding: 7px 14px;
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

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 25px 0;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            margin-top: 8px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            resize: vertical;
        }

        textarea:focus {
            outline: none;
            border-color: #087b43;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin-top: 12px;
        }

        .green {
            background: #087b43;
        }

        .green:hover {
            background: #065f35;
        }

        .red {
            background: #dc2626;
        }

        .red:hover {
            background: #b91c1c;
        }

        .back {
            display: inline-block;
            color: #087b43;
            text-decoration: none;
            margin-top: 25px;
            font-weight: bold;
        }

        .success, .error, .note {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .note {
            background: #f0fdf4;
            border-left: 4px solid #087b43;
            margin-top: 15px;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .brand img {
                width: 60px;
                height: 60px;
            }

            .brand h2 {
                font-size: 18px;
            }

            main {
                padding: 12px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">

        <a href="/">
            <img src="{{ asset('images/logo-tvu.png') }}"
                 alt="Logo Đại học Trà Vinh">
        </a>

        <div>
            <h2><a href="/">TVU - THẤT LẠC</a></h2>
            <p>Hệ thống quản lý đồ thất lạc Đại học Trà Vinh</p>
        </div>

    </div>
</header>

<main>

    @php
        $isReturn = $recoveryRequest->request_type === 'return';
    @endphp

    <h2 class="page-title">CHI TIẾT YÊU CẦU</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">

        <h3 class="section-title">LOẠI YÊU CẦU</h3>

        <p class="info">
            @if($isReturn)
                <span class="type return">
                    NGƯỜI NHẶT ĐƯỢC MUỐN TRẢ ĐỒ
                </span>
            @else
                <span class="type claim">
                    NGƯỜI MẤT ĐỒ MUỐN NHẬN LẠI
                </span>
            @endif
        </p>

        <hr>

        <h3 class="section-title">THÔNG TIN MÓN ĐỒ</h3>

        <p class="info">
            <strong>Tên món đồ:</strong>
            {{ $recoveryRequest->post->title ?? 'Không còn dữ liệu' }}
        </p>

        <p class="info">
            <strong>Danh mục:</strong>
            {{ $recoveryRequest->post->category->name ?? 'Không xác định' }}
        </p>

        <p class="info">
            <strong>Người đăng tin:</strong>
            {{ $recoveryRequest->post->user->name ?? 'Không xác định' }}
        </p>

        <p class="info">
            <strong>Địa điểm trong bài đăng:</strong>
            {{ $recoveryRequest->post->location ?? 'Không xác định' }}
        </p>

        <p class="info"><strong>Mô tả món đồ:</strong></p>

        <div class="note">
            {{ $recoveryRequest->post->description ?? 'Không có mô tả' }}
        </div>

        <hr>

        <h3 class="section-title">THÔNG TIN NGƯỜI GỬI YÊU CẦU</h3>

        <p class="info">
            <strong>Họ tên:</strong>
            {{ $recoveryRequest->user->name ?? 'Không xác định' }}
        </p>

        <p class="info">
            <strong>Email:</strong>
            {{ $recoveryRequest->user->email ?? 'Không xác định' }}
        </p>

        <p class="info">
            <strong>Số điện thoại:</strong>
            {{ $recoveryRequest->phone ?? 'Chưa cung cấp' }}
        </p>

        <p class="info">
            <strong>Ngày gửi:</strong>
            {{ $recoveryRequest->created_at?->format('d/m/Y H:i') ?? 'Không xác định' }}
        </p>

        <hr>

        @if($isReturn)

            <h3 class="section-title">THÔNG TIN NHẶT ĐƯỢC ĐỒ</h3>

            <p class="info">
                <strong>Ngày nhặt được:</strong>
                {{ $recoveryRequest->found_at?->format('d/m/Y') ?? 'Không cung cấp' }}
            </p>

            <p class="info">
                <strong>Nơi nhặt được:</strong>
                {{ $recoveryRequest->found_location ?? 'Không cung cấp' }}
            </p>

        @else

            <h3 class="section-title">THÔNG TIN THẤT LẠC</h3>

            <p class="info">
                <strong>Ngày thất lạc:</strong>
                {{ $recoveryRequest->lost_at?->format('d/m/Y') ?? 'Không cung cấp' }}
            </p>

            <p class="info">
                <strong>Nơi thất lạc:</strong>
                {{ $recoveryRequest->lost_location ?? 'Không cung cấp' }}
            </p>

        @endif

        <p class="info">
            <strong>Đặc điểm nhận dạng:</strong>
        </p>

        <div class="note">
            {{ $recoveryRequest->identifying_details ?? 'Không cung cấp' }}
        </div>

        <p class="info"><strong>Mô tả thêm:</strong></p>

        <div class="note">
            {{ $recoveryRequest->description ?: 'Không có thông tin bổ sung.' }}
        </div>

        <hr>

        <h3 class="section-title">TRẠNG THÁI YÊU CẦU</h3>

        <p class="info">
            @if($recoveryRequest->status === 'pending')
                <span class="status pending">ĐANG CHỜ XỬ LÝ</span>
            @elseif($recoveryRequest->status === 'approved')
                <span class="status approved">ĐÃ ĐƯỢC DUYỆT</span>
            @elseif($recoveryRequest->status === 'rejected')
                <span class="status rejected">ĐÃ BỊ TỪ CHỐI</span>
            @endif
        </p>

        @if($recoveryRequest->admin_note)
            <p class="info"><strong>Ghi chú của Admin:</strong></p>

            <div class="note">
                {{ $recoveryRequest->admin_note }}
            </div>
        @endif

        @if($recoveryRequest->status === 'pending')

            <hr>

            <h3 class="section-title">XỬ LÝ YÊU CẦU</h3>

            <form method="POST"
                  action="{{ route('admin.recovery-requests.approve', $recoveryRequest->id) }}">

                @csrf

                <label>Ghi chú Admin (không bắt buộc)</label>

                <textarea name="admin_note"
                          rows="3"
                          maxlength="2000"
                          placeholder="Nhập ghi chú nếu có...">{{ old('admin_note') }}</textarea>

                <button type="submit"
                        class="btn green"
                        onclick="return confirm('Bạn xác nhận đã kiểm tra và xác minh việc bàn giao đồ?')">
                    XÁC NHẬN ĐÃ BÀN GIAO
                </button>

            </form>

            <form method="POST"
                  action="{{ route('admin.recovery-requests.reject', $recoveryRequest->id) }}">

                @csrf

                <label>Lý do từ chối yêu cầu</label>

                <textarea name="admin_note"
                          rows="3"
                          maxlength="2000"
                          required
                          placeholder="Nhập lý do từ chối...">{{ old('admin_note') }}</textarea>

                <button type="submit"
                        class="btn red"
                        onclick="return confirm('Bạn có chắc chắn muốn từ chối yêu cầu này?')">
                    TỪ CHỐI YÊU CẦU
                </button>

            </form>

        @else

            <div class="note">
                Yêu cầu này đã được xử lý.
                Không thể duyệt hoặc từ chối thêm lần nữa.
            </div>

        @endif

        <a class="back"
           href="{{ route('admin.recovery-requests.index') }}">
            ← QUAY LẠI DANH SÁCH YÊU CẦU
        </a>

    </div>

</main>

<footer>
    © Đại học Trà Vinh - TVU THẤT LẠC
</footer>

</body>
</html>
