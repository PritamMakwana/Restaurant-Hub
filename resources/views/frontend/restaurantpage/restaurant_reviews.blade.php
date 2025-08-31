<div id="reviews" class="card tab-pane fade" role="tabpanel" aria-labelledby="tab-B">
    <div class="card-header" role="tab" id="heading-B">
        <h5>
            <a class="collapsed" data-bs-toggle="collapse" href="#collapse-B" aria-expanded="false"
                aria-controls="collapse-B">
                {{ __('msg.review') }}
            </a>
        </h5>
    </div>
    <div id="collapse-B" class="collapse" role="tabpanel" aria-labelledby="heading-B">
        <div class="card-body reviews">
            <div class="row add_bottom_45 d-flex align-items-center">
                <div class="col-md-3">
                    <div id="review_summary">
                        <strong>{{ $restaurant->restaurant_ratings['average_rating'] }}</strong>
                        <small>{{ __('msg.baseon_review') }} {{ $restaurant->restaurant_ratings['total_reviews'] }}
                            {{ __('msg.review') }}</small>
                    </div>
                </div>
                <div class="col-md-9 reviews_sum_details">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>{{ __('msg.food_ql') }}</h6>
                            <div class="row">
                                <div class="d-flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star fs-3"
                                            {{ $i <= $restaurant->restaurant_ratings['food_ratings'] ? 'style=color:orange' : '' }}
                                            aria-hidden="true"></i>
                                    @endfor
                                </div>
                            </div>
                            <!-- /row -->
                            <h6>{{ __('msg.service') }}</h6>
                            <div class="row">
                                <div class="d-flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star fs-3"
                                            {{ $i <= $restaurant->restaurant_ratings['location_ratings'] ? 'style=color:orange' : '' }}
                                            aria-hidden="true"></i>
                                    @endfor
                                </div>
                            </div>
                            <!-- /row -->
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('msg.location') }}</h6>
                            <div class="row">
                                <div class="d-flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star fs-3"
                                            {{ $i <= $restaurant->restaurant_ratings['service_ratings'] ? 'style=color:orange' : '' }}
                                            aria-hidden="true"></i>
                                    @endfor
                                </div>
                            </div>
                            <!-- /row -->
                            <h6>{{ __('msg.price') }}</h6>
                            <div class="row">
                                <div class="d-flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star fs-3"
                                            {{ $i <= $restaurant->restaurant_ratings['price_ratings'] ? 'style=color:orange' : '' }}
                                            aria-hidden="true"></i>
                                    @endfor
                                </div>
                            </div>
                            <!-- /row -->
                        </div>
                    </div>
                    <!-- /row -->
                </div>
            </div>

            <div id="reviews">
                @foreach ($restaurant['review'] as $review)
                    <div class="review_card">
                        <div class="row">
                            <div class="col-md-2 user_info">
                                <figure><img src="{{ $review['user']['profile_photo_path'] }}"
                                        alt="{{ $review['user']['name'] }}"></figure>
                                <h5>{{ $review['user']['name'] }}</h5>
                            </div>
                            <div class="col-md-10 review_content">
                                <div class="clearfix add_bottom_15">
                                    <span class="rating">{{ $review['average_rating'] }}<small>/5</small>
                                        <strong>{{ __('msg.rating_avg') }}</strong></span>
                                </div>
                                <h4>"{{ $review['title'] }}"</h4>
                                <p>{{ $review['review'] }}</p>
                                @if (auth()->guard('web')->check())
                                    <ul>
                                        <li><a onclick="submitReaction('like', {{ $review['id'] }})" type="button"><i
                                                    class="icon_like"></i><span>{{ $review['like_count'] }}
                                                    Useful</span></a></li>
                                        <li><a onclick="submitReaction('dislike', {{ $review['id'] }})"
                                                type="button"><i
                                                    class="icon_dislike"></i><span>{{ $review['dislike_count'] }}
                                                    N{{ __('msg.not_useful') }}</span></a></li>
                                        <li><button id="{{ $review['id'] }}" class="btn_1 review-reply"><i
                                                    class="arrow_back"></i> <span>{{ __('msg.reply') }}</span></button>
                                        </li>
                                    </ul>
                                @endif
                            </div>
                        </div>
                        <!-- /row -->
                        @foreach ($review['reviewReply'] as $reply)
                            <div class="row reply">
                                <div class="col-md-2 user_info">
                                    <figure><img src="{{ $reply['user']['profile_photo_path'] }}"
                                            alt="{{ $reply['user']['name'] }}"></figure>
                                </div>
                                <div class="col-md-10">
                                    <div class="review_content">
                                        <strong>{{ __('msg.rep_from') }} {{ $reply['user']['name'] }}</strong>
                                        <p>{{ $reply['reply'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <!-- /reviews -->
            @if (auth()->guard('web')->check())
                <div class="text-end"><button data-bs-toggle="modal" data-bs-target="#submitReviewModal"
                        class="btn_1">{{ __('msg.leave_review') }}</button></div>
            @else
                <div class="text-end"><span class="text-danger">{{ __('msg.review_submit') }}</span></div>
            @endif
        </div>
    </div>
</div>
@if (auth()->guard('web')->check())
    <!--- Leave Review Modal --->
    <div class="modal fade" style="z-index:999999;" id="submitReviewModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="card-title">
                        {{ __('msg.write_review') }} "{{ $restaurant->restaurantname }}"
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('leave.restaurant.review') }}" class="needs-validation"
                    novalidate>
                    @csrf
                    <input hidden name="restaurant_id" value="{{ $restaurant->id }}">
                    <div class="modal-body">
                        <div class="card">
                            <div class="card-body pt-1">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('msg.food_ql') }}:</label>
                                            <div class="d-flex food-rating">
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                            </div>
                                            <input name="food_rating" hidden required>
                                            <div class="invalid-feedback">
                                                {{ __('msg.add_f_rating') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('msg.location') }}:</label>
                                            <div class="d-flex location-rating">
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                            </div>
                                            <input name="location_rating" hidden required>
                                            <div class="invalid-feedback">
                                                {{ __('msg.add_l_rating') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('msg.location') }}:</label>
                                            <div class="d-flex service-rating">
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                            </div>
                                            <input name="service_rating" hidden required>
                                            <div class="invalid-feedback">
                                                {{ __('msg.add_s_rating') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label> {{ __('msg.price') }}:</label>
                                            <div class="d-flex price-rating">
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                                <i class="fa fa-star fs-3" aria-hidden="true"></i>
                                            </div>
                                            <input name="price_rating" hidden required>
                                            <div class="invalid-feedback">
                                                {{ __('msg.add_p_rating') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label> {{ __('msg.atitle_review') }}:</label>
                                    <input required class="form-control" name="title" type="text"
                                        placeholder="{{ __('msg.rev_txt1') }}">
                                </div>
                                <div class="form-group">
                                    <label> {{ __('msg.your_review') }}:</label>
                                    <textarea required class="form-control" name="review" style="height: 180px;"
                                        placeholder="{{ __('msg.rev_txt2') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('msg.close') }}</button>
                        <button type="submit" class="btn_1 btn-primary"> {{ __('msg.sub_review') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--- Leave Review Modal End --->
    <!--- Leave Review Reply Modal --->
    <div class="modal fade" style="z-index:999999;" id="replyReviewModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('leave.restaurant.review.reply') }}" class="needs-validation"
                    novalidate>
                    @csrf
                    <input hidden name="review_id" value="">
                    <div class="modal-body">
                        <div class="card">
                            <div class="card-title">
                                {{ __('msg.wr_reply') }}
                            </div>
                            <div class="card-body pt-1">
                                <div class="form-group">
                                    <label>{{ __('msg.ur_reply') }}:</label>
                                    <textarea required class="form-control" name="reply" style="height: 180px;"
                                        placeholder="{{ __('msg.rev_txt3') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('msg.close') }}</button>
                        <button type="submit" class="btn_1 btn-primary">{{ __('msg.reply') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--- Leave Review Reply Modal End --->
    @push('scripts')
        <script>
            $('.food-rating i').on('click', function() {
                $(this).parent('.food-rating').find('i').css('color', '#444444');
                $(this).prevAll('i').addBack().css('color', 'orange');
                $('input[name="food_rating"]').val($(this).prevAll('i').addBack().length);
            });
            $('.location-rating i').on('click', function() {
                $(this).parent('.food-rating').find('i').css('color', '#444444');
                $(this).prevAll('i').addBack().css('color', 'orange');
                $('input[name="location_rating"]').val($(this).prevAll('i').addBack().length);
            });
            $('.service-rating i').on('click', function() {
                $(this).parent('.food-rating').find('i').css('color', '#444444');
                $(this).prevAll('i').addBack().css('color', 'orange');
                $('input[name="service_rating"]').val($(this).prevAll('i').addBack().length);
            });
            $('.price-rating i').on('click', function() {
                $(this).parent('.food-rating').find('i').css('color', '#444444');
                $(this).prevAll('i').addBack().css('color', 'orange');
                $('input[name="price_rating"]').val($(this).prevAll('i').addBack().length);
            });
            $('.review-reply').on('click', function() {
                $('input[name="review_id"]').val($(this).attr('id'));
                $("#replyReviewModal").modal('show');
            });

            function submitReaction(reactionType, reviewId) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('restaurant.review.reaction') }}",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        reaction: reactionType,
                        review_id: reviewId,
                    },
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: data.message,
                        }).then((success) => {
                            if (success.isConfirmed) {
                                location.reload();
                            }
                        })
                    },
                    error: function(error) {
                        Swal.fire({
                            icon: 'error',
                            title: error.responseJSON.message,
                        })
                    }
                })
            }
        </script>
    @endpush
@endif
