@extends('layouts.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Sản phẩm: {{ $type_name }}</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="{{ route('home') }}">Trang chủ</a> / <span>{{ $type_name }}</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-3">
                    <ul class="aside-menu">
                        @foreach($other_types as $ot)
                        <li><a href="{{ route('product_type', $ot->id) }}">{{ $ot->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-sm-9">
                    <div class="beta-products-list">
                        <h4>Danh sách {{ $type_name }}</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{ $products_by_type->total() }} sản phẩm</p>
                            <div class="clearfix"></div>
                        </div>

                        <div class="row">
                            @foreach($products_by_type as $item)
                            <div class="col-sm-4" style="margin-bottom: 30px;">
                                <div class="single-item">
                                    @if($item->promotion_price != 0)
                                    <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('product', $item->id) }}"><img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('source/image/product/'.$item->image) }}" alt="" height="250px" style="object-fit: contain; width: 100%;"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{ $item->name }}</p>
                                        <p class="single-item-price" style="font-size: 16px">
                                            @if($item->promotion_price == 0)
                                            <span class="flash-sale">{{ number_format($item->unit_price) }} đ</span>
                                            @else
                                            <span class="flash-del">{{ number_format($item->unit_price) }} đ</span>
                                            <span class="flash-sale">{{ number_format($item->promotion_price) }} đ</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('add_to_cart', $item->id) }}" style="margin-right: 5px;"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('product', $item->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="row" style="text-align: center;">
                            {{ $products_by_type->links('pagination::bootstrap-4') }}
                        </div>
                    </div> <!-- .beta-products-list -->

                    <div class="space50">&nbsp;</div>

                    <div class="beta-products-list">
                        <h4>Sản phẩm bán chạy</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Đề xuất cho bạn</p>
                            <div class="clearfix"></div>
                        </div>
                        <div class="row">
                            @foreach($best_sellers as $item)
                            <div class="col-sm-3" style="margin-bottom: 30px;">
                                <div class="single-item">
                                    <div class="single-item-header">
                                        <a href="{{ route('product', $item->id) }}"><img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('source/image/product/'.$item->image) }}" alt="" height="150px" style="object-fit: contain; width: 100%;"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title" style="font-size: 12px">{{ $item->name }}</p>
                                        <p class="single-item-price" style="font-size: 14px">
                                            <span>{{ number_format($item->unit_price) }} đ</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div> <!-- .beta-products-list -->
                </div>
            </div> <!-- end section with sidebar and main content -->
        </div> <!-- .main-content -->
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
