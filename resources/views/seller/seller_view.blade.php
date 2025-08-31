@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>


            <div class="col-12">
                <p class="align-right">
                    <button class="btn btn-info"><a href=" " class="text-white">Total Merchants :
                            {{ count($sellers) }} </a></button>
                </p>


            </div>



            @if (session('success'))
                <div class="alert alert-success alert-dismissible face show" role="alert">
                    <strong> {{ session('success') }} </strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif



            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Seller (Merchant) List</h2>
                </div>

                <!-- ACTIVE SELLER LIST -->

                <div class="row">

                    <div class="col-md-8">
                        <div class="form-group">

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i> Active Merchant List
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Merchant Name</th>
                                                    <th>Merchant Email</th>
                                                    <th>Merchant Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach ($sellers as $seller)
                                                    <tr>
                                                        <td>{{ $sellers->firstItem() + $loop->index }}</td>
                                                        <td>{{ $seller->name }}</td>
                                                        <td>{{ $seller->email }}</td>
                                                        <td>
                                                            @if ($seller->status == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @haveaccess('seller.edit')
                                                                <a href="{{ route('seller.edit', $seller->id) }}"
                                                                    class="btn btn-info" title="Seller Edit"><i
                                                                        class="fa fa-pencil"></i> </a>
                                                            @endhaveaccess

                                                            @haveaccess('seller.delete')
                                                                <a href="{{ route('seller.delete', $seller->id) }}"
                                                                    class="btn btn-danger" title="Seller Delete" id="delete">
                                                                    <i class="fa fa-trash"></i></a>
                                                                <a href="" class="btn btn-primary" title="Seller View"><i
                                                                        class="fa fa-eye"></i> </a>
                                                            @endhaveaccess

                                                            @if ($seller->status == 1)
                                                                @haveaccess('seller.inactive')
                                                                    <a href="{{ route('seller.inactive', $seller->id) }}"
                                                                        class="btn btn-danger" title="InActive Now"><i
                                                                            class="fa fa-arrow-down"></i> </a>
                                                                @endhaveaccess
                                                            @else
                                                                @haveaccess('seller.active')
                                                                    <a href="{{ route('seller.active', $seller->id) }}"
                                                                        class="btn btn-success" title="Active Now"><i
                                                                            class="fa fa-arrow-up"></i> </a>
                                                                @endhaveaccess
                                                            @endif

                                                        </td>

                                                    </tr>
                                                @endforeach
                                                </tr>

                                        </table>
                                    </div>

                                    {!! $sellers->links() !!}

                                </div>
                                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                            </div>
                        </div>
                    </div>

                    <!-- ADD SELLER LIST -->

                    <div class="col-md-4">
                        <div class="form-group">
                            @if (!checkAccess('seller.register.create'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            <form method="POST" action="{{ route('seller.register.create') }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Seller Add</h2>
                                    </div>


                                    <div class="row">

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Merchant Name</label>
                                                <input type="text" class="form-control" name="name" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Merchant Email</label>
                                                <input type="text" class="form-control" name="email" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" name="password"
                                                    placeholder="Password">
                                                <i class="icon_mail_alt"></i>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" name="password_confirmation"
                                                    placeholder="Confirmed Password">
                                                <i class="icon_mail_alt"></i>
                                            </div>
                                        </div>


                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Mollie payment Test Key</label>
                                                <input type="text" class="form-control" name="molliekey_test"
                                                    placeholder="Type Mollie Test Key">
                                                <i class="icon_mail_alt"></i>
                                            </div>
                                        </div>


                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Mollie payment Live Key</label>
                                                <input type="text" class="form-control" name="molliekey_live"
                                                    placeholder="Type Mollie Live Key">
                                                <i class="icon_mail_alt"></i>
                                            </div>
                                        </div>




                                        <div class="text-xs-center">
                                            <button class="btn_1 medium" type="submit">Add Merchant (Seller)</button>
                                        </div>
                                    </div>

                                </div>
                        </div>
                    </div>

                </div>

                <!-- INACTIVE SELLER LIST -->

                <div class="row mt-5">




                    <div class="col-md-8">
                        <div class="form-group">

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i> Inactive Merchant List
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Merchant Name</th>
                                                    <th>Merchant Email</th>
                                                    <th>Merchant Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>



                                                @foreach ($appliedSellers as $seller)
                                                    <tr>
                                                        <td>{{ $sellers->firstItem() + $loop->index }}</td>
                                                        <td>{{ $seller->name }}</td>
                                                        <td>{{ $seller->email }}</td>
                                                        <td>
                                                            @if ($seller->status == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @haveaccess('seller.edit')
                                                                <a href="{{ route('seller.edit', $seller->id) }}"
                                                                    class="btn btn-info" title="Seller Edit"><i
                                                                        class="fa fa-pencil"></i> </a>
                                                            @endhaveaccess
                                                            @haveaccess('seller.delete')
                                                                <a href="{{ route('seller.delete', $seller->id) }}"
                                                                    class="btn btn-danger" title="Seller Delete"
                                                                    id="delete">
                                                                    <i class="fa fa-trash"></i></a>
                                                            @endhaveaccess
                                                            <a href="" class="btn btn-primary"
                                                                title="Seller View"><i class="fa fa-eye"></i> </a>

                                                            @if ($seller->status == 1)
                                                                @haveaccess('seller.inactive')
                                                                    <a href="{{ route('seller.inactive', $seller->id) }}"
                                                                        class="btn btn-danger" title="InActive Now"><i
                                                                            class="fa fa-arrow-down"></i> </a>
                                                                @endhaveaccess
                                                            @else
                                                                @haveaccess('seller.active')
                                                                    <a href="{{ route('seller.active', $seller->id) }}"
                                                                        class="btn btn-success" title="Active Now"><i
                                                                            class="fa fa-arrow-up"></i> </a>
                                                                @endhaveaccess
                                                            @endif

                                                        </td>

                                                    </tr>
                                                @endforeach
                                                </tr>

                                        </table>
                                    </div>

                                    {!! $sellers->links() !!}

                                </div>
                                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>

            <script type="text/javascript">
                function mainThamUrl(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $('#mainThmb').attr('src', e.target.result).width(100).height(100);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
        @endsection
