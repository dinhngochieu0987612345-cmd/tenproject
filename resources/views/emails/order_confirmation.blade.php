<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Xác nhận đơn hàng</title>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; }
        .header { background-color: #111827; color: #10b981; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; }
        .footer { background-color: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; border-radius: 0 0 8px 8px; }
        .order-info { margin-bottom: 20px; background: #f3f4f6; padding: 15px; border-radius: 8px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .table th { color: #10b981; }
        .total-row { font-weight: bold; font-size: 18px; color: #10b981; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LAPTOP STORE</h1>
            <p>Cảm ơn bạn đã đặt hàng!</p>
        </div>
        <div class="content">
            <p>Chào <strong>{{ $bill->customer->name }}</strong>,</p>
            <p>Chúng tôi đã nhận được đơn hàng của bạn và đang tiến hành xử lý. Dưới đây là thông tin chi tiết đơn hàng của bạn:</p>
            
            <div class="order-info">
                <p><strong>Mã đơn hàng:</strong> #{{ $bill->id }}</p>
                <p><strong>Ngày đặt:</strong> {{ $bill->date_order }}</p>
                <p><strong>Trạng thái:</strong> Chờ xác nhận</p>
            </div>

            <h3>Chi tiết sản phẩm</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>SL</th>
                        <th>Giá</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bill->bill_detail as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ number_format($detail->unit_price) }} đ</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: right; padding-top: 20px;">Tạm tính:</td>
                        <td style="padding-top: 20px;">{{ number_format($bill->total - $bill->shipping_fee + $bill->discount) }} đ</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Phí ship:</td>
                        <td>{{ number_format($bill->shipping_fee) }} đ</td>
                    </tr>
                    @if($bill->discount > 0)
                    <tr>
                        <td colspan="2" style="text-align: right; color: #ef4444;">Giảm giá ({{ $bill->coupon_code }}):</td>
                        <td style="color: #ef4444;">- {{ number_format($bill->discount) }} đ</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td colspan="2" style="text-align: right;">Tổng cộng:</td>
                        <td>{{ number_format($bill->total) }} đ</td>
                    </tr>
                </tfoot>
            </table>

            <div style="margin-top: 30px;">
                <p><strong>Địa chỉ giao hàng:</strong><br>
                {{ $bill->customer->address }}<br>
                Điện thoại: {{ $bill->customer->phone_number }}</p>
            </div>

            <center>
                <a href="{{ route('track_order') }}" class="btn">Theo dõi đơn hàng</a>
            </center>
        </div>
        <div class="footer">
            <p>Đây là email tự động, vui lòng không phản hồi email này.</p>
            <p>&copy; 2026 Laptop Store. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
