@extends('frontend.main_master')
@section('content')
    <main class="bg_gray pattern">
        <div id="sign-in-dialog">
            <div class=" container margin_60_40">
                <div class="row justify-content-center">
                    <div class="modal_header" style="left: 0px;">
                        <h3 style="text-align:center">Login as Restaurant Representative</h3>
                    </div>
                    <form action="{{ route('restaurant-representatives.post.login') }}" method="post" class="d-block">
                        @csrf

                        <div class="sign-in-wrapper">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" placeholder="Email">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_mail_alt"></i>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" placeholder="Password" required>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_lock_alt"></i>
                            </div>

                            {{-- <div class="clearfix add_bottom_15">
                                <div class="checkboxes float-left">
                                    <label class="container_check">Remember me
                                        <input type="checkbox" name="remember_token" id="remember" value="remember">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="float-right"><a id="forgot" href="{{ route('forget.password.get') }}">Forgot
                                        Password?</a></div>
                            </div> --}}

                            <div class="text-center">
                                <button type="submit" value="Log In" class="btn_1 full-width mb_5">Sign In</button>
                                Don't have an account? <a href="{{ route('restaurant-representatives.register') }}">Register
                                    here</a>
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
            </div>
        </div>
        <!-- /container -->
    </main>
@endsection
