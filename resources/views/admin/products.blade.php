@extends('layouts.admin')
@section('content')
<h1 class="page-header">Quản lý sản phẩm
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
            <th>Tên sản phẩm</th>
            <th>Loại</th>
            <th>Giá</th>
            <th>Giá KM</th>
            <th>Xóa</th>
            <th>Sửa</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $p)
        <tr class="odd gradeX" align="center">
            <td>{{$p->id}}</td>
            <td>{{$p->name}}</td>
            <td>{{$p->product_type->name}}</td>
            <td>{{number_format($p->unit_price)}} đ</td>
            <td>{{number_format($p->promotion_price)}} đ</td>
            <td class="center">
                <i class="fa fa-trash-o fa-fw"></i>
                <a href="{{route('admin_delete_product', $p->id)}}" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
            </td>
            <td class="center">
                <i class="fa fa-pencil fa-fw"></i>
                <a href="#">Sửa</a>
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
