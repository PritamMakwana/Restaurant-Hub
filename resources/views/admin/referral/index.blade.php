@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <div class="card">
                <div class="card-header">
                    Manage Referrals
                </div>
                <div class="card-body">
                    @if (!checkAccess('admin.referral.code.update'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                            consult with your administrator if you require access.</p>
                    @endif
                    <form class="needs-validation" novalidate method="POST"
                        action="{{ route('admin.referral.code.update') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Referral Code Prefix:</label>
                            <input required class="form-control" name="referral_code_prefix" type="text"
                                value="{{ $referral->referral_code_prefix }}" placeholder="Referral Code Prefix">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Commission Rate (%):</label>
                            <input required class="form-control" name="commission_rate" type="text"
                                value="{{ $referral->commission_rate }}" placeholder="Commission Rate (%)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Commission Type:</label>
                            <select required class="form-control" name="commission_type">
                                <option value="">Select Commission Type</option>
                                <option value="flat" {{ $referral->commission_type == 'flat' ? 'selected' : '' }}>Flat
                                </option>
                                <option value="percentage"
                                    {{ $referral->commission_type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Commission Value:</label>
                            <input required class="form-control" name="commission_value" type="number" step="0.01"
                                value="{{ $referral->commission_value }}" placeholder="Commission Value">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
