<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Quản Lý Xe - Car Exhibition Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --secondary: #ec4899;
            --bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            transition: all 0.2s ease;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 50px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
        }

        .header-title h1 {
            font-weight: 800;
            font-size: 3rem;
            margin: 0;
            background: linear-gradient(to right, #818cf8, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.04em;
        }

        .header-title p {
            color: var(--text-muted);
            margin: 5px 0 0 0;
            font-size: 1.1rem;
        }

        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: white;
            text-decoration: none;
            border-radius: 16px;
            font-weight: 600;
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .add-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 30px -10px rgba(99, 102, 241, 0.6);
        }

        /* Premium Table Container */
        .table-wrapper {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.6);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        thead {
            background: rgba(255, 255, 255, 0.03);
        }

        th {
            padding: 24px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            font-size: 1rem;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.04);
            cursor: pointer;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .car-img-container {
            position: relative;
            width: 100px;
            height: 60px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border);
        }

        .car-img-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .model-cell {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .model-name {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.1rem;
        }

        .car-id {
            font-size: 0.75rem;
            color: var(--secondary);
            font-family: monospace;
            font-weight: 600;
        }

        .brand-badge {
            padding: 6px 16px;
            background: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(99, 102, 241, 0.2);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .desc-text {
            max-width: 320px;
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .date-cell {
            font-family: 'Outfit', sans-serif;
            font-weight: 500;
            color: #d1d5db;
        }

        .actions-group {
            display: flex;
            gap: 12px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.03);
            color: white;
        }

        .btn-view:hover { background: var(--primary); transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4); }
        .btn-edit:hover { background: var(--warning); transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.4); }
        .btn-delete { border: none; cursor: pointer; color: white; }
        .btn-delete:hover { background: var(--danger); transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.4); }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 40px;
            border-left: 5px solid #10b981;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .empty-state {
            padding: 80px 0;
            text-align: center;
        }

        .empty-state img {
            width: 120px;
            opacity: 0.3;
            margin-bottom: 20px;
        }

        @media (max-width: 1024px) {
            .table-wrapper { overflow-x: auto; }
            td { white-space: nowrap; }
            .desc-text { max-width: 200px; }
        }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div class="alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="header">
            <div class="header-title">
                <h1>Hệ Thống Quản Lý Xe</h1>
                <p>Theo dõi và quản lý dữ liệu xe tham gia triển lãm</p>
            </div>
            <a href="{{ route('cars.create') }}" class="add-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Thêm Xe Mới
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 120px;">Xe</th>
                        <th>Thông tin chi tiết</th>
                        <th>Hãng xe</th>
                        <th>Mô tả tóm tắt</th>
                        <th>Sản xuất</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $car)
                        <tr>
                            <td>
                                <div class="car-img-container">
                                    @php
                                        $imagePath = $car->image;
                                        if (!filter_var($imagePath, FILTER_VALIDATE_URL)) {
                                            $imagePath = asset('images/' . $imagePath);
                                        }
                                    @endphp
                                    <img src="{{ $imagePath }}" alt="{{ $car->model }}" class="car-img-thumb" onerror="this.src='https://via.placeholder.com/300x180/1e293b/cbd5e1?text=No+Image'">
                                </div>
                            </td>
                            <td>
                                <div class="model-cell">
                                    <span class="model-name">{{ $car->model }}</span>
                                    <span class="car-id">REF-ID: #CAR{{ str_pad($car->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="brand-badge">{{ $car->brand ? $car->brand->brand_name : 'N/A' }}</span>
                            </td>
                            <td>
                                <div class="desc-text">{{ $car->description }}</div>
                            </td>
                            <td>
                                <div class="date-cell">
                                    {{ \Carbon\Carbon::parse($car->produced_on)->format('M d, Y') }}
                                </div>
                            </td>
                            <td>
                                <div class="actions-group" style="justify-content: center;">
                                    <a href="{{ route('cars.show', $car->id) }}" class="action-btn btn-view" title="Xem chi tiết">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    <a href="{{ route('cars.edit', $car->id) }}" class="action-btn btn-edit" title="Sửa thông tin">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </a>
                                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Hệ thống xác nhận: Bạn chắc chắn muốn xóa xe này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete" title="Xóa dữ liệu">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <p style="color: var(--text-muted); font-size: 1.2rem;">Kho lưu trữ hiện đang trống.</p>
                                    <a href="{{ route('cars.create') }}" style="color: var(--primary); text-decoration: none;">Thêm dữ liệu xe ngay</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>