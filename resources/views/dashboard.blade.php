@extends('frontend.main_master')
@section('content')
<div class="body-content mt-3 mt-md-5 mb-md-3 mb-5 pt-3">
    <div class="container">
        <div class="row">
            <h3 class="text-center d-block d-md-none">Welcome {{ auth()->user()->name }}</h3>
            @include('profile.layouts.sidebar')
            <div class="col-md-9 pt-2">
                <div class="card pb-5 pb-md-0">
                    <h3 class="text-md-start d-none d-md-block">Welcome {{ auth()->user()->name }}</h3>
                </div>
            </div> 
        </div>
    </div>
</div>
@endsection
