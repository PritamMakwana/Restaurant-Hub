<!-- ADD COUPON MODAL -->
<div class="modal fade" id="addCouponModal" tabindex="-1" role="dialog" aria-labelledby="addCouponModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        @if (!checkAccess('admin.coupon.add'))
        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please consult with
            your administrator if you require access.</p>
        @endif
        <form method="POST" action="{{ route('admin.coupon.add') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCouponModalLabel">Add Coupon</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Coupon Restaurant:</label>
                        <select class="form-control" name="coupon_restaurant">
                            <option value="all">All</option>
                            @foreach($restaurants as $restaurant)
                            <option value="{{ $restaurant['id'] }}">{{ $restaurant['restaurantname'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Coupon Name:</label>
                        <input type="text" required name="coupon_name" class="form-control"
                            placeholder="Enter Coupon Name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Coupon Code:</label>
                        <input type="text" required name="coupon_code" class="form-control"
                            placeholder="Enter Coupon Code">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Coupon Description:</label>
                        <textarea required name="coupon_description" class="form-control"
                            placeholder="Enter Coupon Description"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Percent OFF:</label>
                        <input type="number" required name="percent_off" class="form-control"
                            placeholder="Enter Coupon Percent OFF">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Uses Limit:</label>
                        <input type="number" required name="uses_limit" class="form-control"
                            placeholder="Enter Coupon Uses Limit">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Coupon Status:</label>
                        <select class="form-control" name="coupon_status">
                            <option value="1">Active</option>
                            <option value="0">In-Active</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Valid Until:</label>
                        <input type="date" required name="coupon_validity" class="form-control"
                            placeholder="Enter Coupon Valid Until">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Coupon</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- ADD COUPON MODAL END -->