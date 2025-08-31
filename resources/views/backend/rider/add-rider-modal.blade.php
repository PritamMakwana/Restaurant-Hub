<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Rider</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('become.rider.register') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <div class="main ">
                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <label class="info-title" for="name">Enter your Full Name<span>*</span></label>
                                <input type="text" class="form-control" name="name" id="name" required>

                                @error('name')
                                    <span class="text-danger" role="alert">
                                        <strong> {{ $message }} </strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-4 col-md-6">
                                <label for="commission_type">Commission Type<span>*</span></label>
                                <select name="commission_type" class="form-control" id="commission_type" required>
                                    <option value="restaurant">Restaurant</option>
                                    <option value="distance">Distance</option>
                                </select>

                                @error('commission_type')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-4 col-md-6">
                                <label>Email<span>*</span></label>
                                <input type="email" class="form-control" name="email" id="email" required>

                                @error('email')
                                    <span class="text-danger" role="alert">
                                        <strong> {{ $message }} </strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4 col-md-6">
                                <label>Phone Number</label>
                                <input type="text" class="form-control" name="phone" id="phone">

                                @error('phone')
                                    <span class="text-danger" role="alert">
                                        <strong> {{ $message }} </strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-4 col-md-6">
                                <label>Address<span></span></label>
                                <input type="text" class="form-control" name="address" id="address">

                                @error('address_register')
                                    <span class="text-danger" role="alert">
                                        <strong> {{ $message }} </strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">

                            </div>
                        </div>
                        <div class="row add_bottom_15">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label>Upload License<span></span></label>
                                    <input type="file" class="form-control" name="license" id="license">

                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label>Restaurant(Multiple)<span></span></label>
                                    <select name="restaurant_id[]" class="form-select restaurant_select"
                                        aria-label="multiple select example" id="restaurant" multiple>
                                        @foreach ($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}">
                                                {{ $restaurant->restaurantname }} ({{ $restaurant->address }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
