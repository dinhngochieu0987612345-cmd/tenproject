<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laravel </title>
	<link href='http://fonts.googleapis.com/css?family=Dosis:300,400' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/vendors/colorbox/example3/colorbox.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/rs-plugin/css/settings.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/rs-plugin/css/responsive.css') }}">
	<link rel="stylesheet" title="style" href="{{ asset('source/assets/dest/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/css/animate.css') }}">
	<link rel="stylesheet" title="style" href="{{ asset('source/assets/dest/css/huong-style.css') }}">
	<!-- Custom Gaming Theme (Refined Dark Theme) -->
	<style>
		body {
			background-color: #1a1a1d;
			color: #d1d5db;
			font-family: 'Open Sans', sans-serif;
		}

		h1,
		h2,
		h3,
		h4,
		h5,
		h6,
		.inner-title,
		.widget-title {
			color: #10b981 !important;
			text-transform: uppercase;
			letter-spacing: 1px;
		}

		a {
			color: #10b981;
			transition: color 0.3s ease;
		}

		a:hover {
			color: #34d399;
			text-decoration: none;
		}

		.header-bottom {
			background-color: #111827 !important;
			border-bottom: 2px solid #10b981;
		}

		.main-menu ul li a {
			color: #f3f4f6;
			font-weight: bold;
			text-transform: uppercase;
			padding: 10px 15px;
		}

		.main-menu ul li a:hover {
			color: #10b981;
			background-color: #1f2937;
			border-radius: 4px;
		}

		.single-item {
			background: #1f2937;
			border: 1px solid #374151;
			border-radius: 8px;
			overflow: hidden;
			transition: transform 0.3s, box-shadow 0.3s;
			padding-bottom: 15px;
			margin-bottom: 20px;
		}

		.single-item:hover {
			transform: translateY(-3px);
			box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
			border-color: #10b981;
		}

		.single-item-title {
			color: #f9fafb;
			font-weight: bold;
			margin-top: 10px;
			padding: 0 10px;
		}

		.single-item-price {
			color: #10b981 !important;
			font-weight: bold;
			padding: 0 10px;
		}

		.flash-del {
			color: #6b7280 !important;
		}

		.flash-sale {
			color: #10b981 !important;
		}

		.beta-btn.primary {
			background: #10b981 !important;
			color: #111827 !important;
			font-weight: bold;
			border: none;
			border-radius: 4px;
			padding: 8px 16px;
			margin: 5px;
		}

		.beta-btn.primary:hover {
			background: #34d399 !important;
			color: #111827 !important;
		}

		.ribbon-new {
			background: #ef4444 !important;
			color: #fff !important;
			box-shadow: 0 0 5px rgba(239, 68, 68, 0.5);
			border-radius: 0 8px 0 8px;
		}

		.ribbon.sale {
			background: #10b981 !important;
			color: #111827 !important;
		}

		#footer {
			background-color: #111827 !important;
			border-top: 2px solid #374151;
			color: #9ca3af;
			padding-top: 40px;
		}

		.copyright {
			background-color: #030712 !important;
			color: #6b7280;
			padding: 15px 0;
		}

		.inner-header {
			background-color: #111827 !important;
			border-bottom: 1px solid #374151;
			padding: 15px 0;
		}

		.beta-breadcrumb a {
			color: #9ca3af;
		}

		.beta-breadcrumb a:hover {
			color: #10b981;
		}

		.panel {
			background-color: #1f2937;
			color: #d1d5db;
			border: 1px solid #374151;
			border-top: none;
			padding: 20px;
			border-radius: 0 0 8px 8px;
		}

		.woocommerce-tabs ul.tabs li.active a {
			background-color: #1f2937;
			color: #10b981;
			border-color: #374151;
			border-bottom-color: #1f2937;
		}

		.woocommerce-tabs ul.tabs li a {
			background-color: #111827;
			color: #9ca3af;
			border-color: #374151;
		}

		/* Table and Cart Styles */
		table.shop_table {
			background-color: #1f2937 !important;
			border: 1px solid #374151 !important;
			border-radius: 8px;
			overflow: hidden;
			width: 100%;
			margin-bottom: 30px;
		}

		table.shop_table th {
			background-color: #111827 !important;
			color: #10b981 !important;
			border-bottom: 2px solid #374151 !important;
			text-transform: uppercase;
			padding: 15px;
		}

		table.shop_table td {
			border-color: #374151 !important;
			color: #d1d5db !important;
			background-color: #1f2937 !important;
			padding: 15px;
			vertical-align: middle;
		}

		.table-title {
			color: #f9fafb !important;
			font-weight: bold;
			margin: 0;
		}

		.cart-totals {
			background-color: #1f2937 !important;
			color: #d1d5db !important;
			border: 1px solid #374151 !important;
			border-radius: 8px;
			padding: 25px;
			margin-top: 30px;
		}

		.cart-totals-row {
			border-bottom: 1px solid #374151 !important;
			padding: 15px 0;
			display: flex;
			justify-content: space-between;
		}

		.cart-totals-row:last-child {
			border-bottom: none !important;
		}

		.cart-total-title {
			color: #10b981 !important;
			margin: 0;
		}

		/* Layout fixes */
		.beta-products-list {
			padding: 25px;
			background: #111827;
			border-radius: 8px;
			border: 1px solid #374151;
			margin-bottom: 40px;
		}

		.single-item-header img {
			border-radius: 8px 8px 0 0;
		}

		.cart-collaterals {
			margin-top: 20px;
		}

		/* Dropdown Menu Fix */
		.main-menu ul li .sub-menu {
			background-color: #1f2937 !important;
			border: 1px solid #374151 !important;
			box-shadow: 0 10px 15px rgba(0, 0, 0, 0.5);
			border-radius: 4px;
			padding: 0 !important;
		}

		.main-menu ul li .sub-menu li a {
			color: #d1d5db !important;
			padding: 12px 20px !important;
			border-bottom: 1px solid #374151 !important;
			width: 200px;
			display: block;
			text-transform: none !important;
		}

		.main-menu ul li .sub-menu li a:hover {
			color: #10b981 !important;
			background-color: #374151 !important;
		}

		.main-menu ul li .sub-menu li:last-child a {
			border-bottom: none !important;
		}

		/* Cart Dropdown Fix */
		.beta-dropdown.cart-body {
			background-color: #1f2937 !important;
			border: 1px solid #374151 !important;
			color: #d1d5db !important;
			box-shadow: 0 10px 15px rgba(0, 0, 0, 0.5);
		}

		.cart-item-title {
			color: #f9fafb !important;
			font-weight: bold;
		}

		.cart-item-amount {
			color: #9ca3af !important;
		}

		.cart-item-amount span {
			color: #10b981 !important;
		}

		.cart-total {
			color: #d1d5db !important;
			border-top: 1px solid #374151 !important;
			padding-top: 15px !important;
		}

		.cart-total-value {
			color: #10b981 !important;
			font-weight: bold;
			font-size: 18px;
		}

		.cart-item {
			border-bottom: 1px solid #374151 !important;
			padding-bottom: 15px !important;
			margin-bottom: 15px !important;
		}

        /* Messenger Float Button */
        .messenger-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #0695FF 0%, #A334FA 50%, #FF6968 100%);
            color: white !important;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 9999;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none !important;
        }
        .messenger-float:hover {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            color: white !important;
        }
	</style>
