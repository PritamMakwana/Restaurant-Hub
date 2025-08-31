@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard /Riders Commission Histories</a>
                </li>

            </ol>

            <div class="box_general padding_bottom d-flex justify-content-between">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>
                        Rider Commission Histories
                    </h2>
                </div>
            </div>
            <div class="card mt-5">
                <div class="card-header">
                    <i class="fa fa-table"></i> Rider Commission Histories
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Transaction Id</th>
                                    <th>Rider Id</th>
                                    {{-- <th>Order Id </th> --}}
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resturantRiderCommissionHistories as $resturantRiderCommissionHistorie)
                                    <tr>
                                        <td>{{ $resturantRiderCommissionHistorie['id'] }}</td>
                                        <td>{{ $resturantRiderCommissionHistorie['transaction_id'] }}

                                        <td>{{ $resturantRiderCommissionHistorie->rider->name }}</td>
                                        {{-- <td>{{ $resturantRiderCommissionHistorie['order_id'] }}</td> --}}
                                        <td>
                                            @php
                                                if ($resturantRiderCommissionHistorie->status == 'request_to_payout') {
                                                    echo "<span class='badge bg-info text-light'>Request to Payout<span>";
                                                } else {
                                                    echo "<span class='badge bg-success text-light'>Payout Accepted<span>";
                                                }
                                            @endphp
                                        </td>
                                        <td>{{ $resturantRiderCommissionHistorie['amount'] }}</td>
                                        <td>
                                            @if ($resturantRiderCommissionHistorie->status == 'request_to_payout')
                                                <button type="button" class="btn btn-info editbtn" data-toggle="modal"
                                                    data-target="#edit-commission-histories"
                                                    value="{{ $resturantRiderCommissionHistorie['id'] }}">
                                                    <i class="fa fa-pencil"></i></button>
                                            @else
                                                <button class="btn btn-success" disabled><i
                                                        class="fa fa-check"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Edit Restaurant Commission Histories --}}
    <div class="modal fade @if ($errors->has('transaction_id')) show @endif" id="edit-commission-histories" tabindex="-1"
        aria-labelledby="edit-commission-histories" aria-hidden="true"
        @if ($errors->has('transaction_id') || $errors->has('restaurant_amount_edit')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-commission-histories">Add Histories Id</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('edit-commission-histories')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if (!checkAccess('admin.riders.commission.histories.update'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult with your administrator if you require access.</p>
                @endif
                <form action="{{ route('admin.riders.commission.histories.update') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="rider_commissions_histories_id"
                            value="{{ old('id') }}" />

                        <div class="mb-3">
                            <label class="form-label">Transaction Id *</label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control"
                                value="{{ old('transaction_id') }}">
                            @error('transaction_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('edit-commission-histories')">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- End Edit Restaurant Commission Histories --}}
@endsection



@push('scripts')
    <script>
        // edit 
        $(document).on('click', '.editbtn', function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: "GET",
                url: "{{ route('admin.riders.commission.histories.edit', ':id') }}".replace(':id', id),
                success: function(response) {
                    // console.log(response);
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#edit-commission-histories').modal('hide');
                    } else {
                        $('#rider_commissions_histories_id').val(response
                            .resturantRiderCommissionHistories
                            .id);
                        $('#transaction_id').val(response
                            .resturantRiderCommissionHistories
                            .transaction_id);
                    }
                }
            });
        });
        //end edit 
        // close model using id
        function closemodel(id) {
            var modal = document.getElementById(id);
            modal.style.display = "none";
        }
        //end  close model using id
    </script>
@endpush
