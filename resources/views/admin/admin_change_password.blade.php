@extends('admin.admin_master')
@section('admin')





<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Add listing</li>
        </ol>

        <!-- /box_general-->
        @if (!checkAccess('update.password'))
        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please consult with
            your administrator if you require access.</p>
        @endif
        <form method="post" action="{{ route('update.password') }}">
            @csrf
            <div class="row">

                <div class="col-md-6">

                    <div class="box_general padding_bottom">
                        <div class="header_box version_2">
                            <h2><i class="fa fa-lock"></i>Change password</h2>
                        </div>

                        <div class="form-group">
                            <label>Current password</label>
                            <input class="form-control" type="password" id="current_password" name="oldpassword"
                                required="">
                        </div>


                        <div class="form-group">
                            <label>New password</label>
                            <input class="form-control" type="password" id="password" name="password" required="">
                        </div>


                        <div class="form-group">
                            <label>Confirm new password</label>
                            <input class="form-control" type="password" name="password_confirmation"
                                id="password_confirmation">
                        </div>
                    </div>
                    <p><button class="btn_1 medium">Change Password</button></p>
                </div>

            </div>
        </form>
    </div>
    <!-- /row-->

</div>
<!-- /.container-fluid-->








@endsection