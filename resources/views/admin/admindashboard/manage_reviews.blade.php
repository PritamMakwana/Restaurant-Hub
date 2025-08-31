@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-3">
        <!-- Icon Cards-->
        <div class="container">
            <div class="header_box">
                <h2 class="d-inline-block">Reviews List</h2>
            </div>
            <div class="list_general reviews">
                <ul>
                    @foreach($reviews as $review)
                    <li>
                        <span>{{ date('H:i A d-M-Y', strtotime($review['created_at'])) }}</span>
                        <span class="rating"><strong>Rate: {{ $review['rating'] }}</strong></span>
                        <figure><img src="{{ $review['user']['profile_photo_path'] }}" alt=""></figure>
                        <h4>{{ $review['title'] }} <small>by {{ $review['user']['name'] }}</small></h4>
                        <p>{{ $review['review'] }}</p>
                        <p>Status: <b>{{ ucwords($review['status']) }}</b></p>
                        @if($review['status'] != 'published')
                        <button onclick="setReviewStatus('review', 'published', {{ $review['id'] }})" class="btn_1"><i class="fa fa-fw fa-check"></i> Approve</button>
                        @else
                        <button onclick="setReviewStatus('review', 'rejected', {{ $review['id'] }})" style="background-color:red" class="btn_1"><i class="fa fa-fw fa-times"></i> Reject</button>
                        @endif
                        <br>
                        <h5 class="d-inline-block mt-2">Review Reply</h5>
                        <ul>
                            @foreach($review['reviewReply'] as $reply)
                            <li>
                                <span>{{ date('H:i A d-M-Y', strtotime($reply['created_at'])) }}</span>
                                <figure><img src="{{ $reply['user']['profile_photo_path'] }}" alt=""></figure>
                                <p>{{ $reply['reply'] }}</p>
                                <p>Status: {{ ucwords($reply['status']) }}</p>
                                @if($reply['status'] != 'published')
                                <button onclick="setReviewStatus('reply', 'published', {{ $reply['id'] }})" class="btn_1"><i class="fa fa-fw fa-check"></i> Approve</button>
                                @else
                                <button onclick="setReviewStatus('reply', 'rejected', {{ $reply['id'] }})" style="background-color:red" class="btn_1"><i class="fa fa-fw fa-times"></i> Reject</button>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    @endforeach
                </ul>
                <div class="mt-2">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
    function setReviewStatus(type, statusType, reviewId) {
        var title = (statusType == 'published') ? 'Approve Restaurant Review?' : 'Reject Restaurant Review?';
        Swal.fire({
            icon: 'question',
            title: title,
            showDenyButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.manage.restaurant.reviews.setstatus') }}",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        type: type,
                        status: statusType,
                        id: reviewId,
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
        })
    }
</script>
@endpush