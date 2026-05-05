@extends('layouts.admin')
@section('content')
<h1 class="page-header">Quản lý đơn hàng
    <small>Danh sách</small>
</h1>

@if(Session::has('success'))
    <div class="alert alert-success">{{Session::get('success')}}</div>
@endif
@if(Session::has('error'))
    <div class="alert alert-danger">{{Session::get('error')}}</div>
@endif

<ul class="nav nav-tabs" role="tablist">
    <li role="presentation" class="active"><a href="#tab-new" aria-controls="tab-new" role="tab" data-toggle="tab">Đơn Mới ({{ $bills->where('status', 0)->count() }})</a></li>
    <li role="presentation"><a href="#tab-delivering" aria-controls="tab-delivering" role="tab" data-toggle="tab">Đang Giao ({{ $bills->where('status', 1)->count() }})</a></li>
    <li role="presentation"><a href="#tab-delivered" aria-controls="tab-delivered" role="tab" data-toggle="tab">Đã Giao ({{ $bills->where('status', 2)->count() }})</a></li>
    <li role="presentation"><a href="#tab-cancelled" aria-controls="tab-cancelled" role="tab" data-toggle="tab">Đã Hủy ({{ $bills->where('status', 3)->count() }})</a></li>
</ul>

<!-- Tab panes -->
<div class="tab-content" style="margin-top: 20px;">
    @foreach([0 => 'tab-new', 1 => 'tab-delivering', 2 => 'tab-delivered', 3 => 'tab-cancelled'] as $status => $tabId)
    <div role="tabpanel" class="tab-pane {{ $status == 0 ? 'active' : '' }}" id="{{ $tabId }}">
        <table class="table table-striped table-bordered table-hover datatable-orders">
            <thead>
                <tr align="center">
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Phí ship</th>
                    <th>Giảm giá</th>
                    <th>Thanh toán</th>
                    <th>Ghi chú</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills->where('status', $status) as $b)
                <tr class="odd gradeX" align="center">
                    <td>{{$b->id}}</td>
                    <td>{{$b->customer->name ?? 'N/A'}}</td>
                    <td>{{$b->date_order}}</td>
                    <td style="font-weight: bold; color: #10b981;">{{number_format($b->total)}} đ</td>
                    <td>{{number_format($b->shipping_fee)}} đ</td>
                    <td style="color: #ef4444;">-{{number_format($b->discount)}} đ @if($b->coupon_code) ({{$b->coupon_code}}) @endif</td>
                    <td>{{$b->payment}}</td>
                    <td>{{$b->note}}</td>
                    <td class="center">
                        @if($status == 0)
                            <a href="{{route('admin_update_bill_status', ['id' => $b->id, 'status' => 1])}}" class="btn btn-primary btn-xs" title="Xác nhận đang giao">Giao hàng</a>
                            <a href="{{route('admin_update_bill_status', ['id' => $b->id, 'status' => 3])}}" class="btn btn-danger btn-xs" onclick="return confirm('Bạn có chắc muốn hủy đơn này?')" title="Hủy đơn">Hủy</a>
                        @elseif($status == 1)
                            <a href="{{route('admin_update_bill_status', ['id' => $b->id, 'status' => 2])}}" class="btn btn-success btn-xs" title="Xác nhận đã giao">Hoàn thành</a>
                            <a href="{{route('admin_update_bill_status', ['id' => $b->id, 'status' => 3])}}" class="btn btn-danger btn-xs" onclick="return confirm('Bạn có chắc muốn hủy đơn này?')" title="Hủy đơn">Hủy</a>
                        @elseif($status == 2)
                            <span class="label label-success">Thành công</span>
                        @elseif($status == 3)
                            <span class="label label-danger">Đã hủy</span>
                        @endif
                        <br><br>
                        <i class="fa fa-trash-o fa-fw"></i>
                        <a href="{{route('admin_delete_bill', $b->id)}}" onclick="return confirm('Bạn có chắc muốn xóa bản ghi này?')">Xóa</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.datatable-orders').DataTable({
            responsive: true,
            "order": [[ 0, "desc" ]],
            "language": {
                "lengthMenu": "Hiển thị _MENU_ bản ghi",
                "zeroRecords": "Không tìm thấy dữ liệu",
                "info": "Trang _PAGE_ / _PAGES_",
                "infoEmpty": "Không có bản ghi",
                "infoFiltered": "(được lọc từ _MAX_ tổng số bản ghi)",
                "search": "Tìm kiếm:",
                "paginate": {
                    "first": "Đầu",
                    "last": "Cuối",
                    "next": "Sau",
                    "previous": "Trước"
                },
            }
        });
    });
</script>
@endsection
