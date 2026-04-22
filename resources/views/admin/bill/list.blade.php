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

<table class="table table-striped table-bordered table-hover" id="dataTables-example">
    <thead>
        <tr align="center">
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Thanh toán</th>
            <th>Ghi chú</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bills as $b)
        <tr class="odd gradeX" align="center">
            <td>{{$b->id}}</td>
            <td>{{$b->customer->name ?? 'N/A'}}</td>
            <td>{{$b->date_order}}</td>
            <td>{{number_format($b->total)}} đ</td>
            <td>{{$b->payment}}</td>
            <td>{{$b->note}}</td>
            <td class="center">
                <i class="fa fa-trash-o fa-fw"></i>
                <a href="{{route('admin_delete_bill', $b->id)}}" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTables-example').DataTable({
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
