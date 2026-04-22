@extends('layouts.master')
@section('content')
<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Shopping Cart</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{ route('home') }}">Trang chủ</a> / <span>Shopping Cart</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	
	<div class="container">
		<div id="content">
			
			<div class="table-responsive">
				<!-- Shop Sản phẩms Table -->
				<table class="shop_table beta-shopping-cart-table" cellspacing="0">
					<thead>
						<tr>
							<th class="product-name">Sản phẩm</th>
							<th class="product-price">Price</th>
							<th class="product-status">Status</th>
							<th class="product-quantity">Số lượng.</th>
							<th class="product-subtotal">Total</th>
							<th class="product-remove">Remove</th>
						</tr>
					</thead>
					
					<tbody>
                    @if(Session::has('cart'))
                        @foreach($product_cart as $product)
						<tr class="cart_item">
							<td class="product-name">
								<div class="media">
									<img class="pull-left" src="source/image/product/{{ $product['item']['image'] }}" alt="" width="50px">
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
								Có sẵn
							</td>

							<td class="product-quantity">
                                <span class="amount">{{ $product['qty'] }}</span>
							</td>

							<td class="product-subtotal">
								<span class="amount">
                                    @if($product['item']['promotion_price'] == 0)
                                        {{ number_format($product['item']['unit_price'] * $product['qty']) }} đ
                                    @else
                                        {{ number_format($product['item']['promotion_price'] * $product['qty']) }} đ
                                    @endif
                                </span>
							</td>

							<td class="product-remove">
								<a href="{{ route('del_cart', $product['item']['id']) }}" class="remove" title="Xóa sản phẩm"><i class="fa fa-trash-o"></i></a>
							</td>
						</tr>
                        @endforeach
                    @endif
					</tbody>


					<tfoot>
						<tr>
							<td colspan="6" class="actions">
								<button type="submit" class="beta-btn primary" name="update_cart">Update Cart <i class="fa fa-chevron-right"></i></button> 
								<a href="{{ route('home') }}" class="beta-btn primary">Tiếp tục mua hàng <i class="fa fa-chevron-right"></i></a>
								<a href="{{ route('checkout') }}" class="beta-btn primary">Tiến hành thanh toán <i class="fa fa-chevron-right"></i></a>
							</td>
						</tr>
					</tfoot>
				</table>
				<!-- End of Shop Table Sản phẩms -->
			</div>


			<!-- Cart Collaterals -->
			<div class="cart-collaterals">

				

				
				<div class="cart-totals pull-right">
					<div class="cart-totals-row"><h5 class="cart-total-title">Tổng giỏ hàng</h5></div>
					<div class="cart-totals-row"><span>Cần thanh toán:</span> <span>@if(Session::has('cart')) {{ number_format(Session('cart')->totalPrice) }} đ @else 0 đ @endif</span></div>
				</div>

			</div>
			<!-- End of Cart Collaterals -->
			<div class="clearfix"></div>

		</div> <!-- #content -->
	</div> <!-- .container -->

	
@endsection