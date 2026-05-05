@extends('layouts.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Liên hệ</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="{{ route('home') }}">Trang chủ</a> / <span>Liên hệ</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content" class="space-top-none">
        <div class="space50">&nbsp;</div>
        <div class="row">
            <div class="col-sm-8">
                <h2>Biểu mẫu liên hệ</h2>
                <div class="space20">&nbsp;</div>
                <p>Nếu bạn có bất kỳ thắc mắc nào về sản phẩm, dịch vụ hoặc đơn hàng, vui lòng gửi tin nhắn cho chúng tôi. Đội ngũ hỗ trợ sẽ phản hồi bạn trong thời gian sớm nhất.</p>
                <div class="space20">&nbsp;</div>
                
                @if(Session::has('thongbao'))
                    <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
                @endif

                <form action="{{ route('post_contact') }}" method="post" class="contact-form">
                    @csrf
                    <div class="form-block">
                        <input name="name" type="text" placeholder="Họ tên của bạn" style="width: 100%; padding: 12px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px; margin-bottom: 15px;">
                    </div>
                    <div class="form-block">
                        <input name="email" type="email" placeholder="Địa chỉ Email (Bắt buộc)" required style="width: 100%; padding: 12px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px; margin-bottom: 15px;">
                    </div>
                    <div class="form-block">
                        <input name="subject" type="text" placeholder="Chủ đề" style="width: 100%; padding: 12px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px; margin-bottom: 15px;">
                    </div>
                    <div class="form-block">
                        <textarea name="message" placeholder="Nội dung tin nhắn..." required style="width: 100%; padding: 12px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px; height: 150px; margin-bottom: 15px;"></textarea>
                    </div>
                    <div class="form-block">
                        <button type="submit" class="beta-btn primary">Gửi tin nhắn <i class="fa fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
            <div class="col-sm-4">
                <h2>Thông tin liên hệ</h2>
                <div class="space20">&nbsp;</div>

                <div class="contact-info" style="background: #111827; padding: 25px; border-radius: 8px; border: 1px solid #374151;">
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #10b981;"><i class="fa fa-map-marker"></i> Địa chỉ</h5>
                        <p style="color: #9ca3af;">99 Tô Hiến Thành, Phước Mỹ, Sơn Trà, Đà Nẵng</p>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #10b981;"><i class="fa fa-phone"></i> Điện thoại</h5>
                        <p style="color: #9ca3af;">(+84) 123 456 789</p>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #10b981;"><i class="fa fa-envelope"></i> Email hỗ trợ</h5>
                        <p style="color: #9ca3af;">support@laptopstore.vn</p>
                    </div>

                    <div>
                        <h5 style="color: #10b981;"><i class="fa fa-clock-o"></i> Giờ làm việc</h5>
                        <p style="color: #9ca3af;">Thứ 2 - Thứ 7: 8:00 - 21:00<br>Chủ nhật: 9:00 - 17:00</p>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
