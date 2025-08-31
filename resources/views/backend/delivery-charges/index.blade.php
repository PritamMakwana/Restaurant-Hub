@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard / Delivery Charges</a>
                </li>

            </ol>

            <div class="box_general padding_bottom d-flex justify-content-between">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>
                        Delivery Charges
                    </h2>
                </div>

                <div>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#restaurant-add-modal">
                        Add Restaurant
                    </button>
                </div>
            </div>
            <div class="card mt-5">
                <div class="card-header">
                    <i class="fa fa-table"></i> Delivery Charges
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Restaurant Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deliveryChargesRestaurants as $deliveryChargesRestaurant)
                                    <tr>
                                        <td>{{ $deliveryChargesRestaurant->id }}</td>
                                        <td>{{ $deliveryChargesRestaurant->restaurant->restaurantname ?? 'N/A' }}</td>

                                        <td>
                                            <!-- View Button -->
                                            <a href="{{ route('admin.delivery.charges.view', $deliveryChargesRestaurant->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fa fa-eye"></i> View
                                            </a>

                                            <!-- Delete Button -->
                                            <form
                                                action="{{ route('admin.delivery.charges.destroy', $deliveryChargesRestaurant->id) }}"
                                                method="POST" style="display: inline-block;"
                                                onsubmit="return confirm('Are you sure you want to delete this restaurant?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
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

    <!-- Add Restaurant Modal -->
    <div class="modal fade  @if ($errors->has('restaurant_id')) show @endif" id="restaurant-add-modal" tabindex="-1"
        aria-labelledby="restaurant-add-modal-label" aria-hidden="true"
        @if ($errors->has('restaurant_id')) style="display: block;" aria-modal="true" role="dialog" @endif>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="restaurant-add-modal-label">Add Restaurant</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closemodel('restaurant-add-modal')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.delivery.charges.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="restaurant_id">Select Restaurant</label>
                            <select name="restaurant_id" id="restaurant_id" class="form-control">
                                <option value="">Select a restaurant</option>
                                @foreach ($availableRestaurants as $restaurant)
                                    <option value="{{ $restaurant->id }}">{{ $restaurant->restaurantname }}</option>
                                @endforeach
                            </select>
                            @error('restaurant_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="closemodel('restaurant-add-modal')">Close</button>
                        <button type="submit" class="btn btn-primary">Add Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- Add Restaurant End --}}
@endsection



@push('scripts')
    <script>
        // close model using id
        function closemodel(id) {
            var modal = document.getElementById(id);
            modal.style.display = "none";
        }
        //end  close model using id
    </script>
@endpush
