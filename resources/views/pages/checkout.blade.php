@extends('layouts.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Đặt hàng</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb">
					<a href="{{ route('home') }}">Trang chủ</a> / <span>Đặt hàng</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">

			<form action="{{ route('postCheckout') }}" method="post" class="beta-form-checkout">
				@csrf
				<div class="row">
					@if(Session::has('thongbao'))
						<div class="alert alert-success">{{Session::get('thongbao')}}</div>
					@endif
					<div class="col-sm-6">
						<h4>Đặt hàng</h4>
						<div class="space20">&nbsp;</div>

						<div class="form-block">
							<label for="name">Họ tên*</label>
							<input type="text" id="name" name="name" placeholder="Họ tên" required>
						</div>
						<div class="form-block">
							<label>Giới tính </label>
							<input id="gender" type="radio" class="input-radio" name="gender" value="nam" checked="checked"
								style="width: 10%"><span style="margin-right: 10%">Nam</span>
							<input id="gender" type="radio" class="input-radio" name="gender" value="nữ"
								style="width: 10%"><span>Nữ</span>

						</div>

						<div class="form-block">
							<label for="email">Email*</label>
							<input type="email" id="email" name="email" required placeholder="example@gmail.com">
						</div>

						<div class="form-block">
							<label for="address">Địa chỉ*</label>
							<input type="text" id="address" name="address" placeholder="Street Address" required>
						</div>


						<div class="form-block">
							<label for="phone">Điện thoại*</label>
							<input type="text" id="phone" name="phone" required>
						</div>

						<div class="form-block">
							<label for="notes">Ghi chú</label>
							<textarea id="notes" name="notes"></textarea>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="your-order">
							<div class="your-order-head">
								<h5>Đơn hàng của bạn</h5>
							</div>
							<div class="your-order-body" style="padding: 0px 10px">
								<div class="your-order-item">
									<div>
										<!--  one item	 -->
										@if(Session::has('cart'))
											@foreach($product_cart as $cart)
												<div class="media">
													<img width="25%" src="source/image/product/{{ $cart['item']['image'] }}" alt=""
														class="pull-left">
													<div class="media-body">
														<p class="font-large">{{ $cart['item']['name'] }}</p>
														<span class="color-gray your-order-info">Số lượng: {{ $cart['qty'] }}</span>
														<span class="color-gray your-order-info">Đơn giá:
															{{ number_format($cart['item']['unit_price']) }} đ</span>
													</div>
												</div>
											@endforeach
										@endif
										<!-- end one item -->
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="your-order-item">
									<div class="pull-left">
										<p class="your-order-f18">Tạm tính:</p>
									</div>
									<div class="pull-right">
										<h5 class="color-black">@if(Session::has('cart')) {{ number_format($totalPrice) }}
										@else 0 @endif đ</h5>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="your-order-item">
									<div class="pull-left">
										<p class="your-order-f18">Phí vận chuyển:</p>
									</div>
									<div class="pull-right">
										<h5 class="color-black">30,000 đ</h5>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="your-order-item">
									<div class="form-block">
										<label for="coupon">Mã giảm giá</label>
										<div style="display: flex; gap: 10px;">
											<input type="text" id="coupon" name="coupon"
												value="{{ Session::get('applied_coupon') }}"
												placeholder="Nhập mã rồi nhấn Enter..."
												style="flex: 1; padding: 10px; background: #1f2937; border: 1px solid #374151; color: white; border-radius: 4px;">
										</div>
										<p id="coupon-message" style="font-size: 12px; margin-top: 5px;"></p>
									</div>
								</div>
								<div class="your-order-item" id="discount-row" style="display: none;">
									<div class="pull-left">
										<p class="your-order-f18">Giảm giá:</p>
									</div>
									<div class="pull-right">
										<h5 style="color: #ef4444 !important;">- <span id="discount-display">0</span> đ</h5>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="your-order-item" style="border-top: 2px solid #10b981; padding-top: 15px;">
									<div class="pull-left">
										<p class="your-order-f18">Tổng cộng:</p>
									</div>
									<div class="pull-right">
										<h5 class="color-black" id="total-display" style="color: #10b981 !important;">
											@if(Session::has('cart')) {{ number_format($totalPrice + 30000) }} @else 0
											@endif đ</h5>
									</div>
									<div class="clearfix"></div>
								</div>
							</div>
							<div class="your-order-head">
								<h5>Hình thức thanh toán</h5>
							</div>

							<div class="your-order-body">
								<ul class="payment_methods methods">
									<li class="payment_method_bacs">
										<input id="payment_method_bacs" type="radio" class="input-radio"
											name="payment_method" value="COD" checked="checked" data-order_button_text="">
										<label for="payment_method_bacs">Thanh toán khi nhận hàng </label>
										<div class="payment_box payment_method_bacs" style="display: block;">
											Cửa hàng sẽ gửi hàng đến địa chỉ của bạn, bạn xem hàng rồi thanh toán tiền cho
											nhân viên giao hàng
										</div>
									</li>

									<li class="payment_method_cheque">
										<input id="payment_method_cheque" type="radio" class="input-radio"
											name="payment_method" value="ATM" data-order_button_text="">
										<label for="payment_method_cheque">Chuyển khoản </label>
										<div class="payment_box payment_method_cheque" style="display: none;">
											Chuyển tiền đến tài khoản sau:
											<br>- Số tài khoản: 123 456 789
											<br>- Chủ TK: Nguyễn A
											<br>- Ngân hàng ACB, Chi nhánh TPHCM
										</div>
									</li>

								</ul>
							</div>

							<div class="text-center"><button type="submit" class="beta-btn primary">Đặt hàng <i
										class="fa fa-chevron-right"></i></button></div>
						</div> <!-- .your-order -->
					</div>
				</div>
			</form>
		</div> <!-- #content -->
	</div> <!-- .container -->


	@section('scripts')
		<script>
			$(document).ready(function () {
				var typingTimer;
				var doneTypingInterval = 500; // 0.5 giây sau khi dừng gõ

				// Ngăn chặn Enter gửi form
				$('#coupon').on('keydown', function (e) {
					if (e.keyCode == 13) {
						e.preventDefault();
						applyCoupon();
						return false;
					}
				});

				// Tự động kiểm tra khi người dùng gõ
				$('#coupon').on('input', function () {
					clearTimeout(typingTimer);
					typingTimer = setTimeout(applyCoupon, doneTypingInterval);
				});

				function applyCoupon() {
					var coupon = $('#coupon').val();
					var total = @if(Session::has('cart')) {{ $totalPrice }} @else0 @endif;

					if (coupon == '') {
						$('#coupon-message').text('');
						$('#discount-row').hide();
						$('#total-display').text(new Intl.NumberFormat().format(total + 30000) + ' đ');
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
						success: function (response) {
							if (response.success) {
								$('#coupon-message').text(response.message).css('color', '#10b981');
								$('#discount-row').show();
								$('#discount-display').text(new Intl.NumberFormat().format(response.discount));
								$('#total-display').text(new Intl.NumberFormat().format(response.newTotal) + ' đ');
							} else {
								$('#coupon-message').text(response.message).css('color', '#ef4444');
								$('#discount-row').hide();
								$('#total-display').text(new Intl.NumberFormat().format(total + 30000) + ' đ');
							}
						}
					});
				}

				// Tự động áp dụng nếu có mã sẵn từ giỏ hàng
				if ($('#coupon').val() != '') {
					applyCoupon();
				}
			});
		</script>
	@endsection
@endsection