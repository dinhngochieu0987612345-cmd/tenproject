@extends('layouts.master')
@section('content')
<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="beta-products-list" style="padding: 30px;">
                    <h4 style="margin-bottom: 20px; color: #10b981;">DANH SÁCH LIÊN HỆ TỪ KHÁCH HÀNG</h4>
                    
                    @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                    @endif
                    @if(Session::has('error'))
                        <div class="alert alert-danger">{{ Session::get('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="shop_table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Khách hàng</th>
                                    <th>Chủ đề & Nội dung</th>
                                    <th>Ngày gửi</th>
                                    <th>Trạng thái</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contacts as $c)
                                <tr>
                                    <td>{{ $c->id }}</td>
                                    <td>
                                        <strong>{{ $c->name }}</strong><br>
                                        <small>{{ $c->email }}</small>
                                    </td>
                                    <td>
                                        <p style="font-weight: bold; margin-bottom: 5px;">{{ $c->subject }}</p>
                                        <p style="font-size: 13px; line-height: 1.4;">{{ $c->message }}</p>
                                        @if($c->status == 1)
                                            <div style="margin-top: 10px; padding: 10px; background: #374151; border-radius: 4px; border-left: 3px solid #10b981;">
                                                <small style="color: #10b981; font-weight: bold;">Admin đã phản hồi:</small>
                                                <p style="font-size: 12px; font-style: italic;">{{ $c->reply_content }}</p>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($c->status == 0)
                                            <span class="label label-warning" style="background-color: #f59e0b; padding: 5px 10px; border-radius: 4px;">Chưa liên hệ</span>
                                        @else
                                            <span class="label label-success" style="background-color: #10b981; padding: 5px 10px; border-radius: 4px;">Đã liên hệ</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#replyModal{{ $c->id }}" style="background: #10b981; border: none;">
                                            <i class="fa fa-reply"></i> Phản hồi
                                        </button>

                                        <!-- Modal Phản hồi -->
                                        <div class="modal fade" id="replyModal{{ $c->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content" style="background: #1f2937; color: white; border: 1px solid #374151;">
                                                    <div class="modal-header" style="border-bottom: 1px solid #374151;">
                                                        <h4 class="modal-title">Gửi phản hồi cho {{ $c->email }}</h4>
                                                    </div>
                                                    <form action="{{ route('admin_reply_contact', $c->id) }}" method="post">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Nội dung phản hồi:</label>
                                                                <textarea name="reply_content" class="form-control" rows="5" required style="background: #111827; border: 1px solid #374151; color: white;"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer" style="border-top: 1px solid #374151;">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                                                            <button type="submit" class="btn btn-primary" style="background: #10b981; border: none;">Gửi Email <i class="fa fa-paper-plane"></i></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space20">&nbsp;</div>
                    <a href="{{ route('admin_index') }}" class="beta-btn" style="background: #374151; color: white;"><i class="fa fa-chevron-left"></i> Quay lại Admin</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
