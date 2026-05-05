<div id="header">
		<div class="header-top">
			<div class="container">
				<div class="pull-left auto-width-left">
					<ul class="top-menu menu-beta l-inline">
						<li><a href="#"><i class="fa fa-home"></i> 90-92 Lê Thị Riêng, Bến Thành, Quận 1</a></li>
						<li><a href="#"><i class="fa fa-phone"></i> 0163 296 7751</a></li>
					</ul>
				</div>
				<div class="pull-right auto-width-right">
					<ul class="top-details menu-beta l-inline">
						@if(Auth::check())
							<li><a href="#"><i class="fa fa-user"></i>Chào bạn {{Auth::user()->name}}</a></li>
							<li><a href="{{ route('track_order') }}"><i class="fa fa-truck"></i> Đơn hàng</a></li>
							@if(Auth::user()->level == 1)
								<li><a href="{{route('admin_index')}}">Quản lý</a></li>
							@endif
							<li><a href="{{route('logout')}}">Đăng xuất</a></li>
						@else
							<li><a href="{{route('signin')}}">Đăng kí</a></li>
							<li><a href="{{route('login')}}">Đăng nhập</a></li>
						@endif
					</ul>
				</div>
				<div class="clearfix"></div>
			</div> <!-- .container -->
		</div> <!-- .header-top -->
		<div class="header-body">
			<div class="container beta-relative">
				<div class="pull-left">
					<a href="{{ route('home') }}" id="logo" style="font-size: 30px; font-weight: bold; color: #10b981; text-decoration: none; display: block; margin-top: 10px; text-shadow: 0 0 10px rgba(16, 185, 129, 0.5);">LAPTOP STORE</a>
				</div>
				<div class="pull-right beta-components space-left ov">
					<div class="space10">&nbsp;</div>
					<div class="beta-comp">
						<form role="search" method="get" id="searchform" action="{{ route('search') }}">
					        <input type="text" value="" name="key" id="s" placeholder="Nhập từ khóa..." />
					        <button class="fa fa-search" type="submit" id="searchsubmit"></button>
						</form>
					</div>

					<div class="beta-comp">
						
                        <div class="wishlist" style="display: inline-block; margin-right: 20px;">
                            <div class="beta-select">
                                <a href="{{ route('wishlist') }}" style="text-decoration: none; color: #10b981;">
                                    <i class="fa fa-heart"></i> Yêu thích (@if(Session::has('wishlist')){{Session('wishlist')->totalQty}}@else 0 @endif)
                                </a>
                            </div>
                        </div>

                        <div class="cart" style="display: inline-block;">
							<div class="beta-select">
								<a href="{{ route('shopping_cart') }}" style="text-decoration: none; color: #10b981;">
									<i class="fa fa-shopping-cart"></i> Giỏ hàng (@if(Session::has('cart')){{Session('cart')->totalQty}}@else Trống @endif) <i class="fa fa-chevron-down"></i>
								</a>
							</div>
							<div class="beta-dropdown cart-body">
                            @if(Session::has('cart'))
                            @foreach($product_cart as $product)
								<div class="cart-item">
                                    <a class="cart-item-delete" href="{{ route('del_cart', $product['item']['id']) }}"><i class="fa fa-times"></i></a>
									<div class="media">
										<a class="pull-left" href="#"><img src="source/image/product/{{ $product['item']['image'] }}" alt=""></a>
										<div class="media-body">
											<span class="cart-item-title">{{ $product['item']['name'] }}</span>
											<span class="cart-item-amount">{{ $product['qty'] }}*<span>@if($product['item']['promotion_price']==0){{number_format($product['item']['unit_price'])}} @else {{number_format($product['item']['promotion_price'])}} @endif</span></span>
										</div>
									</div>
								</div>
                            @endforeach
								<div class="cart-caption">
									<div class="cart-total text-right">Tổng cộng: <span class="cart-total-value">{{ number_format(Session('cart')->totalPrice) }} đ</span></div>
									<div class="clearfix"></div>

									<div class="center">
										<div class="space10">&nbsp;</div>
										<a href="{{ route('shopping_cart') }}" class="beta-btn primary text-center" style="margin-right: 5px;">Xem giỏ hàng <i class="fa fa-chevron-right"></i></a>
										<a href="{{ route('checkout') }}" class="beta-btn primary text-center">Thanh toán <i class="fa fa-chevron-right"></i></a>
									</div>
								</div>
                            @endif
							</div>
						</div> <!-- .cart -->

					</div>
				</div>
				<div class="clearfix"></div>
			</div> <!-- .container -->
		</div> <!-- .header-body -->
		<div class="header-bottom" style="background-color: #0277b8;">
			<div class="container">
				<a class="visible-xs beta-menu-toggle pull-right" href="#"><span class='beta-menu-toggle-text'>Menu</span> <i class="fa fa-bars"></i></a>
				<div class="visible-xs clearfix"></div>
				<nav class="main-menu">
					<ul class="l-inline ov">
						<li><a href="{{ route('home') }}">Trang chủ</a></li>
						<li><a href="#">Loại Sản phẩm</a>
							<ul class="sub-menu">
								@foreach($loai_sp as $ls)
								<li><a href="{{ route('product_type', $ls->id) }}">{{ $ls->name }}</a></li>
								@endforeach
							</ul>
						</li>
						<li><a href="about.html">Giới thiệu</a></li>
						<li><a href="contacts.html">Liên hệ</a></li>
					</ul>
					<div class="clearfix"></div>
				</nav>
			</div> <!-- .container -->
		</div> <!-- .header-bottom -->
	</div> <!-- #header -->