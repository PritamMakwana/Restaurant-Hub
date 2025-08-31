@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / Rider/ Wallet</a>
                </li>
            </ol>
            <div class="box_general padding_bottom">
                <div class="header_box version_2 border-0 d-flex justify-content-between align-items-center">
                    <h2> <i class="fa fa-fw fa-money"></i>
                    Wallet Details</h2>
                    <a href="{{route('admin.riders.wallet')}}" class="btn btn-secondary btn-sm">Back</a>
                </div>
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{$rider->name}}</td>
                            <td>{{$rider->email}}</td>
                            <td>{{$rider->phone}}</td>
                            <td>{{$rider->balance}}</td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div class="card">
                <div class="header_box version_2 ms-2 mt-2 border-0 ">
                    <h2> &nbsp;<i class="fa  fa-money-bill-transfer"></i>
                        Transactions</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" id="transactionsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="d-none">Id</th>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>Current Amount</th>
                                <th>Screenshot</th>
                                <th>Type</th>
                                <th>Mode</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>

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
                order: [[0, 'desc']],
                ajax: '{{ route('admin.rider.wallet.transactions', $rider->id) }}',
                columns: [
                    {data: 'id', name: 'id', orderable:true, visible: false},
                    { data: 'transaction_id', name: 'transaction_id' },
                    { data: 'amount', name: 'amount' },
                    { data: 'current_amount', name: 'current_amount' },
                    { data: 'screenshot', name: 'screenshot' },
                    { data: 'type', name: 'type' },
                    { data: 'mode', name: 'mode' },
                    { data: 'status', name: 'status' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
            $(document).on('click', '.status-change', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var status = $(this).data('status');

            var confirmationMessage = status === 'approved' 
                ? 'Are you sure you want to approve this transaction?' 
                : 'Are you sure you want to reject this transaction?';

            if (confirm(confirmationMessage)) {
                window.location.href = url;
            }
        });
          
        });
    </script>
    @endpush
    @endsection