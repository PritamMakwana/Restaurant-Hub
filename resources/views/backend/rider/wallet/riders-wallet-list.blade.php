@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-5">
        <ol class="breadcrumb">
            <li class="breadcru
                mb-item">
                <a href="#">Dashboard / Riders/ Wallet</a>
            </li>

        </ol>

        <div class="box_general padding_bottom d-flex justify-content-between ">
            <div class="header_box version_2 border-0">
                <h2> <i class="fa fa-fw fa-money"></i>
                    Riders Wallet</h2>
            </div>
        </div>

        <div class="card">

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Wallet Number</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($riders as $rider)
                            <tr>
                                <td>{{ $rider->name }}</td>
                                <td>{{ $rider->email }}</td>
                                <td>{{ $rider->riderWallet->wallet_number }}</td>
                                <td>{{ $rider->phone }}</td>

                                <td>{{ $rider->balance }}</td>

                                <td>

                                    @haveaccess('admin.rider.wallet')
                                    <a href="{{ route('admin.rider.wallet',  $rider->id) }}" class="btn btn-primary">
                                        View
                                    </a>
                                    @endhaveaccess
                                    @if($rider->hasPending)
                                    @haveaccess('admin.rider.wallet')
                                    <a href="{{ route('admin.rider.wallet', $rider->id) }}" class="btn btn-warning">
                                        Approve
                                    </a>
                                    @endhaveaccess
                                    @endif


                                </td>

                            </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>