@extends('frontend.main_master')

@section('content')
<main class="bg_gray pattern">
    <div id="sign-in-dialog" ">
        <div class=" container margin_60_40">
        <div class="row justify-content-center">
            <div class="modal_header">
                <h3 style="text-align:center">{{ __('Reset Password') }}</h3>
            </div>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input name="token" hidden value="{{ $token }}">
                <div class="sign-in-wrapper">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ $email ?? old('email') }}" required>
                        <i class="icon_mail_alt"></i>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Password<span>*</span></label>
                        <input type="password" class="form-control" name="password" id="password" required autocomplete="new-password">
                        <i class="icon_lock_alt"></i>
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Password Confirmation<span>*</span></label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                        <i class="icon_lock_alt"></i>
                        @error('password_confirmation')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="text-center">
                        <button type="submit" value="Log In" class="btn_1 full-width mb_5">{{ __('Reset Password') }} </button>
                    </div>
                    @error('token')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    @if(session()->has('status'))
                    <span class="text-danger">{{ session()->get('status') }}</span>
                    @endif
                    @if(session()->has('error'))
                    <span class="text-danger">{{ session()->get('error') }}</span>
                    @endif
                </div>
            </form>
            <!--form -->
        </div>
    </div>
    </div>
    <!-- /container -->
</main>
@endsection