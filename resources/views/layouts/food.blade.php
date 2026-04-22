<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - AT10 Food Website</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/food.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="container nav-container">
        <div class="logo">
            <a href="{{ route('food.index') }}" style="text-decoration: none; color: white;">
                <h1>AT<span>10</span></h1>
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="{{ route('food.index') }}">Trang chủ</a></li>
                <li><a href="#">Giới thiệu</a></li>
                <li><a href="{{ route('food.index') }}">Sản phẩm</a></li>
                <li><a href="#">Liên hệ</a></li>
                <li><a href="#">Hướng dẫn</a></li>
                <li><a href="{{ route('food.create') }}" style="color: var(--primary-color);">+ Thêm mới</a></li>
            </ul>
        </nav>
        <form action="{{ route('food.index') }}" method="GET" class="search-form">
            <input type="text" name="key" placeholder="Tìm kiếm sản phẩm..." value="{{ request('key') }}">
            <button type="submit">
                <i class="fa fa-search"></i>
            </button>
        </form>
    </div>
</header>

<main class="container">
    @if(session('success') || session('thongbao'))
        <div class="alert-notification" style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 5px solid #43a047; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') ?? session('thongbao') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container">
        <p>&copy; 2026 AT10 Food - Sức khỏe từ thiên nhiên</p>
    </div>
</footer>

</body>
</html>
