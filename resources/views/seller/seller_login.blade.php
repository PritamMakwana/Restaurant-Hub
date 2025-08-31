@extends('frontend.main_master')
@section('content')

<main class="bg_gray pattern">

	<div id="sign-in-dialog">

<div class=" container margin_60_40">
		<div class="row justify-content-center">


			<div class="modal_header">
				<h3 style="text-align:center">Sign In Restaurant (Selller)</h3>
			</div>
			<!--  <form method="POST" action="{{ route('login') }}"> -->

			<form action="{{ route('seller.login') }}" class="d-block" method="post">


				@csrf

				<div class="sign-in-wrapper">
					<a href="#0" class="social_bt facebook">Login with Facebook</a>
					<a href="#0" class="social_bt google">Login with Google</a>
					<div class="divider"><span>Or</span></div>



					<div class="form-group">
						<label>Email</label>
						<input type="email" class="form-control" name="email" placeholder="Email Address" required>
						<i class="icon_mail_alt"></i>
					</div>



					<div class="form-group">
						<label>Password</label>
						<input type="password" class="form-control" name="password" placeholder="Password">
						<i class="icon_lock_alt"></i>
					</div>



					<div class="clearfix add_bottom_15">
						<div class="checkboxes float-left">
							<label class="container_check">Remember me
								<input type="checkbox" name="remember_token" id="remember" value="remember">
								<span class="checkmark"></span>
							</label>
						</div>

						<div class="float-right"><a id="forgot" href="{{ route('forget.password.get') }}">Forgot Password?</a></div>

					</div>



					<div class="text-center">
						<button type="submit" value="Log In" class="btn_1 full-width mb_5">Sign In </button>

					</div>



					<div id="forgot_pw">
						<div class="form-group">
							<label>Please confirm login email below</label>
							<input type="email" class="form-control" name="email_forgot" id="email_forgot">
							<i class="icon_mail_alt"></i>
						</div>
						<p>You will receive an email containing a link allowing you to reset your password to a new preferred one.</p>
						<div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
					</div>


				</div>

			</form>
			<!--form -->
		</div>
	</div>
	</div>










	<!-- /container -->

</main>





@endsection