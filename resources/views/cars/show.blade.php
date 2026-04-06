<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $car->model }} - Trang Thông Tin Xe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b82f6;
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .showcase-container {
            width: 100%;
            max-width: 1000px;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-weight: 800;
            font-size: 2.5rem;
            margin: 0;
            background: linear-gradient(to right, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .header p {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .car-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            display: flex;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6);
        }

        .image-section {
            flex: 1.2;
            position: relative;
            overflow: hidden;
            background-color: #000;
        }

        .image-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
            opacity: 0.9;
        }

        .car-card:hover .image-section img {
            transform: scale(1.05);
            opacity: 1;
        }

        .details-section {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .car-title {
            font-size: 2rem;
            font-weight: 600;
            margin: 0 0 5px 0;
            color: #ffffff;
            text-transform: capitalize;
        }

        .car-id-badge {
            display: inline-block;
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 25px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            width: fit-content;
        }

        .spec-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .spec-item {
            display: flex;
            flex-direction: column;
        }

        .spec-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .spec-value {
            font-size: 1.15rem;
            font-weight: 400;
            color: #e2e8f0;
            line-height: 1.5;
            text-transform: capitalize;
        }

        .action-btn {
            margin-top: 35px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
        }

        @media (max-width: 768px) {
            .car-card {
                flex-direction: column;
            }
            .image-section img {
                height: 350px;
            }
        }
    </style>
</head>
<body>

    <div class="showcase-container">
        <div class="header">
            <h1>Triển Lãm Ô Tô Cao Cấp</h1>
            <p>Trải nghiệm Tinh hoa Thiết kế Ô tô</p>
        </div>

        <div class="car-card">
            <div class="image-section">
                <!-- Hiển thị hình ảnh từ thư mục public/images/ -->
                <img src="{{ asset('images/' . $car->image) }}" alt="{{ $car->model }}">
            </div>
            
            <div class="details-section">
                <h2 class="car-title">{{ $car->model }}</h2>
                <div class="car-id-badge">ID Xe: {{ $car->id }}</div>
                
                <ul class="spec-list">
                    <li class="spec-item">
                        <span class="spec-label">Hãng Xe</span>
                        <span class="spec-value">{{ $car->brand ? $car->brand->brand_name : 'N/A' }}</span>
                        @if($car->brand && $car->brand->description)
                            <span class="spec-value" style="font-size: 0.9rem; color: var(--text-muted); margin-top: 4px;">
                                ({{ $car->brand->description }})
                            </span>
                        @endif
                    </li>
                    <li class="spec-item">
                        <span class="spec-label">Mô tả chi tiết</span>
                        <span class="spec-value">{{ $car->description }}</span>
                    </li>
                    <li class="spec-item">
                        <span class="spec-label">Ngày sản xuất</span>
                        <!-- Format ngày tháng cho rõ ràng hơn -->
                        <span class="spec-value">{{ date('d/m/Y', strtotime($car->produced_on)) }}</span>
                    </li>
                </ul>

                <div style="display: flex; gap: 15px;">
                    <button class="action-btn">Liên hệ Tư vấn</button>
                    <a href="{{ route('cars.index') }}" class="action-btn" style="background: rgba(255,255,255,0.1); text-decoration: none; text-align: center;">Quay lại</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
