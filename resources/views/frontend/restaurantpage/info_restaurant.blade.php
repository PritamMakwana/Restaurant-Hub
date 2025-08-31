<div id="information" class="card tab-pane fade" role="tabpanel" aria-labelledby="tab-A">
	<div class="card-header" role="tab" id="heading-A">
		<h5>
			<a class="collapsed" data-bs-toggle="collapse" href="#collapse-A" aria-expanded="true" aria-controls="collapse-A">
				Information
			</a>
		</h5>
	</div>
	<div id="collapse-A" class="collapse" role="tabpanel" aria-labelledby="heading-A">
		<div class="card-body info_content">
			<h2>{{ $restaurant->restaurantname }}</h2>
			<p>{{ $restaurant->res_des }}</p>
			<div class="add_bottom_25"></div>
			<h2>Pictures from our users</h2>
			<div class="pictures magnific-gallery clearfix">
				<figure><a href="{{ asset($restaurant->res_image) }}" title="{{ $restaurant->restaurantname }}" data-effect="mfp-zoom-in"><img src="{{ asset($restaurant->res_image) }}" data-src="{{ asset($restaurant->res_image) }}" class="lazy" alt=""></a></figure>
				<figure><a href="{{ asset($restaurant->res_bannerimage) }}" title="{{ $restaurant->restaurantname }}" data-effect="mfp-zoom-in"><img src="i{{ asset($restaurant->res_bannerimage) }}" data-src="{{ asset($restaurant->res_bannerimage) }}" class="lazy" alt=""></a></figure>
			</div>
			<div class="other_info">
				<h2>How to get to {{ $restaurant->restaurantname }}</h2>
				<div class="row">
					<div class="col-md-4">
						<h3>Address</h3>
						{{ $restaurant->address}}, <br>{{ $restaurant->postcode }} {{ $restaurant->city }}<br><a href="https://www.google.com/maps/dir//Assistance+%E2%80%93+H%C3%B4pitaux+De+Paris,+3+Avenue+Victoria,+75004+Paris,+Francia/@48.8606548,2.3348734,14z/data=!4m15!1m6!3m5!1s0x47e66e1de36f4147:0xb6615b4092e0351f!2sAssistance+Publique+-+H%C3%B4pitaux+de+Paris+(AP-HP)+-+Si%C3%A8ge!8m2!3d48.8568376!4d2.3504305!4m7!1m0!1m5!1m1!1s0x47e67031f8c20147:0xa6a9af76b1e2d899!2m2!1d2.3504327!2d48.8568361" target="blank">Get directions</a>
						<h3>Payment Type</h3>
						<p><strong>{{ $restaurant->openingshours->payment_type }}</strong></p>
						<h3>Other Service</h3>
						<p>Wifi, Parking, Wheelchair Accessible</p>
					</div>
					<div class="col-md-8">
						<h3><span>Opening Time</span></h3>
						<ul>
							<li>
								<p><strong>Monday - {{ $restaurant->openingshours->timing1_monday }} - {{ $restaurant->openingshours->timing2_monday }}
										and {{ $restaurant->openingshours->timing3_monday }} - {{ $restaurant->openingshours->timing4_monday }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Tuesday - {{ $restaurant->openingshours->timing1_tudesday }} - {{ $restaurant->openingshours->timing2_tudesday }}
										and {{ $restaurant->openingshours->timing3_tudesday }} - {{ $restaurant->openingshours->timing4_tudesday }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Wednesday - {{ $restaurant->openingshours->timing1_wednesday }} - {{ $restaurant->openingshours->timing2_wednesday }}
										and {{ $restaurant->openingshours->timing3_wednesday }} - {{ $restaurant->openingshours->timing4_wednesdayy }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Thursday - {{ $restaurant->openingshours->timing1_thursday }} - {{ $restaurant->openingshours->timing2_thursday }}
										and {{ $restaurant->openingshours->timing3_thursday }} - {{ $restaurant->openingshours->timing4_thursday }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Friday - {{ $restaurant->openingshours->timing1_friday }} - {{ $restaurant->openingshours->timing2_friday }}
										and {{ $restaurant->openingshours->timing3_friday }} - {{ $restaurant->openingshours->timing4_friday }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Saturday - {{ $restaurant->openingshours->timing1_saturday }} - {{ $restaurant->openingshours->timing2_saturday }}
										and {{ $restaurant->openingshours->timing3_saturday }} - {{ $restaurant->openingshours->timing4_saturday }}
									</strong> <br>
								<p>
							</li>
							<li>
								<p><strong>Sunday - {{ $restaurant->openingshours->timing1_sunday }} - {{ $restaurant->openingshours->timing2_sunday }}
										and {{ $restaurant->openingshours->timing3_sunday }} - {{ $restaurant->openingshours->timing4_sunday }}
									</strong> <br>
								<p>
							</li>
						</ul>
					</div>
				</div>
				<!-- /row -->
			</div>
		</div>
	</div>
</div>