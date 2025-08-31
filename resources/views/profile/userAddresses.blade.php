@extends('frontend.main_master')
@section('content')
<div class="body-content mt-2 mb-2">
    <div class="container">
        <div class="row">
            @include('profile.layouts.sidebar')
            <div class="col-md-10 mt-5">
                <div class="card">
                    <div class="card-header">{{ auth()->user()->name }}'s Addresses</div>
                    <div class="card-body">
                        <div class="row new-address">
                            <div class="col-md-12">
                                <div class="head rounded">
                                    <div class="title">
                                        <h5>Add New Address</h5>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="username">First and Last Name</label>
                                                    <input required="" type="text" name="newName" id="newName" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="phone">Phone</label></br>
                                                    <input type="tel" class="form-control custom-phone-input" id="phone" name="newPhone" value="{{ old('phone') }}" required >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="address">Full Address</label>
                                            <input required="" class="form-control" type="text" name="newAddress" id="newAddress">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="city">City</label>
                                                    <input required="" class="form-control" type="text" name="newCity" id="newCity">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="postcode">Post Code</label>
                                                    <input class="form-control" type="text" name="newPostcode" id="newPostcode">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4">
                                                <button type="button" class="btn_1 full-width mb_5 submitNewAddress">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="head rounded mb-3">
                                    <div class="title">
                                        <h5>Existing Addresses</h5>
                                    </div>
                                </div>
                                @foreach($addresses as $key => $address)
                                <div class="card each-item-details">
                                    <div class="card-body">
                                        <h6>Address: #{{$key}}</h6>
                                        <div class="form-group">
                                            <label for="username">First and Last Name</label>
                                            <input readonly required="" value="{{ $address['name'] }}" type="text" name="newName"  class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="phone">Phone</label>
                                            <input readonly required="" value="{{ $address['phone_number'] }}" class="form-control custom-phone-input" type="tel" name="newPhone">
                                        </div>
                                        <div class="form-group">
                                            <label for="address">Full Address</label>
                                            <input readonly required="" value="{{ $address['address_register'] }}" class="form-control" type="text" name="newAddress">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="city">City</label>
                                                    <input readonly required="" value="{{ $address['city_register'] }}" class="form-control" type="text" name="newCity">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="postcode">Post Code</label>
                                                    <input readonly class="form-control" value="{{ $address['postcode_register'] }}" type="text" name="newPostcode">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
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
<script>
    $('.submitNewAddress').click(function() {
       
        var name = $('#newName').val();
        var phone = $('.iti__selected-dial-code').html()+$('#phone').val();
        var address = $('#newAddress').val();
        var city = $('#newCity').val();
        var post = $('#newPostcode').val();
        var addAddressEndpoint = "{{ route('customer.address.add') }}";
        $.ajax({
            method: 'POST',
            url: addAddressEndpoint,
            data: {
                "csrf": $('meta[name=csrf-token]').attr('content'),
                "name": name,
                "phone": phone,
                "address": address,
                "city": city,
                "post": post
            },
            success: function(data) {
                Swal.fire({
                    icon: 'success',
                    title: 'New Address Added',
                    text: data.message,
                }).then(() => {
                    location.reload();
                })
            },
            error: function(error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error Adding Address',
                    text: error.responseJSON.error,
                })
            }
        })
    });
</script>
@endpush