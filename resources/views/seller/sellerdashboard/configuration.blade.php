@extends('seller.seller_master')
@section('seller')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-5">
        <div class="card my-5">
            <div class="card-header">
                Receipt Printer
            </div>
            <div class="card-body">
                <form class="needs-validation" novalidate method="POST" action="{{ route('seller.configure.receipt.pinter') }}">
                    @csrf
                    <input type="hidden" value="{{$sellerId}}" name="seller_receipt_printer_id">
                    <div class="form-group">
                        <label class="form-label">Connector Type:</label>
                        <input required class="form-control" name="connector_type_{{$sellerId}}" type="text" value="{{ getConfig('connector_type_'.$sellerId) }}" placeholder="Connector Type">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Connector Descriptor:</label>
                        <input required class="form-control" name="connector_descriptor_{{$sellerId}}" type="text" value="{{ getConfig('connector_descriptor_'.$sellerId) }}" placeholder="Connector Descriptor">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Connector Port:</label>
                        <input required class="form-control" name="connector_port_{{$sellerId}}" type="text" value="{{ getConfig('connector_port_'.$sellerId) }}" placeholder="Connector Port">
                    </div>

                    <div class="form-check form-switch my-3">
                        <input class="form-check-input" type="checkbox" id="receiptPrinted" name="receipt_printed_{{$sellerId}}" {{ getConfig('receipt_printed_'.$sellerId) == 'yes' ? 'checked': ''}}>
                        <label class="form-check-label" for="receiptPrinted">Receipt Printed</label>
                      </div>
                    
                    <button type="submit" class="btn btn-primary position-relative" style="z-index:1">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection