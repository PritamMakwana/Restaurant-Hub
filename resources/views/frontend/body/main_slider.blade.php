@push('styles')
    <style>
        .header-sliders {
            background-image: url(https://restauranthub.be/upload/slider/1721386318995845.jpg);
        }
    </style>
    @php
        $footerdetail = App\Models\FooterDetails::find(1);

    @endphp
@endpush
<div class="hero_single version_2">
    <div class="opacity-mask header-sliders">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-8">
                    <h1>{{ $footerdetail->bannertext_header1 }}</h1>
                    <p>{{ $footerdetail->bannertext_header2 }}</p>
                    <form method="post" action="{{ route('grid.restaurant.page') }}">
                        @csrf
                        <div class="row no-gutters custom-search-input">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <input class="form-control" type="text"
                                        placeholder="{{ __('msg.home_search') }}">
                                    <i class="icon_search"></i>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input class="form-control no_border_r" value="{{ $addressDetails }}" type="text"
                                        name="search_address_details" placeholder="Address, neighborhood...">
                                    <i class="icon_pin_alt"></i>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <input type="submit" value="{{ __('msg.search') }}">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@if (!$pincode)
    <!-- Location Modal -->
    <div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('save.location.pincode') }}" class="needs-validation" novalidate method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="locationModalLabel">{{ __('msg.pincode') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">{{ __('msg.nearby_res') }}</label>
                            <input class="form-control" required type="text" name="pincode"
                                placeholder="{{ __('msg.pincode') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('msg.close') }}</button>
                        <button type="submit" class="btn_1">{{ __('msg.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Location Modal End -->
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#locationModal').modal('show');
            })
        </script>
    @endpush
@endif
@push('scripts')
    <script>
        var images = new Array({
            !!implode(',', $sliderImages) !!
        });
        window.setInterval(function() {
            var image = images[Math.floor(Math.random() * images.length)];
            $('.header-sliders').css('background-image', "url(" + image + ")");
        }, 5000);
    </script>
@endpush
