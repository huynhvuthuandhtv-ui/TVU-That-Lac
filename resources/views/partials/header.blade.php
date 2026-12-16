<header class="tvu-header">
    <a href="/" class="tvu-brand">

        <img
            src="{{ asset('images/logo-tvu.png') }}"
            alt="Logo Đại học Trà Vinh"
            class="tvu-logo"
        >

        <div class="tvu-brand-text">
            <h2>TVU - HỆ THỐNG TÌM ĐỒ THẤT LẠC</h2>
            <p>ĐẠI HỌC TRÀ VINH</p>
        </div>

    </a>
</header>

<style>
    .tvu-header {
        width: 100%;
        background: #087b43;
        padding: 12px 5%;
        color: white;
        box-sizing: border-box;
    }

    .tvu-brand {
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
        text-decoration: none;
    }

    .tvu-logo {
        width: 65px;
        height: 65px;
        object-fit: contain;
        background: white;
        padding: 4px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .tvu-brand-text h2 {
        margin: 0;
        font-size: 21px;
        color: white;
    }

    .tvu-brand-text p {
        margin: 6px 0 0;
        font-size: 13px;
        color: white;
    }

    @media (max-width: 600px) {
        .tvu-logo {
            width: 52px;
            height: 52px;
        }

        .tvu-brand-text h2 {
            font-size: 15px;
        }
    }
</style>
