@extends('frontend.main_master')
@push('styles')
<style>
    .each-item-details {
        margin-bottom: 7px;
    }

    .list-all-orders-header {
        background: #e9820c;
        color: white;
    }

    .list-all-orders-body {
        background: whitesmoke;
    }

    .text-danger {
        color: red;
    }

    .order-type-container {
        margin-bottom: 12px;
    }

    .order-type {
        color: green;
        font-weight: 700;
    }

    .address-details-container {
        margin-bottom: 12px;
    }

    .text-bolder {
        font-weight: 700;
    }

    .ordered-on-container {
        margin-bottom: 12px;
    }
</style>
@endpush
@section('content')
<div class="body-content mt-2 mb-2">
    <div class="container">
        <div class="row">
            @include('profile.layouts.sidebar')
            <div class="col-md-10 mt-5">
                <div class="card">
                    <div class="card-header">{{ auth()->user()->name }}'s Profile</div>
                    <div class="card-body">
                        <div class="row new-address">
                            <div class="col-md-12">
                                <form action="{{route('customer.profile.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="username">First and Last Name</label>
                                                        <input required="" type="text" name="name" id="newName" class="form-control" value="{{ auth()->user()->name ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="phone">Phone</label></br>
                                                        <input type="tel" class="form-control custom-phone-input" id="phone" name="newPhone" value="{{ auth()->user()->phone ?? '' }}" required >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="address">Email</label>
                                                        <input required="" class="form-control" type="text" name="email" id="newAddress" value="{{ auth()->user()->email ?? ''}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="city">Photo</label>
                                                        <input required="" class="form-control" type="file" name="profile_photo_path" id="newCity">
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <img src="{{ auth()->user()->profile_photo_path ?? ''}}" alt="Girl in a jacket" width="100" height="100">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4">
                                                    <button type="submit" class="btn_1 full-width mb_5">Add</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" rel="stylesheet"/>
<script>
         var phone_number = window.intlTelInput(document.querySelector(".custom-phone-input"), {       
            separateDialCode: true,
            hiddenInput: "full",
            initialCountry: "auto",
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
          });

          $("form").submit(function() {
            var fullNumber = phone_number.getNumber(intlTelInputUtils.numberFormat.E164);
            $("input[name='phone']").val(fullNumber);
            
        });
</script>
@endpush