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
            <div class="col-md-10">
                <div class="card mt-5">
                    <div class="card-header">{{ auth()->user()->name }}'s Gift Card</div>
                    <div class="card-body">
                        <div class="row">
                                @if(count(auth()->user()->userGiftCard) > 0)
                                    @foreach(auth()->user()->userGiftCard as $key => $giftCard)
                                        @if($giftCard->is_payment_received == '1')
                                            <div class="col-md-4">
                                                <input type="hidden"  class="gift-card" name="giftcardid" value="{{ $giftCard->id }}"/>
                                                <div class="card" style="width: 18rem;border: 5px solid orange;">
                                                    <input type="hidden" value="{{$giftCard->giftCard->amount}}" class="gift-card-admin-amount" name="admin_gift_card"/>
                                                    <img src="https://fastly.picsum.photos/id/124/150/150.jpg?hmac=wNHWsoK5l7ZHfJodqETmUVHvURGYiESRno9G607rP5A"
                                                        class="card-img-top" alt="...">
                                                    <div class="card-body" style="padding: 14px;">
                                                        <h5 class="card-title">{{$giftCard->giftCard->name}} (€{{$giftCard->giftCard->amount}})</h5>
                                                        <p class="card-text">This gift is equivalent to amount <b>€{{$giftCard->giftCard->amount}}</b>,you can transfer this gift card, to your friend after purchasing it .</p>
                                                        @if($giftCard->shared_user_id == '')
                                                            <a href="#" class="btn btn-primary rest-btn" onclick="friendModal({{$giftCard->id}})">Transer to friend</a>
                                                        @else
                                                            <a href="#" class="btn btn-primary rest-btn disabled" aria-disabled="true">Already Transferred</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                                @if(count(auth()->user()->sharedUserGiftCard) > 0)
                                    @foreach(auth()->user()->sharedUserGiftCard as $key => $sharedGiftCard)
                                    <div class="col-md-4">
                                        <div class="card" style="width: 18rem;border: 5px solid orange;">
                                            <input type="hidden" value="{{$sharedGiftCard->giftCard->amount}}" class="gift-card-admin-amount" name="admin_gift_card"/>
                                            <img src="https://fastly.picsum.photos/id/124/150/150.jpg?hmac=wNHWsoK5l7ZHfJodqETmUVHvURGYiESRno9G607rP5A"
                                                class="card-img-top" alt="...">
                                            <div class="card-body" style="padding: 14px;">
                                                <h5 class="card-title">{{$sharedGiftCard->giftCard->name}} (€{{$sharedGiftCard->amount}})</h5>
                                                <p class="card-text">You currenty have <b>€{{$sharedGiftCard->amount}}</b>, gift card amount left use this in your next purchase.</p>
                                                @if($sharedGiftCard->amount == 0) 
                                                    <a href="#" class="btn btn-primary rest-btn gift-card-number-btn">Expired</a>
                                                @else 
                                                    <a href="#" class="btn btn-primary rest-btn gift-card-number-btn" onclick="copyGiftCardNumber('{{$sharedGiftCard->giftCard->gift_card_number}}')">{{$sharedGiftCard->giftCard->gift_card_number}}</a>
                                                @endif
                                                
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- friend modal -->
<div class="modal" tabindex="-1" id="friend-modal" style="margin-top:12%;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Transer to friend</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="hidden" name="gift_card_id" class="gift-card-id-container"/>
                <input type="email" class="form-control email-address" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="help-text" class="form-text">Must ensure that e-mail account already registered on resturanthub.</div>
              </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary rest-btn" onclick="checkEmailExist()">Transfer</button>
        </div>
      </div>
    </div>
  </div>
<!-------------------->
<script>
    function copyGiftCardNumber(giftCardNumber){
        var cardNumber = giftCardNumber;
        navigator.clipboard.writeText(cardNumber);
        Swal.fire({
            icon: 'success',
            title: 'Gift Card Copied',
            text: 'Gift card coupon has been successfully copied.',
        })
    }
    function friendModal(giftCardId) {
        var giftCardId = giftCardId;
        $('#friend-modal').modal('show');
        $('.gift-card-id-container').val(giftCardId);
    }

    function checkEmailExist() { 
        var email = $('.email-address').val();
        var checkEmailExist = "{{ route('user.check.email.exist') }}";
        var giftCardId = $('.gift-card-id-container').val(); 
        $.ajax({
            method: 'POST',
            url: checkEmailExist,
            giftCardId :giftCardId,
            data: {
                "csrf": $('meta[name=csrf-token]').attr('content'),
                "email": email,
                "gift_card_id" :giftCardId,
            },
            success: function(data) {
                if(data.success ==  false) { 
                    $("#help-text").css("color", "red");
                    $("#help-text").html('This e-mail does not exist in our system.')
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Gift Card',
                        text: 'Gift has been successfully transferred to your friend.',
                    }).then(() => {
                        location.reload();
                    })
                }
            },
            error: function(error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error Adding Address',
                    text: error.responseJSON.error,
                })
            }
        })
    }
</script>
@endsection