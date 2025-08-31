@extends('restaurant_representatives.master')

@section('restaurant-representatives')
    <br>
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card dashboard text-white bg-primary o-hidden h-100">
                        <div class="card-body">
                            <div class="card-body-icon">
                                <i class="fa fa-fw fa-envelope-open"></i>
                            </div>
                            <div class="mr-5">
                                <h5>Total Commission </h5>
                                <h5>{{ $totalCommission }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card dashboard text-white bg-warning o-hidden h-100">
                        <div class="card-body">
                            <div class="card-body-icon">
                                <i class="fa fa-fw fa-star"></i>
                            </div>
                            <div class="mr-5">
                                <h5>Restaurant Representatives</h5>
                                <h5>{{ $restaurantRepresentatives }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="card dashboard text-white bg-success o-hidden h-100">
                        <div class="card-body">
                            <div class="card-body-icon">
                                <i class="fa fa-fw fa-calendar-check-o"></i>
                            </div>
                            <div class="mr-5">
                                <h5>Payout</h5>
                                <h5>{{ $restaurantRepresentativesPayout }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- add Modal --}}
            <div class="modal fade show" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="addPayoutForm">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="addModalLabel">Add Payout</h5>
                            </div>
                            <div class="modal-body">
                                <ul id="update_msgList" class="list-unstyled text-danger"></ul>
                                <div class="form-group mb-3">
                                    <label for="payout_amount">Payout Amount</label>
                                    <input type="number" name="payout_amount" id="payout_amount" class="form-control"
                                        placeholder="Enter payout amount" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                    onclick="addModelClose();">Close</button>
                                <button type="submit" class="btn btn-primary">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- end add Modal --}}

            <button type="button" class="btn btn-primary mb-3" onclick="addModelOpen()">
                Add Payout
            </button>

            <div id="success_message"></div>
            <div class="container mt-5">
                <table id="restaurant-representatives-payout" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#restaurant-representatives-payout').DataTable();

            fetchPayouts();

            // Fetch payout data and populate DataTable
            function fetchPayouts() {
                $.ajax({
                    type: "GET",
                    url: "{{ route('restaurant-representatives.fetchPayout') }}",
                    dataType: "json",
                    success: function(response) {
                        $('#tbody').empty();
                        table.clear().destroy();

                        $.each(response.restaurantRepresentativesPayout, function(key, item) {
                            let badgeClass = '';
                            if (item.status === 'pending') {
                                badgeClass = 'badge bg-warning text-dark';
                            } else if (item.status === 'approved') {
                                badgeClass = 'badge bg-success';
                            } else if (item.status === 'disapproved') {
                                badgeClass = 'badge bg-danger';
                            }
                            let note = item.note != null ? item.note : '-';
                            $('#tbody').append('<tr>\
                                                <td>' + (key + 1) + '</td>\
                                                <td><span class="' + badgeClass + '">' + item.status + '</span></td>\
                                                <td>' + item.payout_amount + '</td>\
                                                 <td>' + note + '</td>\
                                            </tr>');
                        });

                        table = $('#restaurant-representatives-payout').DataTable();
                    },
                });
            }

            // Handle Add Payout form submission
            $('#addPayoutForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    type: "POST",
                    url: "{{ route('restaurant-representatives.storePayout') }}",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#success_message').addClass('alert alert-success');
                            $('#success_message').text(response.message);
                            $('#addModal').modal('hide');
                            $('#addPayoutForm')[0].reset();
                            fetchPayouts();
                            addModelClose()
                        } else if (response.status === 'error') {
                            $('#success_message').addClass('alert alert-success');
                            $('#success_message').text(response.message);
                            $('#update_msgList').html('');
                            $.each(response.errors, function(key, error) {
                                $('#update_msgList').append('<li>' + error + '</li>');
                            });
                        }
                    },
                });
            });
        });

        // Close Modal Function
        function addModelClose() {
            $('#addModal').css('display', 'none');
        }

        function addModelOpen() {
            $('#addModal').css('display', 'block');
        }
    </script>
@endpush
