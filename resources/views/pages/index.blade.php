@extends('layouts.master')
@section('content')
<div class="rev-slider">
	<div class="fullwidthbanner-container">
					<div class="fullwidthbanner">
						<div class="bannercontainer" >
					    <div class="banner" >
								<ul>
									<!-- THE FIRST SLIDE -->
									<li data-transition="boxfade" data-slotamount="20" class="active-revslide" style="width: 100%; height: 100%; overflow: hidden; z-index: 18; visibility: hidden; opacity: 0;">
						            <div class="slotholder" style="width:100%;height:100%;" data-duration="undefined" data-zoomstart="undefined" data-zoomend="undefined" data-rotationstart="undefined" data-rotationend="undefined" data-ease="undefined" data-bgpositionend="undefined" data-bgposition="undefined" data-kenburns="undefined" data-easeme="undefined" data-bgfit="undefined" data-bgfitend="undefined" data-owidth="undefined" data-oheight="undefined">
													<div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover" data-bgposition="center center" data-bgrepeat="no-repeat" data-lazydone="undefined" src="https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1920&q=80" data-src="https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1920&q=80" style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1920&q=80'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
													</div>
												</div>

						        </li>
								<li data-transition="boxfade" data-slotamount="20" class="active-revslide" style="width: 100%; height: 100%; overflow: hidden; z-index: 18; visibility: hidden; opacity: 0;">
						          <div class="slotholder" style="width:100%;height:100%;" data-duration="undefined" data-zoomstart="undefined" data-zoomend="undefined" data-rotationstart="undefined" data-rotationend="undefined" data-ease="undefined" data-bgpositionend="undefined" data-bgposition="undefined" data-kenburns="undefined" data-easeme="undefined" data-bgfit="undefined" data-bgfitend="undefined" data-owidth="undefined" data-oheight="undefined">
												<div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover" data-bgposition="center center" data-bgrepeat="no-repeat" data-lazydone="undefined" src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1920&q=80" data-src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1920&q=80" style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1920&q=80'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
											</div>
											</div>

								<li data-transition="boxfade" data-slotamount="20" class="active-revslide" style="width: 100%; height: 100%; overflow: hidden; z-index: 18; visibility: hidden; opacity: 0;">
						            <div class="slotholder" style="width:100%;height:100%;" data-duration="undefined" data-zoomstart="undefined" data-zoomend="undefined" data-rotationstart="undefined" data-rotationend="undefined" data-ease="undefined" data-bgpositionend="undefined" data-bgposition="undefined" data-kenburns="undefined" data-easeme="undefined" data-bgfit="undefined" data-bgfitend="undefined" data-owidth="undefined" data-oheight="undefined">
													<div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover" data-bgposition="center center" data-bgrepeat="no-repeat" data-lazydone="undefined" src="https://images.unsplash.com/photo-1616588589676-62b3bd4ff6d2?w=1920&q=80" data-src="https://images.unsplash.com/photo-1616588589676-62b3bd4ff6d2?w=1920&q=80" style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('https://images.unsplash.com/photo-1616588589676-62b3bd4ff6d2?w=1920&q=80'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
												</div>
											</div>

						        </li>

								<li data-transition="boxfade" data-slotamount="20" class="active-revslide current-sr-slide-visible" style="width: 100%; height: 100%; overflow: hidden; visibility: inherit; opacity: 1; z-index: 20;">
						            <div class="slotholder" style="width:100%;height:100%;" data-duration="undefined" data-zoomstart="undefined" data-zoomend="undefined" data-rotationstart="undefined" data-rotationend="undefined" data-ease="undefined" data-bgpositionend="undefined" data-bgposition="undefined" data-kenburns="undefined" data-easeme="undefined" data-bgfit="undefined" data-bgfitend="undefined" data-owidth="undefined" data-oheight="undefined">
													<div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover" data-bgposition="center center" data-bgrepeat="no-repeat" data-lazydone="undefined" src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1920&q=80" data-src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1920&q=80" style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1920&q=80'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
												</div>
											</div>

						        </li>
								</ul>
							</div>
						</div>

						<div class="tp-bannertimer"></div>
					</div>
				</div>
				<!--slider-->
	</div>
	<div class="container">
		<div id="content" class="space-top-none">
			<div class="main-content">
				<div class="space60">&nbsp;</div>
				
				<div class="row">
					<div class="col-sm-12">
						<!-- New Products -->
						<div class="beta-products-list">
							<h4>Laptop mới nhất</h4>
							<div class="beta-products-details">
								<p class="pull-left">Tìm thấy {{ $new_products->total() }} sản phẩm</p>
								<div class="clearfix"></div>
							</div>

							<div class="row">
								@foreach($new_products as $item)
								<div class="col-sm-3" style="margin-bottom: 30px;">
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
											<a class="add-to-cart pull-left" href="{{ route('add_wishlist', $item->id) }}" title="Thêm vào yêu thích" style="margin-right: 5px; background: #111827; border: 1px solid #10b981; color: #10b981;"><i class="fa fa-heart"></i></a>
											<a class="beta-btn primary" href="{{ route('product', $item->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								@endforeach
							</div>
							<div class="row" style="text-align: center;">
                                {{ $new_products->appends(['promo_page' => $promotion_products->currentPage(), 'all_page' => $all_products->currentPage()])->links('pagination::bootstrap-4') }}
                            </div>
						</div> <!-- .beta-products-list -->

						<div class="space50">&nbsp;</div>

						<!-- Promotion Products -->
						<div class="beta-products-list">
							<h4>Laptop khuyến mãi</h4>
							<div class="beta-products-details">
								<p class="pull-left">Tìm thấy {{ $promotion_products->total() }} sản phẩm</p>
								<div class="clearfix"></div>
							</div>
							<div class="row">
								@foreach($promotion_products as $item)
								<div class="col-sm-3" style="margin-bottom: 30px;">
									<div class="single-item">
										<div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
										<div class="single-item-header">
											<a href="{{ route('product', $item->id) }}"><img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('source/image/product/'.$item->image) }}" alt="" height="250px" style="object-fit: contain; width: 100%;"></a>
										</div>
										<div class="single-item-body">
											<p class="single-item-title">{{ $item->name }}</p>
											<p class="single-item-price" style="font-size: 16px">
												<span class="flash-del">{{ number_format($item->unit_price) }} đ</span>
												<span class="flash-sale">{{ number_format($item->promotion_price) }} đ</span>
											</p>
										</div>
										<div class="single-item-caption">
											<a class="add-to-cart pull-left" href="{{ route('add_to_cart', $item->id) }}" style="margin-right: 5px;"><i class="fa fa-shopping-cart"></i></a>
											<a class="add-to-cart pull-left" href="{{ route('add_wishlist', $item->id) }}" title="Thêm vào yêu thích" style="margin-right: 5px; background: #111827; border: 1px solid #10b981; color: #10b981;"><i class="fa fa-heart"></i></a>
											<a class="beta-btn primary" href="{{ route('product', $item->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								@endforeach
							</div>
							<div class="row" style="text-align: center;">
                                {{ $promotion_products->appends(['new_page' => $new_products->currentPage(), 'all_page' => $all_products->currentPage()])->links('pagination::bootstrap-4') }}
                            </div>
						</div> <!-- .beta-products-list -->

						<div class="space50">&nbsp;</div>

						<!-- All Products -->
						<div class="beta-products-list">
							<h4>Tất cả Laptop</h4>
							<div class="beta-products-details">
								<p class="pull-left">Tổng số {{ $all_products->total() }} sản phẩm</p>
								<div class="clearfix"></div>
							</div>
							<div class="row">
								@foreach($all_products as $item)
								<div class="col-sm-3" style="margin-bottom: 30px;">
									<div class="single-item">
										@if($item->new == 1)
										<div class="ribbon-wrapper"><div class="ribbon-new" style="position: absolute; top: 0; right: 0; background: #e31837; color: white; padding: 2px 10px; font-weight: bold; z-index: 1;">New</div></div>
										@endif
										<div class="single-item-header" style="position: relative;">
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
											<a class="add-to-cart pull-left" href="{{ route('add_wishlist', $item->id) }}" title="Thêm vào yêu thích" style="margin-right: 5px; background: #111827; border: 1px solid #10b981; color: #10b981;"><i class="fa fa-heart"></i></a>
											<a class="beta-btn primary" href="{{ route('product', $item->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								@endforeach
							</div>
							<div class="row" style="text-align: center;">
                                {{ $all_products->appends(['new_page' => $new_products->currentPage(), 'promo_page' => $promotion_products->currentPage()])->links('pagination::bootstrap-4') }}
                            </div>
						</div> <!-- .beta-products-list -->
					</div>
				</div> <!-- end section with sidebar and main content -->
			</div> <!-- .main-content -->
		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection