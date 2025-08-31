@extends('frontend.main_master')
@section('content')

<main class="bg_gray pattern">

    <div id="sign-in-dialog">
        <div class=" container margin_60_40">
            <div class="row justify-content-center">
                <div class="modal_header">
                    <h3 style="text-align:center">Set New Password (Merchant)</h3>
                </div>
                <form class="d-block" method="POST" action="{{ route('reset.password.post') }}">
                    @csrf
                    <input name="email" value="{{ $seller['email'] }}" hidden>
                    <input name="token" value="{{ $seller['token'] }}" hidden>
                    <div class="sign-in-wrapper">
                        <div class="form-group">
                            <label for="password" value="{{ __('email') }}">New Password</label>
                            <input type="password" id="password" name="password" class="form-control" required autofocus>
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation " value="{{ __('email') }}">Confirm Password</label>
                            <input type="password " id="password_confirmation " name="password_confirmation" class="form-control" required autofocus>
                            @error('password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="text-center">
                            <button type="submit" value="Log In" class="btn_1 full-width mb_5">{{ __('Reset Password') }} </button>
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