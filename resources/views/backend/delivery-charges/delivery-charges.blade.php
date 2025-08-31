@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard / </a>
                    <a href="{{ route('admin.delivery.charges') }}">Delivery Charges / </a>
                    <a>{{ $restaurantDeliveryCharge->restaurant->restaurantname }} </a>
                </li>
            </ol>

            <div class="box_general padding_bottom d-flex justify-content-between">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>
                        Restaurant: {{ $restaurantDeliveryCharge->restaurant->restaurantname }}
                    </h2>
                </div>
                <div>
                    <button type="button" class="btn btn-primary"
                        onclick="window.location.href='{{ route('admin.delivery.charges') }}'">
                        Back
                    </button>
                </div>
            </div>
            <div class="card mt-5">
                <div class="card-header">
                    <i class="fa fa-table"></i> Delivery Distance Charges
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="deliveryChargesTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>From (KM)</th>
                                    <th>To (KM)</th>
                                    <th>Charges</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="deliveryChargesBody">
                                @php
                                    $i = 0;
                                @endphp
                                @foreach ($restaurantDeliveryChargeDistance as $charge)
                                    @php
                                        $i++;
                                    @endphp
                                    <tr id="row-{{ $charge->id }}">
                                        <td>{{ $i }}</td>
                                        <td>{{ $charge->from }}</td>
                                        <td>{{ $charge->to }}</td>
                                        <td>{{ $charge->charge }}</td>
                                        <td>
                                            <button class="btn btn-danger btn-sm delete-row" data-id="{{ $charge->id }}">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button id="addRow" class="btn btn-success">Add Row</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let rowCount = 0;

            // Add new row
            $('#addRow').click(function() {
                rowCount++;
                $('#addRow').hide();
                $('#deliveryChargesBody').append(`
                <tr id="new-row-${rowCount}">
                    <td></td>
                   <td><pre>From (KM)</pre><input type="text" name="from" class="form-control from-field" required></td>
                    <td><pre>To (KM)</pre><input type="text" name="to" class="form-control to-field" required></td>
                    <td><pre>Charge</pre><input type="text" name="charge" class="form-control charge-field" required></td>
                    <td> <button type="button" class="btn btn-success btn-sm submit-row" data-row="${rowCount}">Submit</button>
                        <button type="button" class="btn btn-danger btn-sm remove-row" data-row="${rowCount}">
                            <i class="fa fa-trash"></i> Remove
                        </button></td>
                </tr>
            `);
            });
            // End Add new row

            // Remove row
            $(document).on('click', '.remove-row', function() {
                let rowId = $(this).data('row');
                $(`#new-row-${rowId}`).remove();
                $('#addRow').show();
            });
            // End Remove row

            // Submit row
            $(document).on('click', '.submit-row', function() {
                let delivery_charges_restaurant_id = '{{ $restaurantDeliveryCharge->id }}';
                let rowId = $(this).data('row');
                let fromValue = $(`#new-row-${rowId} .from-field`).val();
                let toValue = $(`#new-row-${rowId} .to-field`).val();
                let chargeValue = $(`#new-row-${rowId} .charge-field`).val();

                // Validate input (only numeric/decimal values)
                if (!$.isNumeric(fromValue) || !$.isNumeric(toValue) || !$.isNumeric(chargeValue)) {
                    alert('Please enter valid numeric values for From, To, and Charges.');
                    return;
                }

                // AJAX request to store the data
                $.ajax({
                    url: '{{ route('admin.delivery.store.distance') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        delivery_charges_restaurant_id: delivery_charges_restaurant_id,
                        from: fromValue,
                        to: toValue,
                        charge: chargeValue,
                    },
                    success: function(response) {
                        window.location.href = response.redirect_url;
                    },
                    error: function() {
                        alert('Failed to submit the data.');
                    }
                });
            });
            // End Submit row
            // Delete existing row
            $(document).on('click', '.delete-row', function() {
                let rowId = $(this).data('id');
                let delivery_charges_restaurant_id = '{{ $restaurantDeliveryCharge->id }}';
                console.log(rowId);
                if (confirm('Are you sure you want to delete this row?')) {
                    $.ajax({
                        url: "{{ route('admin.delivery.delete.distance') }}",
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: rowId,
                            delivery_charges_restaurant_id: delivery_charges_restaurant_id,
                        },
                        success: function(response) {
                            $(`#row-${rowId}`).remove();
                            window.location.href = response.redirect_url;
                        },
                        error: function(response) {
                            alert('An error occurred while deleting the row.');
                        }
                    });
                }
            });
            // End Delete existing row

        });
    </script>
@endpush
