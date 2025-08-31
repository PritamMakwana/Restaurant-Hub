@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <div class="card">
                <div class="card-header">
                    Configurations
                </div>
                <div class="card-body">
                    @if (!checkAccess('admin.configurations.update'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                            consult with your administrator if you require access.</p>
                    @endif
                    <form class="needs-validation" novalidate method="POST"
                        action="{{ route('admin.configurations.update') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Guest Checkout:</label>
                            <select required name="guest_checkout" class="form-control">
                                <option selected disabled>Guest Checkout</option>
                                <option {{ getConfig('guest_checkout') == 'enable' ? 'selected' : '' }} value="enable">
                                    Enable</option>
                                <option {{ getConfig('guest_checkout') == 'disable' ? 'selected' : '' }} value="disable">
                                    Disable</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Operating Country:</label>
                            <select required name="operating_country" class="form-control">
                                <option selected disabled>Operating Country</option>
                                <option {{ getConfig('operating_country') == 'BE' ? 'selected' : '' }} value="BE">
                                    Belgium
                                </option>
                                <option {{ getConfig('operating_country') == 'CA' ? 'selected' : '' }} value="CA">
                                    Canada
                                </option>
                                <option {{ getConfig('operating_country') == 'KG' ? 'selected' : '' }} value="KG">
                                    Kyrgyzstan
                                </option>
                                <option {{ getConfig('operating_country') == 'FR' ? 'selected' : '' }} value="FR">
                                    France
                                </option>
                                <option {{ getConfig('operating_country') == 'NL' ? 'selected' : '' }} value="NL">
                                    Nederlands
                                </option>
                                <option {{ getConfig('operating_country') == 'NP' ? 'selected' : '' }} value="NP">
                                    Nepal
                                </option>
                                <option {{ getConfig('operating_country') == 'ES' ? 'selected' : '' }} value="ES">
                                    Spain
                                </option>
                                <option {{ getConfig('operating_country') == 'PT' ? 'selected' : '' }} value="PT">
                                    Portugal
                                </option>






                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nearby Restaurant Distance:</label>
                            <input required class="form-control" name="nearby_restaurant_distance" type="number"
                                value="{{ getConfig('nearby_restaurant_distance') }}"
                                placeholder="Nearby Restaurant Distance">
                        </div>
                        <div class="form-group">
                            <div>
                                <label class="form-label">Restaurant Payment:</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input {{ getConfig('restaurant_payment') == 'single_payment' ? 'checked' : '' }}
                                    class="form-check-input" type="radio" name="restaurant_payment" id="singlePayment"
                                    value="single_payment">
                                <label class="form-check-label" for="singlePayment">Single Payment</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input {{ getConfig('restaurant_payment') == 'mollie_connect' ? 'checked' : '' }}
                                    class="form-check-input" type="radio" name="restaurant_payment" id="mollieConnect"
                                    value="mollie_connect">
                                <label class="form-check-label" for="mollieConnect">Mollie Connect</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>

            <div class="card my-5">
                <div class="card-header">
                    Receipt Printer
                </div>
                <div class="card-body">
                    @if (!checkAccess('admin.configure.receipt.pinter'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                            consult with your administrator if you require access.</p>
                    @endif
                    <form class="needs-validation" novalidate method="POST"
                        action="{{ route('admin.configure.receipt.pinter') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Connector Type:</label>
                            <input required class="form-control" name="connector_type" type="text"
                                value="{{ getConfig('connector_type') }}" placeholder="Connector Type">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Connector Descriptor:</label>
                            <input required class="form-control" name="connector_descriptor" type="text"
                                value="{{ getConfig('connector_descriptor') }}" placeholder="Connector Descriptor">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Connector Port:</label>
                            <input required class="form-control" name="connector_port" type="text"
                                value="{{ getConfig('connector_port') }}" placeholder="Connector Port">
                        </div>

                        <div class="form-check form-switch my-3">
                            <input class="form-check-input" type="checkbox" id="receiptPrinted" name="receipt_printed"
                                {{ getConfig('receipt_printed') == 'yes' ? 'checked' : '' }}>
                            <label class="form-check-label" for="receiptPrinted">Receipt Printed</label>
                        </div>

                        <button type="submit" class="btn btn-primary position-relative" style="z-index:1">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
