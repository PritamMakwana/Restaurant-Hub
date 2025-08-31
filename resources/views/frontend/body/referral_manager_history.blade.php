@extends('frontend.main_master')
@section('content')
    <main>
        <br><br>
        <div class="container mt-5">

            <div class="row">
                @include('profile.layouts.sidebar')
                <div class="col-lg-8">
                    <div>
                        <center>
                            <h5 class="my-2">Referral Commission Transfer History</h5>
                        </center>
                    </div>
                    {{-- <div class="card-header">{{ auth()->user()->name }}'s Referral </div> --}}
                    <div class="body-content">
                        <div class="container">
                            {{-- <h6>Referral Commission Transfer History</h6> --}}
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Account Holder Name</th>
                                            <th>Bank Name</th>
                                            <th>Account Number</th>
                                            <th>Amount</th>
                                            <th>Transfer Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($referrals as $referral)
                                            <tr>
                                                <td>{{ $referral->id }}</td>
                                                <td>{{ $referral->account_holder_name }}</td>
                                                <td>{{ $referral->bank_name }}</td>
                                                <td>{{ $referral->account_number }}</td>
                                                <td>{{ $referral->amount }}</td>
                                                <td>{{ ucfirst($referral->transfer_status) }}</td>
                                                <td>{{ $referral->created_at->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </main>
@endsection
