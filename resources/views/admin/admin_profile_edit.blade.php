@extends('admin.admin_master')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>




<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        @if (!checkAccess('adminprofile.store'))
        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please consult with
            your administrator if you require access.</p>
        @endif
        <form method="post" action="{{ route('adminprofile.store') }}" enctype="multipart/form-data">
            @csrf
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-user"></i>Profile details</h2>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <img id="showImage"
                                src="{{ (!empty($admins->profile_photo_path))?url('upload/admin_images/'.$admins->profile_photo_path):url('upload/img_avatar.png') }}"
                                width="280px" height="280px" alt="User Avatar">
                            <br><label>Change Profile Image</label>
                            <input type="file" name="profile_photo_path" class="form-control" required="" id="image">

                        </div>
                    </div>


                    <div class="col-md-8 add_top_30">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" value="{{ $editData->name }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" value="{{ $editData->email }}" disabled>
                                </div>
                            </div>
                        </div>
                        <!-- /row-->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Telephone</label>
                                    <input type="text" class="form-control" value="{{ $editData->phone }}">
                                </div>
                            </div>


                            <div class="col-md-2">
                                <h6>Is this account is Active ? </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="stauts" id="checkbox_4"
                                        value="1">
                                    <label class="form-check-label" for="checkbox_4">Enabled</label>
                                </div>
                            </div>




                        </div>
                        <!-- /row-->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Personal info</label>
                                    <textarea style="height:100px;" class="form-control"
                                        value="Personal info"></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- /row-->
                    </div>
                </div>


            </div>

            <input type="submit" class="btn_1 medium">Update Profile</input>
    </div>
    <!-- /.container-fluid-->
    </form>
</div>
</div>



<script>
    $(document).ready(function(){
            $('#image').change(function(e){
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#showImage').attr('src',e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
        });
</script>




@endsection