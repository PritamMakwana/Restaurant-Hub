@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper">
        <div class="container-fluid">

            <ol class="breadcrumb mt-3">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard/ Seller</a>
                </li>
                <li class="breadcrumb-item active">Payouts</li>
            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2 border-0">
                    <h2> <i class="fa fa-fw fa-money"></i>
                        Payouts Details</h2>
                </div>
                  <div class="table-responsive">
                      
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Request Date</th>
                                <th>Approved/Rejected Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $payout)
                                <tr>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                  </div>
            </div>
        </div>
    </div>
@endsection
