@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper">
        <div class="container-fluid">

            <ol class="breadcrumb mt-3">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard/Seller/</a>
                </li>
                <li class="breadcrumb-item active">Wallet</li>
            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2 border-0">
                    <h2> <i class="fa fa-fw fa-money"></i>
                        Wallet Details</h2>

                </div>
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Wallet Number</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $seller->name }}</td>
                            <td>{{ $seller->sellerWallet->wallet_number}}</td>
                            <td>{{ $seller->sellerWallet->balance}}</td>
                        </tr>
                    </tbody>

                </table>

                @if ($seller->sellerWallet->balance > 0)
                    @if ($hasPendingPayout)
                    <div class="d-flex justify-content-end ">
                    <div class=" alert alert-info" >
                        Payout request submitted. Please wait till admin confirmation
                      </div>
                    </div>
                    @else
                        <div class="my-2 d-flex justify-content-end">
                            <a class="btn btn-success btn-sm" id="payoutBtn">Pay Out</a>
                        </div>
           
            @endif
            @endif
        </div>
            <div class="box_general padding_bottom">
                <div class="header_box version_2 ms-2 mt-2 border-0 ">
                    <h2> &nbsp;<i class="fa  fa-money-bill-transfer"></i>
                        Transactions</h2>
                </div>
                <div>
                    <table class="table table-bordered" id="transactionsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="d-none">Id</th>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>Current Amount</th>
                                <th>Type</th>
                                <th>Mode</th>
                                <th>Credited By</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Bank Details Confirmation -->
    <div class="modal fade" id="bankDetailsModal" tabindex="-1" role="dialog" aria-labelledby="bankDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bankDetailsModalLabel">Confirm Bank Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if(empty($seller->sellerBank))
                        <div class="alert alert-danger">Bank details not found. Please update your bank details.</div>
                    @else

                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Bank Name</th>
                                <th>Account Number</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $seller->sellerBank->bank_name }}</td>
                                <td>{{ $seller->sellerBank->account_number }}</td>
                            </tr>
                            <tr class="text-center">
                                <td colspan="2"><strong>Confirm the transfer to the above bank account.</strong></td>
                            </tr>
                        </tbody>
                    </table>
                
                    @endif
                </div>
                <div class="modal-footer">
                    @if(empty($seller->sellerBank))
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    @else
                        <button type="button" class="btn btn-primary" id="confirmPayoutBtn">Confirm</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {

                $('#transactionsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    order: [
                        [0, 'desc']
                    ],
                    ajax: '{{ route('seller.wallet.transactions', $seller->sellerWallet->id) }}',
                    columns: [{
                            data: 'id',
                            name: 'id',
                            orderable: true,
                            visible: false
                        },
                        {
                            data: 'transaction_id',
                            name: 'transaction_id'
                        },
                        {
                            data: 'amount',
                            name: 'amount'
                        },
                        {
                            data: 'current_amount',
                            name: 'current_amount'
                        },
                        {
                            data: 'type',
                            name: 'type'
                        },
                        {
                            data: 'mode',
                            name: 'mode'
                        },
                        {
                            data: 'rider_name',
                            name: 'rider_name'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        }
                    ]
                });

                $('#payoutBtn').click(function() {
                    $('#bankDetailsModal').modal('show');
                });

                $('#confirmPayoutBtn').click(function() {
                    if ({{ empty($seller->sellerBank) ? 'true' : 'false' }}) {
                        alert('Bank details not found. Please update your bank details.');
                    } else {
                        window.location.href = '{{ route('seller.pay.out.request') }}';
                    }
                });
            });

        </script>
    @endpush
@endsection
