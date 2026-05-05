@extends('layouts.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Theo dõi đơn hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="{{ route('home') }}">Trang chủ</a> / <span>Theo dõi đơn hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-12">
                @if(count($bills) > 0)
                <div class="table-responsive">
                    <table class="shop_table">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày đặt</th>
                                <th>Sản phẩm</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bills as $bill)
                            <tr>
                                <td>#{{ $bill->id }}</td>
                                <td>{{ date('d/m/Y', strtotime($bill->date_order)) }}</td>
                                <td>
                                    <ul style="list-style: none; padding: 0;">
                                        @foreach($bill->bill_detail as $detail)
                                        <li>{{ $detail->product->name }} (x{{ $detail->quantity }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td><span style="color: #10b981; font-weight: bold;">{{ number_format($bill->total) }} đ</span></td>
                                <td>
                                    @if($bill->status == 0)
                                        <span class="label label-warning" style="background-color: #f59e0b; padding: 5px 10px; border-radius: 4px;">Đang chờ xử lý</span>
                                    @elseif($bill->status == 1)
                                        <span class="label label-info" style="background-color: #3b82f6; padding: 5px 10px; border-radius: 4px;">Đang chuẩn bị</span>
                                    @elseif($bill->status == 2)
                                        <span class="label label-primary" style="background-color: #8b5cf6; padding: 5px 10px; border-radius: 4px;">Đang giao hàng</span>
                                    @elseif($bill->status == 3)
                                        <span class="label label-success" style="background-color: #10b981; padding: 5px 10px; border-radius: 4px;">Đã giao hàng</span>
                                    @else
                                        <span class="label label-default" style="background-color: #6b7280; padding: 5px 10px; border-radius: 4px;">Hủy đơn</span>
                                    @endif

                                    @if($bill->status < 2)
                                    <div style="margin-top: 10px;">
                                        <a href="{{ route('edit_order', $bill->id) }}" class="btn btn-xs btn-primary" style="background: #10b981; border: none;"><i class="fa fa-edit"></i> Sửa thông tin</a>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center" style="padding: 100px 0;">
                    <i class="fa fa-shopping-bag" style="font-size: 80px; color: #374151; margin-bottom: 20px;"></i>
                    <h3>Bạn chưa có đơn hàng nào</h3>
                    <p style="margin-bottom: 30px;">Hãy tiếp tục mua sắm để ủng hộ chúng tôi!</p>
                    <a href="{{ route('home') }}" class="beta-btn primary">Mua sắm ngay <i class="fa fa-chevron-right"></i></a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
