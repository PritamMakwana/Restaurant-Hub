@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <div class="card my-5">
                <div class="card-header">
                    Restaurant Representatives Commissions
                </div>
                <div class="card-body">
                    <form class="needs-validation" novalidate method="POST"
                        action="{{ route('admin.restaurant.representative.setting.save') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Restaurant Representatives Commissions Amount</label>
                            <input required class="form-control" name="commission_amount" type="number"
                                value="{{ $configuration->value ?? ' '}}">
                        </div>
                        <button type="submit" class="btn btn-primary position-relative" style="z-index:1">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
