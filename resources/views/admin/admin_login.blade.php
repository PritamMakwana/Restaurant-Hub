<!DOCTYPE html>
<html lang="en">
@php
$footerdetail1 = App\Models\FooterDetails::find(1);
@endphp

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Restaurant Hub : Online Platform for Food Ordering System">
	<meta name="author" content="Tej Nepali">
	<title>Restaurant Hub : Online Food Take Away and Delivery </title>

	<!-- Favicons-->
	<link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
	<link rel="apple-touch-icon" type="image/x-icon" href="{{ asset('img/apple-touch-icon-57x57-precomposed.png') }}">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"
		href="{{ asset('img/apple-touch-icon-72x72-precomposed.png') }}">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="114x114"
		href="{{ asset('img/apple-touch-icon-114x114-precomposed.png') }}">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="144x144"
		href="{{ asset('img/apple-touch-icon-144x144-precomposed.png') }}">

	<!-- GOOGLE WEB FONT -->
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
		rel="stylesheet">

	<!-- BASE CSS -->
	<link href="{{ asset('css/bootstrap_customized.min.css') }}" rel="stylesheet">
	<link href="{{ asset('css/style.css') }}" rel="stylesheet">

	<!-- SPECIFIC CSS -->
	<link href="{{ asset('css/booking-sign_up.css') }}" rel="stylesheet">

	<!-- YOUR CUSTOM CSS -->
	<link href="{{ asset('css/custom.css') }}" rel="stylesheet">
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->

</head>

<body>

	<header class="header_in clearfix">
		<div class="container">
			<div id="logo">
				<a href="{{ url('/') }}">
					<img src="{{ asset($footerdetail1->platform_logo) }}" width="320" height="80" alt=""
						class="logo_normal">

				</a>
			</div>
			<ul id="top_menu">
				<li><a href="#sign-in-dialog" id="sign-in" class="login">Sign In</a></li>
				<li><a href="wishlist.html" class="wishlist_bt_top" title="Your wishlist">Your wishlist</a></li>
			</ul>
			<!-- /top_menu -->
			<a href="#0" class="open_close">
				<i class="icon_menu"></i><span>Menu</span>
			</a>
			<nav class="main-menu">
				<div id="header_menu">
					<a href="#0" class="open_close">
						<i class="icon_close"></i><span>Menu</span>
					</a>
					<a href="index.html"><img src="img/logo_web.png" width="100%" height="60px" alt=""></a>
				</div>
				<ul>
					<li class="submenu">
						<a href="{{ url('/') }}" class="show-submenu">
							<h6>Home</h6>
						</a>
					</li>
					<li class="submenu">
						<a href="#0" class="show-submenu">
							@if (session()->get('language') == 'dutch')
							Taal
							@else
							Language
							@endif
						</a>
						<ul>
							<li><a href="{{ route('english.language') }}">English</a></li>
							<li><a href="{{ route('dutch.language') }}">Dutch</a></li>
						</ul>
					</li>

					@php
					$food_categories = App\Models\FoodCategory::orderBy('foodcategory', 'asc')
					->withCount('restaurant')
					->get();
					@endphp
					<li class="submenu">
						<a href="#0" class="show-submenu">
							@if (session()->get('language') == 'dutch')
							Gerecht Categorie
							@else
							Food Category
							@endif
						</a>
						<ul>
							@foreach ($food_categories as $item)
							<li class="d-flex justify-content-between align-items-center pe-2">
								<a href="{{ url('all-restaurants') }}?categories[]={{ $item->id }}">
									{{ $item->foodcategory }}
								</a>


								<span> {{ $item->restaurant_count }}</span>
							</li>
							@endforeach
							{{-- <li class="third-level"><a href="#0">Sliders - Parallax <strong>New</strong></a> --}}
								<ul>
									@foreach ($food_categories as $item)
									<li><a href="index.html">
											<h6>{{ $item->foodcategory }}</h6>
										</a></li>
									@endforeach
								</ul>
							</li>
						</ul>
					</li>
					<!-- <li class="submenu">
    <a href="{{ url('product/restaurantpage/1') }}" class="show-submenu"><h6>BESTEL ONLINE</h6></a>
    </li> -->
					<li class="submenu">
						<a href="{{ route('view.giftcard') }}" class="show-submenu">
							Purchase Gift Card
						</a>
					</li>

					<li class="submenu">
						<a href="" class="show-submenu">Submit a Restaurant</a>
					</li>

					<li class="submenu">
						<a href="{{ route('become.rider') }}" class="show-submenu">Become a Rider</a>
					</li>


			</nav>
		</div>
	</header>
	<!-- /header -->



	<main class="bg_gray pattern">
		<div class="container margin_60_40">
			<div class="row justify-content-center">
				<div class="col-lg-4">
					<div class="sign_up">
						<div class="head">
							<div class="title">
								<h3>Sign In</h3>
							</div>
						</div>
						<!-- /head -->
						<form action="{{ route('admin.login') }}" method="post">
							@csrf
							<div class="main">
								<a href="#0" class="social_bt facebook">Sign up with Facebook</a>
								<a href="#0" class="social_bt google">Sign up with Google</a>
								<div class="divider"><span>Or</span></div>
								<h6>Personal details</h6>

								<div class="form-group">
									<input class="form-control" placeholder="Email Address" name="email"
										>
									<i class="icon_mail"></i>
								</div>

								<div class="form-group add_bottom_15">
									<input class="form-control" placeholder="Password" id="password_sign"
										name="password" >
									<i class="icon_lock"></i>
								</div>

								<button type="submit" class="btn_1 full-width mb_5">Sign In Now</button>
							</div>

							@if(Session::has('error'))
							<div style="color: red;display: flex;justify-content: center;" class="alert alert-danger" role="alert">
								{{ session::get('error') }}
							</div>
							@endif
						</form>
					</div>
					<!-- /box_booking -->
				</div>
				<!-- /col -->

			</div>
			<!-- /row -->
		</div>
		<!-- /container -->

	</main>
	<!-- /main -->


	@include('frontend.body.footer')


	<div id="toTop"></div><!-- Back to top button -->

	<div class="layer"></div><!-- Opacity Mask Menu Mobile -->

	<!-- Sign In Modal -->
	<div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">
		<div class="modal_header">
			<h3>Sign In</h3>
		</div>
		<form>
			<div class="sign-in-wrapper">
				<a href="#0" class="social_bt facebook">Login with Facebook</a>
				<a href="#0" class="social_bt google">Login with Google</a>
				<div class="divider"><span>Or</span></div>
				<div class="form-group">
					<label>Email</label>
					<input type="email" class="form-control" name="email" id="email">
					<i class="icon_mail_alt"></i>
				</div>
				<div class="form-group">
					<label>Password</label>
					<input type="password" class="form-control" name="password" id="password" value="">
					<i class="icon_lock_alt"></i>
				</div>
				<div class="clearfix add_bottom_15">
					<div class="checkboxes float-left">
						<label class="container_check">Remember me
							<input type="checkbox">
							<span class="checkmark"></span>
						</label>
					</div>
					<div class="float-right"><a id="forgot" href="javascript:void(0);">Forgot Password?</a></div>
				</div>
				<div class="text-center">
					<input type="submit" value="Log In" class="btn_1 full-width mb_5">
					Don’t have an account? <a href="{{ route('admin.register') }}">Sign up</a>
				</div>
				<div id="forgot_pw">
					<div class="form-group">
						<label>Please confirm login email below</label>
						<input type="email" class="form-control" name="email_forgot" id="email_forgot">
						<i class="icon_mail_alt"></i>
					</div>
					<p>You will receive an email containing a link allowing you to reset your password to a new
						preferred one.</p>
					<div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
				</div>
			</div>
		</form>
		<!--form -->
	</div>
	<!-- /Sign In Modal -->

	<!-- COMMON SCRIPTS -->
	<script src="{{ asset('js/common_scripts.min.js') }}"></script>
	<script src="{{ asset('js/common_func.js') }}"></script>
	<script src="{{ asset('assets/validate.js') }}"></script>
	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script> -->

</body>

</html>