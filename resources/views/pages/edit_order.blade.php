@extends('layouts.master')
@section('content')
    <div class="inner-header">
        <div class="container">
            <div class="pull-left">
                <h6 class="inner-title">Sửa thông tin đơn hàng #{{ $bill->id }}</h6>
            </div>
            <div class="pull-right">
                <div class="beta-breadcrumb font-body">
                    <a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('track_order') }}">Theo dõi đơn hàng</a>
                    / <span>Sửa thông tin</span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="container">
        <div id="content">
            <form action="{{ route('post_edit_order', $bill->id) }}" method="post" class="beta-form-checkout">
                @csrf
                <div class="row">
                <div class="col-sm-7">
                    <div class="beta-products-list" style="padding: 30px;">
                        <h4>Thông tin giao hàng</h4>
                        <div class="space20">&nbsp;</div>

                        <div class="form-block">
                            <label for="name">Họ tên*</label>
                            <input type="text" id="name" name="name" value="{{ $bill->customer->name }}" required style="width: 100%; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px;">
                        </div>

                        <div class="form-block">
                            <label for="address">Địa chỉ*</label>
                            <input type="text" id="address" name="address" value="{{ $bill->customer->address }}" required style="width: 100%; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px;">
                        </div>

                        <div class="form-block">
                            <label for="phone">Điện thoại*</label>
                            <input type="text" id="phone" name="phone" value="{{ $bill->customer->phone_number }}" required style="width: 100%; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px;">
                        </div>

                        <div class="form-block">
                            <label for="note">Ghi chú</label>
                            <textarea id="note" name="note" style="width: 100%; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px; height: 100px;">{{ $bill->customer->note }}</textarea>
                        </div>

                        <div class="space20">&nbsp;</div>
                        <div class="text-center">
                            <button type="submit" class="beta-btn primary">Lưu thay đổi <i class="fa fa-chevron-right"></i></button>
                            <a href="{{ route('track_order') }}" class="beta-btn" style="background: #374151; color: white;">Quay lại</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="beta-products-list" style="padding: 30px; background: #111827; border: 1px solid #374151; border-radius: 8px;">
                        <h4 style="color: #10b981; margin-bottom: 20px; font-weight: bold;">TÓM TẮT ĐƠN HÀNG</h4>
                        
                        <div style="background: #1f2937; border-radius: 8px; padding: 20px; border: 1px solid #374151;">
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #374151;">
                                <span style="color: #9ca3af; font-size: 14px;">Tạm tính:</span>
                                <span style="color: #f3f4f6; font-weight: 600;">{{ number_format($bill->total - $bill->shipping_fee + $bill->discount) }} đ</span>
                            </div>
                            
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #374151;">
                                <span style="color: #9ca3af; font-size: 14px;">Phí vận chuyển:</span>
                                <span style="color: #f3f4f6; font-weight: 600;">{{ number_format($bill->shipping_fee) }} đ</span>
                            </div>

                            @if($bill->discount > 0)
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #374151;">
                                <span style="color: #9ca3af; font-size: 14px;">Giảm giá ({{ $bill->coupon_code }}):</span>
                                <span style="color: #ef4444; font-weight: 600;">- {{ number_format($bill->discount) }} đ</span>
                            </div>
                            @endif

                            <div style="display: flex; justify-content: space-between; padding: 20px 0 10px 0;">
                                <span style="color: #10b981; font-weight: bold; font-size: 16px; text-transform: uppercase;">Tổng cộng:</span>
                                <span style="color: #10b981; font-weight: 800; font-size: 20px;">{{ number_format($bill->total) }} đ</span>
                            </div>
                        </div>

                        <div class="space20">&nbsp;</div>
                        <p style="font-size: 13px; font-style: italic; color: #9ca3af; line-height: 1.6;">* Bạn chỉ có thể sửa thông tin giao hàng khi đơn hàng chưa được giao.</p>
                    </div>
                </div>
                </div>
            </form>
        </div>
    </div>
@endsection