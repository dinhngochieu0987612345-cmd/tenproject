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
								Có sẵn
							</td>

							<td class="product-quantity">
                                <div style="display: flex; align-items: center; justify-content: center;">
                                    <a href="{{ route('reduce_cart', $product['item']['id']) }}" class="beta-btn primary" style="padding: 2px 8px; margin-right: 10px; font-size: 14px; min-width: 30px; text-align: center;">-</a>
                                    <span class="amount" style="font-weight: bold; font-size: 16px; min-width: 20px; text-align: center;">{{ $product['qty'] }}</span>
                                    <a href="{{ route('increase_cart', $product['item']['id']) }}" class="beta-btn primary" style="padding: 2px 8px; margin-left: 10px; font-size: 14px; min-width: 30px; text-align: center;">+</a>
                                </div>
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
                <div class="col-sm-6" style="padding-left: 0;">
                    <div class="beta-products-list" style="padding: 20px;">
                        <h4>Mã giảm giá</h4>
                        <div class="space20">&nbsp;</div>
                        <div class="form-block">
                            <input type="text" id="coupon" name="coupon" placeholder="Nhập mã rồi nhấn Enter..." style="width: 100%; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px;">
                            <p id="coupon-message" style="font-size: 12px; margin-top: 5px;"></p>
                        </div>
                    </div>
                </div>
				<div class="cart-totals col-sm-6 pull-right">
					<div class="cart-totals-row"><h5 class="cart-total-title">Tổng giỏ hàng</h5></div>
					<div class="cart-totals-row"><span>Tạm tính:</span> <span id="subtotal">@if(Session::has('cart')) {{ number_format(Session('cart')->totalPrice) }} đ @else 0 đ @endif</span></div>
                    <div class="cart-totals-row" id="discount-row" style="display: none;"><span>Giảm giá:</span> <span style="color: #ef4444;">- <span id="discount-display">0</span> đ</span></div>
                    <div class="cart-totals-row" style="border-top: 2px solid #10b981; padding-top: 15px;"><h5 class="cart-total-title">Cần thanh toán:</h5> <h5 style="color: #10b981 !important;"><span id="total-display">@if(Session::has('cart')) {{ number_format(Session('cart')->totalPrice) }} đ @else 0 đ @endif</span></h5></div>
				</div>

			</div>
			<!-- End of Cart Collaterals -->
			<div class="clearfix"></div>

		</div> <!-- #content -->
	</div> <!-- .container -->

@section('scripts')
<script>
    $(document).ready(function() {
        var typingTimer;
        var doneTypingInterval = 500;

        $('#coupon').on('keydown', function(e) {
            if (e.keyCode == 13) { 
                e.preventDefault();
                applyCoupon();
                return false;
            }
        });

        $('#coupon').on('input', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(applyCoupon, doneTypingInterval);
        });

        function applyCoupon() {
            var coupon = $('#coupon').val();
            var total = @if(Session::has('cart')) {{ Session('cart')->totalPrice }} @else 0 @endif;

            if (coupon == '') {
                $('#coupon-message').text('');
                $('#discount-row').hide();
                $('#total-display').text(new Intl.NumberFormat().format(total) + ' đ');
                return;
            }

            $.ajax({
                url: "{{ route('apply_coupon') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    coupon: coupon,
                    total: total
                },
                success: function(response) {
                    if (response.success) {
                        $('#coupon-message').text(response.message).css('color', '#10b981');
                        $('#discount-row').show();
                        $('#discount-display').text(new Intl.NumberFormat().format(response.discount));
                        $('#total-display').text(new Intl.NumberFormat().format(total - response.discount) + ' đ');
                    } else {
                        $('#coupon-message').text(response.message).css('color', '#ef4444');
                        $('#discount-row').hide();
                        $('#total-display').text(new Intl.NumberFormat().format(total) + ' đ');
                    }
                }
            });
        }
    });
</script>
@endsection


	
@endsection