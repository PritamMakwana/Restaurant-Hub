@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / Mollie</a>
                </li>

            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>
                        Mollie List</h2>
                </div>
            </div>

            <div class="card-header">
                <i class="fa fa-table"></i>Mollie Table
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Restaurant Name</th>
                                <th>Owner Name</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($restaurants as $restaurant)
                                <tr>
                                    <td>{{ $restaurant->restaurantname }}</td>
                                    <td>{{ $restaurant->ownername }}</td>
                                    <td class="pl-5 d-flex justify-content-around">
                                        <div>
                                            <input {{ $restaurant->mollie_connection == 'single_payment' ? 'checked' : '' }}
                                                class="form-check-input" type="radio"
                                                name="restaurant_payment{{ $restaurant->id }}" id="singlePayment"
                                                value="single_payment" data-id="{{ $restaurant->id }}">
                                            <label class="form-check-label" for="singlePayment">Single Payment</label>
                                        </div>


                                        <div><input
                                                {{ $restaurant->mollie_connection == 'mollie_connect' ? 'checked' : '' }}
                                                class="form-check-input" type="radio"
                                                name="restaurant_payment{{ $restaurant->id }}" id="mollieConnect"
                                                value="mollie_connect" data-id="{{ $restaurant->id }}">
                                            <label class="form-check-label" for="mollieConnect">Mollie Connect</label>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    $('input[name^="restaurant_payment"]').change(function() {
                        var selectedValue = $(this).val();
                        var restaurantId = $(this).data('id');

                        $.ajax({
                            type: 'POST',
                            url: '{{ route('updat.mollie.connection') }}',
                            data: {
                                _token: '{{ csrf_token() }}',
                                restaurantId: restaurantId,
                                mollieConnection: selectedValue
                            },
                            success: function(response) {

                            },
                            error: function(error) {
                                console.error('Error updating mollie connection');
                            }
                        });
                    });
                });
            </script>
        @endpush
    @endsection
