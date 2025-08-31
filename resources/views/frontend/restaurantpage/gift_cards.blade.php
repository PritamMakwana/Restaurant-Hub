@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

@section('title')
    Gift Cards - {{ $footerdetail->title }}
@endsection


<div id="giftCards" class="card tab-pane fade" role="tabpanel" aria-labelledby="tab-B">
    <div class="card-header" role="tab" id="heading-B">
        <h5>
            <a class="collapsed" data-bs-toggle="collapse" href="#collapse-B" aria-expanded="false"
                aria-controls="collapse-B">
                Reviews
            </a>
        </h5>
    </div>
    <div id="collapse-B" class="collapse" role="tabpanel" aria-labelledby="heading-B">
        <div class="card-body reviews">

            <div class="row">
                @foreach ($restaurant->resturantGiftCard as $resturantGiftCard)
                    <div class="col-md-6">
                        <div class="card" style="width: 18rem;border: 5px solid orange;">
                            <input type="hidden" value="{{ $resturantGiftCard->giftCard->amount }}"
                                class="gift-card-admin-amount" name="admin_gift_card" />
                            <img src="https://fastly.picsum.photos/id/124/150/150.jpg?hmac=wNHWsoK5l7ZHfJodqETmUVHvURGYiESRno9G607rP5A"
                                class="card-img-top" alt="...">
                            <div class="card-body" style="padding: 14px;">
                                <h5 class="card-title">{{ $resturantGiftCard->giftCard->name }}
                                    ({{ $resturantGiftCard->giftCard->amount }})
                                </h5>
                                <p class="card-text">This gift is equivalent to amount
                                    <b>{{ $resturantGiftCard->giftCard->amount }}</b>,you can transfer this gift card,
                                    to your friend after purchasing it .
                                </p>
                                @if (isset($resturantGiftCard->giftCard->userGiftCard))
                                    <a href="javascript:void(0)" class="btn cart-button" aria-disabled="true">Already
                                        Purchased</a>
                                @else
                                    <a href="javascript:void(0)" class="btn cart-button purchase-gift-admin-btn"
                                        onclick="purchaseGiftCard({{ $resturantGiftCard->giftCard->amount }}, {{ $resturantGiftCard->giftCard->id }})">Purchase
                                        Gift Card</a>
                                @endif

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function purchaseGiftCard(amount, giftCardId) {
            var giftAmount = amount;
            var giftCardId = giftCardId;
            $('.purchase-gift-admin-btn').text('Please wait...');
            $('.purchase-gift-admin-btn').attr('disabled', 'disabled');
            if (!'{{ Auth::guard('web')->check() }}') {
                $('#userAccountModal').modal('show');
            } else {
                if (!giftAmount) {
                    $("#validation-message-amount").html("Type Gift card amount");
                    return false;
                }
                window.location.href = "{{ route('purchase.gift') }}?amount=" + amount + "&is_admin=" + 1 +
                    "&gift_card_id=" + giftCardId;
            }
        }
    </script>
@endpush
