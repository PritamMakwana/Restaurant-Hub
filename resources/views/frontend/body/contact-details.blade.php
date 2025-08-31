@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
@endpush


@section('content')
    <main>
        <!-- Slider Beglin -->
        {{-- <div class="hero_single inner_pages background-image" data-background="{{ asset('frontend/assets/img/home_section_1.jpg') }}">
			<div class="opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.6)">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-xl-9 col-lg-10 col-md-8">
							<h1>Contact Sushi Kioku Duffel </h1>
							<p>A successful restaurant experience</p>
						</div>
					</div>
					<!-- /row -->
				</div>
			</div>
		</div> --}}


        </div>
        <!-- /hero_single -->

        <div class="bg_gray">
            <div class="container margin_60_40">
                <div class="row justify-content-center">
                    <div class="col-lg-4">
                        <div class="box_contacts">
                            <i class="icon_lifesaver"></i>
                            <h2>{{ __('msg.support') }}</h2>
                            <a href="#0">Tel : +32 487 82 14 55</a> <br>
                            <a href="#0">help@restauranthub.be</a><br>
                            <strong>24/7 - {{ __('msg.for_tecsupport') }}</strong>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="box_contacts">
                            <i class="icon_pin_alt"></i>
                            <h2>{{ __('msg.address') }}</h2>
                            <div>{{ $footerdetail->street_name }}, <br>
                                {{ $footerdetail->postcode_city }} </div> <br>
                            <!-- <strong>Official Contact : Everyday : 9:00 am till 6:00 pm</strong> -->
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="box_contacts">
                            <i class="icon_cloud-upload_alt"></i>
                            <h2>{{ __('msg.contact') }}</h2>
                            <a href="#0">{{ __('msg.phone_number') }} : {{ $footerdetail->tel_number }}</a> <br>
                            {{ __('msg.email') }}: <a href="#0">{{ $footerdetail->email }}</a>

                        </div>
                    </div>
                </div>
                <!-- /row -->
            </div>
            <!-- /container -->
        </div>
        <!-- /bg_gray -->

        <div class="container margin_60_40">
            <h5 class="mb_5">{{ __('msg.message') }}</h5>
            <div class="row">
                <div class="col-lg-4 col-md-6 add_bottom_25">
                    <div id="message-contact"></div>
                    <form method="POST" action="{{ route('webcontact.details') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Name" id="name" name="name">
                        </div>

                        <div class="form-group">
                            <input class="form-control" type="email" placeholder="Email" id="email" name="email">
                        </div>


                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Subject" id="subject" name="subject">
                        </div>


                        <div class="form-group">
                            <textarea class="form-control" style="height: 150px;" placeholder="Message" id="message" name="message"></textarea>
                        </div>



                        <div class="form-group">
                            <input class="btn_1 full-width" type="submit" value="{{ __('msg.submit') }}"
                                id="submit-contact">
                        </div>
                </div>
                </form>
                <div class="col-lg-8 col-md-6 add_bottom_25">
                    <h5 class="mb_5">{{ __('msg.location') }}</h5>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2498.9215525504583!2d4.416470177189543!3d51.220520771749555!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c3f7006a019c67%3A0x6d31371f73320d75!2sVan%20Stralenstraat%2036%2C%202060%20Antwerpen!5e0!3m2!1sen!2sbe!4v1706917650677!5m2!1sen!2sbe"
                        width="840" height="420" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                </div>



            </div>
            <!-- /row -->
        </div>
        <!-- /container -->

    </main>

    @push('scripts')
        <script>
            $("#restaurant").multiselect({

                buttonClass: ' form-control text-start',
                buttonWidth: '100%',
                includeSelectAllOption: false,
                nonSelectedText: 'Choose Restaurant',
                maxHeight: 600,
            });
        </script>
    @endpush
@endsection
