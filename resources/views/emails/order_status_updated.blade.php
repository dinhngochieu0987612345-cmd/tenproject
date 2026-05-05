<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cập nhật trạng thái đơn hàng</title>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; }
        .header { background-color: #111827; color: #10b981; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; }
        .footer { background-color: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; border-radius: 0 0 8px 8px; }
        .status-box { background-color: #10b981; color: white; padding: 15px; border-radius: 8px; text-align: center; font-size: 18px; font-weight: bold; margin: 20px 0; }
        .order-info { margin-bottom: 20px; background: #f3f4f6; padding: 15px; border-radius: 8px; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LAPTOP STORE</h1>
            <p>Cập nhật trạng thái đơn hàng</p>
        </div>
        <div class="content">
            <p>Chào <strong>{{ $bill->customer->name }}</strong>,</p>
            <p>Đơn hàng của bạn vừa có cập nhật mới về trạng thái:</p>
            
            <div class="status-box">
                {{ $statusName }}
            </div>

            <div class="order-info">
                <p><strong>Mã đơn hàng:</strong> #{{ $bill->id }}</p>
                <p><strong>Ngày đặt:</strong> {{ $bill->date_order }}</p>
                <p><strong>Tổng thanh toán:</strong> {{ number_format($bill->total) }} đ</p>
            </div>

            <p>Bạn có thể nhấn vào nút bên dưới để xem chi tiết tiến trình giao hàng của mình:</p>

            <center>
                <a href="{{ route('track_order') }}" class="btn">Theo dõi đơn hàng</a>
            </center>

            <p style="margin-top: 30px;">Cảm ơn bạn đã tin tưởng và mua sắm tại Laptop Store!</p>
        </div>
        <div class="footer">
            <p>Đây là email tự động, vui lòng không phản hồi email này.</p>
            <p>&copy; 2026 Laptop Store. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
