@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard / Payouts</a>
                </li>
            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i> Payout List</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                
                                <th>Seller Name</th>
                                <th>Bank Name</th>
                                <th>Account Number</th>
                                <th>Amount</th>
                                <th>Request Date</th>
                                <th>Accept/Reject Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $payout)
                                <tr>
                                    <td>{{ $payout->seller->name }}</td>
                                    <td>{{ $payout->seller->sellerBank->bank_name }}</td>
                                    <td>{{ $payout->seller->sellerBank->account_number }}</td>
                                    <td>{{ $payout->amount }}</td>
                                    <td>{{ date('Y-m-d', strtotime($payout->created_at)) }}</td>
                                    <td>
                                        @if ($payout->approved_date)
                                            {{ date('Y-m-d', strtotime($payout->approved_date)) }}
                                        @elseif ($payout->rejected_date)
                                            {{ date('Y-m-d', strtotime($payout->rejected_date)) }}
                                        @endif    
                                    </td>
                                    <td>
                                        @if ($payout->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif ($payout->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif ($payout->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($payout->status == 'pending')
                                        @haveaccess('admin.payouts.status.change')
                                            <a href="{{ route('admin.payouts.status.change', ['payout' => $payout->id, 'status' => 'approved']) }}" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to approve this payout?');">Approve</a>
                                        @endhaveaccess
                                        @haveaccess('admin.payouts.status.change')
                                            <a href="{{ route('admin.payouts.status.change', ['payout' => $payout->id, 'status' => 'rejected']) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this payout?');">Reject</a>
                                        @endhaveaccess
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
