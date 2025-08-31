@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/detail-page.css') }}" rel="stylesheet">
@endpush
@section('content')
    <main>

        @php
            $restaurants = App\Models\Restaurant::get();

        @endphp


        <div class="container margin_detail">
            <div class="row">

                <div class="col-lg-6">
                    <div class="tabs_detail">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a id="tab-menu" href="#menu" class="nav-link active" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.menu') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-information" href="#information" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.information') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-reviews" href="#reviews" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.review') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-reviews" href="#giftCards" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.gift_card') }}</a>
                            </li>
                        </ul>





                        <div class="purchase-gift-card my-3">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-12">
                                        <form action="" id="gift-card-form">
                                            <div>
                                                <figure>
                                                    <img src="{{ asset('frontend/assets/img/giftcard.jpg') }}"
                                                        alt="" width="420" height="260" class="lazy">
                                                </figure>
                                            </div>
                                            <div class="d-flex">
                                                <input type="text" placeholder="{{ __('msg.gift_amt') }}" name=""
                                                    id="purchase-amount" class="form-control border-end-0"
                                                    style="border-radius: 5px 0 0 5px">
                                                <input type="submit" value="{{ __('msg.purchasegiftcard') }}"
                                                    class="btn_1 purchase-gift-btn px-2" style="border-radius: 0 5px 5px 0">
                                            </div>
                                            <span id="validation-message-amount" class="text-danger"></span>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>





                        <!-- /tab-content -->
                    </div>
                    <!-- /tabs_detail -->
                </div>
                <!-- /col -->


            </div>
    </main>
    @push('scripts')
        <script src="{{ asset('frontend/assets/js/specific_detail.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/datepicker.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/datepicker_func_1.js') }}"></script>

        <script>
            $(document).on('click', '.purchase-gift-btn', function(e) {
                e.preventDefault();
                if (!'{{ Auth::guard('web')->check() }}') {
                    $('#userAccountModal').modal('show');
                } else {
                    const amount = $("#purchase-amount").val();
                    if (!amount) {
                        $("#validation-message-amount").html("{{ __('msg.gift_amt') }}");
                        return false;
                    }
                    window.location.href = "{{ route('purchase.gift') }}?amount=" + amount + "&is_admin=" + 0;
                }

            })
        </script>
    @endpush
@endsection
