@extends('frontend.main_master')
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible face show" role="alert">
            <strong> {{ session('success') }} </strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <main class="bg_gray pattern">

        <div id="sign-in-dialog">

            <div class="container margin_60_40">
                <div class="row justify-content-center">


                    <div class="modal_header" style="left: 0;">
                        <h3 style="text-align:center">Sign Up Restaurant (Seller)</h3>
                    </div>
                    <form action="{{ route('seller.register.create') }}" class="d-block" method="post">
                        @csrf

                        <div class="sign-in-wrapper">
                            <a href="#0" class="social_bt facebook">Login with Facebook</a>
                            <a href="#0" class="social_bt google">Login with Google</a>
                            <div class="divider"><span>Or</span></div>



                            <div class="form-group">
                                <label>Full Name</label>
                                <input id="uname" type="text" class="form-control" name="name"
                                    placeholder="Full Name" required>
                                <i class="fas fa-user"></i>
                            </div>



                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Email">
                                <i class="icon_mail_alt"></i>
                            </div>


                            <div class="form-group">
                                <label>Representative Email (optional)</label>
                                <input type="email" class="form-control" name="representative_email"
                                    placeholder="Representative Email">
                                <i class="icon_mail_alt"></i>
                            </div>


                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Password">
                                <i class="icon_mail_alt"></i>
                            </div>


                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="Confirmed Password">
                                <i class="icon_mail_alt"></i>
                            </div>



                            <div class="text-center">
                                <button type="submit" value="Log In" class="btn_1 full-width mb_5">Sign In </button>


                                Already have an Account ? <a class="registration" href="{{ route('seller.login') }}">Sign
                                    In</a><br>
                            </div>


                        </div>
                        <!--form -->
                </div>
            </div>
        </div>

        <!-- /container -->

    </main>
@endsection