</head>

<body>

	@include('layouts.header')

	@if(Session::has('thongbao'))
		<div class="container mt-4">
			<div class="alert alert-success" style="margin-top: 20px;">
				<i class="fa fa-check-circle"></i> {{ Session::get('thongbao') }}
			</div>
		</div>
	@endif

	@yield('content')

	@include('layouts.footer')

	<!-- include js files -->
	<script src="{{ asset('source/assets/dest/js/jquery.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/jqueryui/jquery-ui-1.10.4.custom.min.js') }}"></script>
	<script src="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
	<script src="{{ asset('source/assets/dest/vendors/bxslider/jquery.bxslider.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/colorbox/jquery.colorbox-min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/animo/Animo.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/dug/dug.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/scripts.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/rs-plugin/js/jquery.themepunch.tools.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/rs-plugin/js/jquery.themepunch.revolution.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/waypoints.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/wow.min.js') }}"></script>
	<!--customjs-->
	<script src="{{ asset('source/assets/dest/js/custom2.js') }}"></script>
	<script>
		$(document).ready(function ($) {
			$(window).scroll(function () {
				if ($(this).scrollTop() > 150) {
					$(".header-bottom").addClass('fixNav')
				} else {
					$(".header-bottom").removeClass('fixNav')
				}
			}
			)
		})
	</script>
	@yield('scripts')

    <!-- Messenger Button -->
    <a href="https://www.facebook.com/messages/e2ee/t" target="_blank" class="messenger-float" title="Chat với chúng tôi">
        <svg viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white">
            <path d="M14 2.1c-6.6 0-11.9 4.9-11.9 11 0 3.5 1.7 6.6 4.3 8.6.2.2.4.5.3.8l-.8 2.8c-.1.5.4.9.9.7l3.1-1.4c.2-.1.5-.1.8 0 1.1.4 2.3.6 3.5.6 6.6 0 11.9-4.9 11.9-11 0-6.1-5.3-11-11.9-11zm3.1 14.8l-2.9-3.1c-.4-.4-1-.4-1.4 0l-3.3 3.1c-.6.6-1.5-.1-1.2-.8l3.3-7c.2-.5.8-.7 1.3-.7l2.9 3.1c.4.4 1 .4 1.4 0l3.3-3.1c.6-.6 1.5.1 1.2.8l-3.3 7c-.2.5-.8.7-1.3.7z" />
        </svg>
    </a>
</body>

</html>