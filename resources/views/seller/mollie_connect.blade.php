@extends('seller.seller_master')
@section('seller')
    <!-- Breadcrumbs-->
    @if (Session::has('error'))
        <br>
        <div class="alert alert-danger" role="alert">
            {{ session::get('error') }}
        </div>
    @endif


    <br>
    <div class="content-wrapper">
        <div class="container-fluid">

            @if (Session::has('error'))
                <br>
                <div class="alert alert-success" role="alert">
                    {{ session::get('error') }}
                </div>
            @endif


            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">My Mollie Account</li>

                <li class="breadcrumb-item active"> </li>

            </ol>
            <!-- Icon Cards-->
            <div class="container">
                <div class="text-center">
                    @if ($mollie['show_connect'] == true)
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">Welcome Mollie!</h4>
                            <p>Connect your account with Mollie and start making online payments.</p>


                        </div>
                        <a class="btn btn-primary btn-lg" href="{{ route('mollie-connect-redirect') }}">Connect Mollie</a>
                    @else
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">Well done!</h4>
                            <p>Your are connected to Mollie payment account</p>

                        </div>
                        <p> <strong class="text-dark">Your Profile ID :
                                {{ json_decode($mollie['token'])->profile_id }}</strong> </p>
                        <a class="btn btn-danger btn-lg" href="{{ route('mollie-revoke-account') }}">Revoke Mollie</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid-->
    </div>
@endsection
