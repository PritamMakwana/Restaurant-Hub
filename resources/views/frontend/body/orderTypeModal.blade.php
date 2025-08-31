<!-- Order Type Modal -->
<div class="modal fade mt-5" id="orderTypeModal" tabindex="-1" aria-labelledby="orderTypeModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style=" background: transparent;">

            <div class="box_booking_2 style_2" style="height: 100%;">
                <div class="head">
                    <div class="title">
                        <h3>{{ __('msg.order_type') }}</h3>
                    </div>
                </div>
                <!-- /head -->
                <div class="main">
                    <div class="row opt_order">
                        <div class="col-6">
                            <label class="container_radio">{{ __('msg.delivery') }}</small>
                                <input onchange="optOrderType();" type="radio" value="is_delivery" name="opt_order"
                                    checked>
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="col-6">
                            <label class="container_radio">{{ __('msg.takeaway') }}</small>
                                <input onchange="optOrderType();" type="radio" value="is_takeaway" name="opt_order">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <div class="col-6">
                            <label>{{ __('msg.req_orderdate') }}</label>
                            <div class="input-group date" id="datepicker">
                                <input name="order_date" class="form-control"
                                    value="{{ Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>{{ __('msg.req_ordertime') }}</label>
                                <input @if (!$deliveryTimings) disabled @endif list="openingHours" required
                                    value="" placeholder="{{ __('msg.select_ordertime') }}" class="form-control"
                                    name="delivery_time">
                                @if ($deliveryTimings)
                                    <datalist id="openingHours">
                                        @foreach ($deliveryTimings as $deliveryTiming)
                                            <option value="{{ $deliveryTiming }}">
                                        @endforeach
                                    </datalist>
                                @else
                                    <span class="text-danger">{{ __('msg.close_message') }}</span>
                                @endif
                            </div>
                            @error('delivery_time')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{{ __('msg.order_notes') }}</label>
                        <textarea class="form-control" cols="30" rows="5" name="notes" placeholder="{{ __('msg.notes') }}"></textarea>
                    </div>
                </div>
                <div class="m-3 text-end">
                    <button type="button" class="btn_1" id="validateAndClose">{{ __('msg.add') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('validateAndClose').addEventListener('click', function() {

        const orderTime = document.querySelector('input[name="delivery_time"]').value;
        if (!orderTime) {
            alert("{{ __('msg.req_ordertime') }}");
            return;
        }
        $('#orderTypeModal').modal('hide');
    });
</script>
