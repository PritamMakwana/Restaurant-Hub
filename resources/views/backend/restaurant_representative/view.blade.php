@extends('admin.admin_master')
<style>
    .custom-modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 33%;
        top: 5%;
        width: 40%;
        height: 60%;
        background-color: transparent;
        justify-content: center;
        align-items: center;
        transition: all 0.3s ease;
    }

    .modal-content {
        background-color: #fff;
        border-radius: 8px;
        width: 50%;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .close-modal {
        font-size: 1.5rem;
        cursor: pointer;
        background: none;
        border: none;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
    }

    .custom-modal.show {
        display: flex;
    }
</style>
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb mt-5">
                <li class="breadcru
                    mb-item">
                    <a href="{{ route('admin.restaurant.representative') }}">Dashboard / Restaurant Representatives Lists / Details</a>
                </li>
            </ol>
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Restaurant Representatives Details</h2>
                </div>
                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <div id="success_message"></div>
                <div class="col-12 mb-5">
                    <div class="card">
                        <div class="card-body">
                            <h5>Representative Details</h5>
                            <form>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label"><strong>Name</strong></label>
                                        <input type="text" id="name" class="form-control"
                                            value="{{ $representative->name }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label"><strong>Email</strong></label>
                                        <input type="email" id="email" class="form-control"
                                            value="{{ $representative->email }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="mobile_number" class="form-label"><strong>Mobile Number</strong></label>
                                        <input type="text" id="mobile_number" class="form-control"
                                            value="{{ $representative->mobile_number }}" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="bank_name" class="form-label"><strong>Bank Name</strong></label>
                                        <input type="text" id="bank_name" class="form-control"
                                            value="{{ $representative->bank_name }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="bank_account_number" class="form-label"><strong>Bank Account
                                                Number</strong></label>
                                        <input type="text" id="bank_account_number" class="form-control"
                                            value="{{ $representative->bank_account_number }}" readonly>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        @if ($representative->photo)
                                            <label for="bank_account_number"
                                                class="form-label"><strong>Photo</strong></label>
                                            <div class="mb-3 text-center">
                                                <img src="{{ asset('storage/' . $representative->photo) }}" alt="Photo"
                                                    class="img-fluid mb-3" style="height: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-5">
                    <div class="card">
                        <div class="card-body">
                            <h5>Commissions</h5>
                            @if ($representative->commissions->isEmpty())
                                <p>No commissions available.</p>
                            @else
                                <table class="table table-bordered" id="commissionsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Seller Name</th>
                                            <th>Seller Email</th>
                                            <th>Commission Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($representative->commissions as $key => $commission)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $commission->seller->name ?? 'N/A' }}</td>
                                                <td>{{ $commission->seller->email ?? 'N/A' }}</td>
                                                <td>{{ $commission->commission_amount }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-5">
                    <div class="card">
                        <div class="card-body">
                            <h5>Payout</h5>
                            @if ($payout->isEmpty())
                                <p>No Payout available.</p>
                            @else
                                <table class="table table-bordered" id="payoutTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Note</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payout as $key => $payout)
                                            @php

                                                $badgeClass = '';
                                                if ($payout->status === 'pending') {
                                                    $badgeClass = 'badge bg-warning text-dark';
                                                } elseif ($payout->status === 'approved') {
                                                    $badgeClass = 'badge bg-success';
                                                } elseif ($payout->status === 'disapproved') {
                                                    $badgeClass = 'badge bg-danger';
                                                }
                                            @endphp
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td><span class="{{ $badgeClass }}">{{ $payout->status }}</span></td>
                                                <td>{{ $payout->payout_amount ?? 'N/A' }}</td>
                                                <td>{{ $payout->note ?? '-' }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm open-modal"
                                                        data-id="{{ $payout->id }}" data-status="{{ $payout->status }}"
                                                        data-note="{{ $payout->note }}">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Custom Modal for Updating Status and Note -->
                <div id="updatePayoutModal" class="custom-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Update Payout</h5>
                            <button type="button" class="close-modal">&times;</button>
                        </div>
                        <form id="updatePayoutForm" method="POST"
                            action="{{ route('admin.restaurant.representative.update.payout') }}">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="payout_id" id="payout_id">

                                <!-- Status Dropdown -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="status" name="status" class="form-control">
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="disapproved">Disapproved</option>
                                    </select>
                                </div>

                                <!-- Note Textarea -->
                                <div class="mb-3">
                                    <label for="note" class="form-label">Note</label>
                                    <textarea class="form-control" id="note" name="note" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary close-modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css">
    <script>
        $(document).ready(function() {
            $('#commissionsTable').DataTable();
            $('#payoutTable').DataTable();
        });
        const updateModal = document.getElementById('updateModal');
        document.querySelectorAll('.open-modal').forEach(button => {
            button.addEventListener('click', function() {
                const payoutId = this.getAttribute('data-id');
                const status = this.getAttribute('data-status');
                const note = this.getAttribute('data-note');

                document.getElementById('payout_id').value = payoutId;
                document.getElementById('status').value = status;
                document.getElementById('note').value = note;

                document.getElementById('updatePayoutModal').classList.add('show');
            });
        });

        document.querySelectorAll('.close-modal').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('updatePayoutModal').classList.remove('show');
            });
        });

        document.getElementById('updatePayoutModal').addEventListener('click', function(event) {
            if (event.target === this) {
                this.classList.remove('show');
            }
        });
    </script>
@endpush
