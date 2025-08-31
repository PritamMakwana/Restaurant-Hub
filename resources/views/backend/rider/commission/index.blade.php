@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard / Riders</a>
                </li>

            </ol>

            <div class="box_general padding_bottom d-flex justify-content-between">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>
                        Rider Commission
                    </h2>
                </div>
                <div>
                    <button type="button" class="btn btn-primary" data-toggle="modal"
                        data-target="#add-distance-commission-basis">
                        Add Distance Commission Basis
                    </button>
                    <button type="button" class="btn btn-primary" data-toggle="modal"
                        data-target="#add-restaurant-commission-basis">
                        Add Restaurant Commission Basis
                    </button>
                </div>
            </div>
            <div class="card mt-5">
                <div class="card-header">
                    <i class="fa fa-table"></i> Rider Commission
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Basis</th>
                                    <th>Restaurant Name</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Type Commission</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resturantRiderCommissions as $resturantRiderCommission)
                                    <tr>
                                        <td>{{ $resturantRiderCommission['id'] }}</td>
                                        <td>{{ ucfirst($resturantRiderCommission['basis_of_type']) }}</td>
                                        <td>
                                            @if ($resturantRiderCommission['restaurant_id'])
                                                @php
                                                    $restaurant_ids = explode(',',$resturantRiderCommission['restaurant_id']);
                                                @endphp
                                                @foreach ($restaurant_ids as $index => $restaurant_id)
                                                    @php
                                                        $rs = App\Models\Restaurant::where(
                                                            'id',
                                                            $restaurant_id,
                                                        )->first();
                                                    @endphp
                                                    <p style="margin: 0px;"> {{ $index + 1 }} - {{ $rs->restaurantname }}
                                                    </p>
                                                @endforeach
                                            @else
                                                <p style="margin: 0px;">
                                                </p>
                                            @endif
                                        </td>
                                        <td>{{ $resturantRiderCommission['from'] }}</td>
                                        <td>{{ $resturantRiderCommission['to'] }}</td>
                                        <td>{{ ucfirst($resturantRiderCommission['commission_type']) }}</td>
                                        <td>{{ $resturantRiderCommission['amount'] }}</td>
                                        <td>
                                            @haveaccess('admin.riders.commission.edit')
                                                @if ($resturantRiderCommission['basis_of_type'] == 'restaurant')
                                                    <button type="button" class="btn btn-primary editbtn_restaurant"
                                                        data-toggle="modal" data-target="#edit-restaurant-commission"
                                                        value="{{ $resturantRiderCommission['id'] }}">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-primary editbtn_distance"
                                                        data-toggle="modal" data-target="#edit-distance-commission"
                                                        value="{{ $resturantRiderCommission['id'] }}">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                @endif
                                            @endhaveaccess
                                            @haveaccess('admin.riders.commission.destroy')
                                                <button type="button" class="btn btn-danger"
                                                    data-id="{{ $resturantRiderCommission['id'] }}"
                                                    data-url="{{ route('admin.riders.commission.destroy', $resturantRiderCommission['id']) }}"
                                                    data-toggle="modal" data-target="#confirmation-modal">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @endhaveaccess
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
    {{-- Add Rider Commission --}}
    {{-- 1.Add Restaurant Commission Basis --}}
    <div class="modal fade @if ($errors->has('restaurant_id') || $errors->has('restaurant_amount')) show @endif" id="add-restaurant-commission-basis"
        tabindex="-1" aria-labelledby="add-restaurant-commission-basis" aria-hidden="true"
        @if ($errors->has('restaurant_id') || $errors->has('restaurant_amount')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add-restaurant-commission-basis">Add Restaurant Commission Basis</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('add-restaurant-commission-basis')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if (!checkAccess('admin.riders.commission.store'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult with your administrator if you require access.</p>
                @endif
                <form action="{{ route('admin.riders.commission.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="basis" value="restaurant" />

                        <div class="mb-3">
                            <label for="restaurant_id" class="form-label">Restaurants *</label>
                            <select class="form-select" name="restaurant_id[]" multiple>
                                <option disabled>Open this select menu</option>
                                @foreach ($resturants as $restaurant)
                                    <option value="{{ $restaurant['id'] }}">{{ $restaurant['restaurantname'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('restaurant_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="commission_type" class="form-label">Commission Type *</label>
                            <select class="form-control" name="commission_type" required>
                                <option value="flat" {{ old('commission_type') == 'flat' ? 'selected' : '' }} selected>Flat</option>
                                <option value="percentage" {{ old('commission_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            </select>
                            @error('commission_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Commission Amount *</label>
                            <input type="text" name="restaurant_amount" class="form-control"
                                value="{{ old('restaurant_amount') }}">
                            @error('restaurant_amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('add-restaurant-commission-basis')">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- End Add Restaurant Commission Basis --}}
    {{-- 2.Add Distance Commission Basis --}}
    <div class="modal fade @if ($errors->has('from') || $errors->has('to') || $errors->has('distance_amount')) show @endif" id="add-distance-commission-basis" tabindex="-1"
        aria-labelledby="add-distance-commission-basis" aria-hidden="true"
        @if ($errors->has('from') || $errors->has('to') || $errors->has('distance_amount')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add-distance-commission-basis">Add Distance Commission Basis</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('add-distance-commission-basis')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if (!checkAccess('admin.riders.commission.store'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult with your administrator if you require access.</p>
                @endif
                <form action="{{ route('admin.riders.commission.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="basis" value="distance" />

                        <div class="mb-3">
                            <label class="form-label">From *</label>
                            <input type="text" name="from" class="form-control" value="{{ old('from') }}">
                            @error('from')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">To *</label>
                            <input type="text" name="to" class="form-control" value="{{ old('to') }}">
                            @error('to')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Commission Amount *</label>
                            <input type="number" name="distance_amount" class="form-control"
                                value="{{ old('distance_amount') }}">
                            @error('distance_amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('add-distance-commission-basis')">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Add Distance Commission Basis --}}
    {{-- End Add Rider Commission --}}

    {{-- Edit  --}}
    {{-- 1.Edit Restaurant Commission Basis --}}
    <div class="modal fade @if ($errors->has('restaurant_id_edit') || $errors->has('restaurant_amount_edit')) show @endif" id="edit-restaurant-commission" tabindex="-1"
        aria-labelledby="edit-restaurant-commission" aria-hidden="true"
        @if ($errors->has('restaurant_id_edit') || $errors->has('restaurant_amount_edit')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-restaurant-commission">Edit Restaurant Commission Basis</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('edit-restaurant-commission')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if (!checkAccess('admin.riders.commission.update'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult with your administrator if you require access.</p>
                @endif
                <form action="{{ route('admin.riders.commission.update') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="resturant_rider_commissions_id_edit"
                            value="{{ old('id') }}" />
                        <input type="hidden" name="basis_edit" value="restaurant" />

                        <div class="mb-3">
                            <label for="restaurant_id_edit" class="form-label">Restaurants *</label>
                            <select class="form-select" id="restaurant_id_edit" name="restaurant_id_edit[]" multiple>
                                <option disabled>Open this select menu</option>
                                @foreach ($resturants as $restaurant)
                                    <option value="{{ $restaurant['id'] }}">{{ $restaurant['restaurantname'] }}</option>
                                @endforeach
                            </select>

                            @error('restaurant_id_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        
                        <div class="mb-3">
                            <label for="restaurant_commission_type_edit" class="form-label">Commission Type *</label>
                            <select class="form-control" name="restaurant_commission_type_edit" id="restaurant_commission_type_edit" required>
                                <option value="flat">Flat</option>
                                <option value="percentage">Percentage</option>
                            </select>
                            @error('restaurant_commission_type_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Commission Amount *</label>
                            <input type="text" name="restaurant_amount_edit" id="restaurant_amount_edit"
                                class="form-control" value="{{ old('restaurant_amount_edit') }}">
                            @error('restaurant_amount_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('edit-restaurant-commission')">Close</button>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- End 1.Edit Restaurant Commission Basis --}}

    {{-- 2.Edit Distance Commission Basis --}}
    <div class="modal fade  @if ($errors->has('from_edit') || $errors->has('to_edit') || $errors->has('distance_amount_edit')) show @endif" id="edit-distance-commission" tabindex="-1"
        aria-labelledby="edit-distance-commission" aria-hidden="true"
        @if ($errors->has('from_edit') || $errors->has('to_edit') || $errors->has('distance_amount_edit')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-distance-commission">Edit Distance Commission Basis</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('edit-distance-commission')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @if (!checkAccess('admin.riders.commission.update'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult with your administrator if you require access.</p>
                @endif
                <form action="{{ route('admin.riders.commission.update') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="distance_rider_commissions_id_edit"
                            value="{{ old('id') }}" />
                        <input type="hidden" name="basis_edit" value="distance" />

                        <div class="mb-3">
                            <label class="form-label">From *</label>
                            <input type="text" name="from_edit" value="{{ old('from_edit') }}" class="form-control"
                                id="from_edit">
                            @error('from_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">To *</label>
                            <input type="text" name="to_edit" class="form-control" value="{{ old('to_edit') }}"
                                id="to_edit">
                            @error('to_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Commission Amount *</label>
                            <input type="number" name="distance_amount_edit" value="{{ old('distance_amount_edit') }}"
                                class="form-control" id="distance_amount_edit">
                            @error('distance_amount_edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('edit-distance-commission')">Close</button>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- 2.Edit Distance Commission Basis --}}


    {{-- Edit  --}}
    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="confirmation-modal" tabindex="-1" aria-labelledby="confirmation-modal-label"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmation-modal-label">Confirm Deletion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('confirmation-modal')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this record?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        onclick="closemodel('confirmation-modal')">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirm-delete">Delete</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Delete Confirmation Modal --}}
@endsection



@push('scripts')
    <script>
        // edit restaurant
        $(document).on('click', '.editbtn_restaurant', function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: "GET",
                url: "{{ route('admin.riders.commission.edit', ':id') }}".replace(':id', id),
                success: function(response) {
                    console.log(response);
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#edit-restaurant-commission').modal('hide');
                    } else {
                        $('#restaurant_id_edit').val(response.resturantRiderCommissions.restaurant_id
                            .split(','));
                        $('#restaurant_amount_edit').val(response.resturantRiderCommissions.amount);
                        $('#restaurant_commission_type_edit').val(response.resturantRiderCommissions.commission_type);
                        $('#resturant_rider_commissions_id_edit').val(response.resturantRiderCommissions
                            .id);
                    }
                }
            });
        });
        //end edit restaurant
        // edit distance
        $(document).on('click', '.editbtn_distance', function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: "GET",
                url: "{{ route('admin.riders.commission.edit', ':id') }}".replace(':id', id),
                success: function(response) {
                    // console.log(response);
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#edit-distance-commission').modal('hide');
                    } else {

                        $('#distance_rider_commissions_id_edit').val(response.resturantRiderCommissions
                            .id);
                        $('#from_edit').val(response.resturantRiderCommissions.from);
                        $('#to_edit').val(response.resturantRiderCommissions.to);
                        $('#distance_amount_edit').val(response.resturantRiderCommissions.amount);
                    }
                }
            });
        });
        // end edit distance

        // delete confirmation model
        document.addEventListener('DOMContentLoaded', function() {
            var deleteButton = document.getElementById('confirm-delete');
            var currentDeleteUrl = '';

            document.querySelectorAll('button[data-url]').forEach(function(button) {
                button.addEventListener('click', function() {
                    currentDeleteUrl = this.getAttribute('data-url');
                });
            });

            deleteButton.addEventListener('click', function() {
                window.location.href = currentDeleteUrl;
            });
        });
        //end delete confirmation model


        // close model using id
        function closemodel(id) {
            var modal = document.getElementById(id);
            modal.style.display = "none";
        }
        //end  close model using id
    </script>
@endpush
