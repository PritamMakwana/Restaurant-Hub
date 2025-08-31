@extends('frontend.main_master')
@section('content')

<main class="bg_gray pattern">
    <div id="sign-in-dialog" ">
        <div class="container margin_60_40">
            <div class="row justify-content-center">
                <div class="modal_header">
                    <h3 style="text-align:center">>Forgot your Password ? </h3>
                </div>
                <!-- <form method="POST" action="{{ route('login') }}"> -->
                <form method="POST" action="{{ route('password.email') }}">
            @csrf
                    <div class="sign-in-wrapper">
                        
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                            <i class="icon_mail_alt"></i>
                        </div>
                        <div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
                     
                    </div>
                </form>
                <!--form -->
            </div>
        </div>
    </div>
    <!-- /container -->
</main>

@endsection