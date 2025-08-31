@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-5">
        <div class="card">
            <div class="card-header">
                Referral Checkout
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>S.N.</th>
                                <th>User ID</th>
                                <th>Transfer Status</th>
                                <th>Account Holder Name</th>
                                <th>Bank Name</th>
                                <th>Account Number</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($referralTransfers as $checkout)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $checkout->user_id }}</td>
                                <td>{{ $checkout->transfer_status }}</td>
                                <td>{{ $checkout->account_holder_name }}</td>
                                <td>{{ $checkout->bank_name }}</td>
                                <td>{{ $checkout->account_number }}</td>
                                <td>{{ $checkout->amount }}</td>
                                <td>
                                    <button class="btn btn-primary editBtn" data-toggle="modal" data-target="#editModal"
                                        data-id="{{ $checkout->id }}"
                                        data-transfer-status="{{ $checkout->transfer_status }}">Edit</button>
                                    @haveaccess('admin.referral.delete')
                                    <a href="{{ route('admin.referral.delete', $checkout->id) }}"
                                        class="btn btn-danger">Delete</a>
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
<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Referral Transfer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @if (!checkAccess('admin.referral.update'))
            <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please consult
                with your administrator if you require access.</p>
            @endif
            <form id="editForm" action="{{ route('admin.referral.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <!-- Transfer Status Dropdown -->
                    <div class="form-group">
                        <label for="edit_transfer_status">Transfer Status</label>
                        <select class="form-control" id="edit_transfer_status" name="transfer_status">
                            <option value="requested">Requested</option>
                            <option value="transferred">Transferred</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
            $('#dataTable').DataTable();

            // Edit Modal
            $('.editBtn').on('click', function() {
                var id = $(this).data('id');
                var transferStatus = $(this).data('transfer-status');

                $('#edit_id').val(id);
                $('#edit_transfer_status').val(transferStatus);
            });
        });
</script>
@endpush