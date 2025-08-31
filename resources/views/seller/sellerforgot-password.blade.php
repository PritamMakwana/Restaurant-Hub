@extends('frontend.main_master')
@section('content')

<main class="bg_gray pattern">

	<div id="sign-in-dialog">
		<div class=" container margin_60_40">
			<div class="row justify-content-center">


				<div class="modal_header">
					<h3 style="text-align:center">Forgot Password (Merchant)</h3>
				</div>
				<form class="d-block" method="POST" action="{{ route('forget.password.post') }}">
					@csrf
					<div class="sign-in-wrapper">
						<div class="form-group">
							<label for="ëmail" value="{{ __('email') }}">Email</label>
							<input type="email" id="email" class="form-control" name="email" :value="old('email')" required autofocus>
							<i class="icon_mail_alt"></i>
						</div>
						<div class="text-center">
							<button type="submit" value="Log In" class="btn_1 full-width mb_5">{{ __('Email Password Reset Link') }} </button>
						</div>
					</div>
				</form>
				@if(session()->has('success'))
				<div class="alert alert-success" role="alert">
					<span class="text-danger">{{ session()->get('success') }}</span>
				</div>
				@endif
			</div>
		</div>
	</div>
</main>
@endsection