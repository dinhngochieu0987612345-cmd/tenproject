@extends('layouts.master')
@section('content')
<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Sản phẩm: {{ $product->name }}</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{ route('home') }}">Trang chủ</a> / <span>Sản phẩm</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">
			<div class="row">
				<div class="col-sm-9">

					<div class="row">
						<div class="col-sm-4">
							<img src="{{ asset('source/image/product/'.$product->image) }}" alt="">
						</div>
						<div class="col-sm-8">
							<div class="single-item-body">
								<p class="single-item-title" style="font-size: 24px; font-weight: bold; margin-bottom: 10px;">{{ $product->name }}</p>
								<p class="single-item-price" style="font-size: 20px;">
									@if($product->promotion_price == 0)
                                    <span class="flash-sale">{{ number_format($product->unit_price) }} đ</span>
                                    @else
                                    <span class="flash-del">{{ number_format($product->unit_price) }} đ</span>
                                    <span class="flash-sale">{{ number_format($product->promotion_price) }} đ</span>
                                    @endif
								</p>
							</div>

							<div class="clearfix"></div>
							<div class="space20">&nbsp;</div>

							<div class="single-item-desc">
								<p>{{ $product->description }}</p>
							</div>
							<div class="space20">&nbsp;</div>

							<p>Số lượng:</p>
							<div class="single-item-options">
                                <form action="{{ route('add_to_cart', $product->id) }}" method="GET">
                                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 80px; display: inline-block; margin-right: 10px;">
                                    <button type="submit" class="add-to-cart" style="border: none; background: none; color: #333; font-size: 20px;"><i class="fa fa-shopping-cart"></i></button>
                                </form>
								<div class="clearfix"></div>
							</div>
						</div>
					</div>

					<div class="space40">&nbsp;</div>
					<div class="woocommerce-tabs">
						<ul class="tabs">
							<li><a href="#tab-description">Mô tả</a></li>
							<li><a href="#tab-reviews">Đánh giá (0)</a></li>
						</ul>

						<div class="panel" id="tab-description">
							<p>{{ $product->description }}</p>
						</div>
						<div class="panel" id="tab-reviews">
							<p>Chưa có đánh giá nào</p>
						</div>
					</div>
					<div class="space50">&nbsp;</div>
					<div class="beta-products-list">
						<h4>Sản phẩm tương tự</h4>

						<div class="row">
							@foreach($related_products as $rp)
                            <div class="col-sm-4" style="margin-bottom: 20px;">
								<div class="single-item">
                                    @if($rp->promotion_price != 0)
                                    <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    @endif
									<div class="single-item-header">
										<a href="{{ route('product', $rp->id) }}"><img src="{{ asset('source/image/product/'.$rp->image) }}" alt="" height="250px"></a>
									</div>
									<div class="single-item-body">
										<p class="single-item-title">{{ $rp->name }}</p>
										<p class="single-item-price">
											@if($rp->promotion_price == 0)
                                            <span class="flash-sale">{{ number_format($rp->unit_price) }} đ</span>
                                            @else
                                            <span class="flash-del">{{ number_format($rp->unit_price) }} đ</span>
                                            <span class="flash-sale">{{ number_format($rp->promotion_price) }} đ</span>
                                            @endif
										</p>
									</div>
									<div class="single-item-caption">
										<a class="add-to-cart pull-left" href="{{ route('add_to_cart', $rp->id) }}"><i class="fa fa-shopping-cart"></i></a>
										<a class="beta-btn primary" href="{{ route('product', $rp->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
										<div class="clearfix"></div>
									</div>
								</div>
							</div>
                            @endforeach
						</div>
					</div> <!-- .beta-products-list -->
				</div>
				<div class="col-sm-3 aside">
					<div class="widget">
						<h3 class="widget-title">Bán chạy nhất</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
								@foreach($best_sellers as $bs)
                                <div class="media beta-sales-item">
									<a class="pull-left" href="{{ route('product', $bs->id) }}"><img src="{{ asset('source/image/product/'.$bs->image) }}" alt=""></a>
									<div class="media-body">
										{{ $bs->name }}
										<span class="beta-sales-price">{{ number_format($bs->unit_price) }} đ</span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
					<div class="widget">
						<h3 class="widget-title">Sản phẩm mới</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
								@foreach($new_products as $np)
                                <div class="media beta-sales-item">
									<a class="pull-left" href="{{ route('product', $np->id) }}"><img src="{{ asset('source/image/product/'.$np->image) }}" alt=""></a>
									<div class="media-body">
										{{ $np->name }}
										<span class="beta-sales-price">{{ number_format($np->unit_price) }} đ</span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
				</div>
			</div>
		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection