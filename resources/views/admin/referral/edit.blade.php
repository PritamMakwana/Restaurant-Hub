@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <form method="post" action="{{ route('admin.referral.code.update') }}">
                @csrf
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#">Create</a>
                    </li>
                    <li class="breadcrumb-item active">Update Referral</li>
                </ol>

                <div class="box_general padding_bottom">
                    <div class="header_box version_2">
                        <h2><i class="fa fa-user"></i>Referral details</h2>
                    </div>

                    <div class="row">

                        <div class="col-md-8 add_top_30">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Code</label>
                                        <input type="text" class="form-control" name="code"
                                            value="{{ $referral->code }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Amount</label>
                                        <input type="number" class="form-control" name="amount"
                                            value="{{ $referral->amount }}">
                                    </div>
                                </div>
                            </div>
                            <!-- /row-->
                            <div class="row">
                                <div class="col-md-2">
                                    <h6>Status </h6>
                                    <div class="form-check form-check-inline">
                                        @if($referral->status == 1) 
                                        <input class="form-check-input" type="checkbox" name="status" id="checkbox_4"
                                            value="1">
                                            @else
                                            <input class="form-check-input" type="checkbox" name="status" id="checkbox_4"
                                            value="0">
                                            @endif
                                        <label class="form-check-label" for="checkbox_4">Enabled</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <input type="submit" class="btn_1 medium"></input>
        </div>
        <!-- /.container-fluid-->
        </form>
    </div>
    </div>
@endsection
