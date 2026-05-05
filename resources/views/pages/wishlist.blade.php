@extends('layouts.master')
@section('content')
<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Sản phẩm yêu thích</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{ route('home') }}">Trang chủ</a> / <span>Wishlist</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	
	<div class="container">
		<div id="content">
			
			<div class="table-responsive">
				<!-- Wishlist Table -->
				<table class="shop_table beta-shopping-cart-table" cellspacing="0">
					<thead>
						<tr>
							<th class="product-name">Sản phẩm</th>
							<th class="product-price">Giá</th>
							<th class="product-status">Hành động</th>
							<th class="product-remove">Xóa</th>
						</tr>
					</thead>
					
					<tbody>
                    @if(Session::has('wishlist') && count($product_wishlist) > 0)
                        @foreach($product_wishlist as $product)
						<tr class="cart_item">
							<td class="product-name">
								<div class="media">
									<img class="pull-left" src="{{ str_starts_with($product['item']['image'], 'http') ? $product['item']['image'] : asset('source/image/product/'.$product['item']['image']) }}" alt="" width="50px">
									<div class="media-body">
										<p class="font-large table-title">{{ $product['item']['name'] }}</p>
									</div>
								</div>
							</td>

							<td class="product-price">
								<span class="amount">
                                    @if($product['item']['promotion_price'] == 0)
                                        {{ number_format($product['item']['unit_price']) }} đ
                                    @else
                                        {{ number_format($product['item']['promotion_price']) }} đ
                                    @endif
                                </span>
							</td>

							<td class="product-status">
								<a class="beta-btn primary" href="{{ route('add_to_cart', $product['item']['id']) }}">Thêm vào giỏ <i class="fa fa-chevron-right"></i></a>
							</td>

							<td class="product-remove">
								<a href="{{ route('del_wishlist', $product['item']['id']) }}" class="remove" title="Xóa sản phẩm"><i class="fa fa-trash-o"></i></a>
							</td>
						</tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center" style="padding: 20px;">
                                Chưa có sản phẩm nào trong danh sách yêu thích.
                            </td>
                        </tr>
                    @endif
					</tbody>
				</table>
				<!-- End of Wishlist Table -->
			</div>
			<div class="clearfix"></div>

		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection
