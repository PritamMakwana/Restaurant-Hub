@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper">
        <div class="container-fluid ">

            <ol class="breadcrumb mt-5">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard/Seller/</a>
                </li>
                <li class="breadcrumb-item active">Bank</li>
            </ol>

            <div class="box_general padding_bottom">
                <div class="header_box version_2 border-0">
                    <h2> <i class="fa fa-fw fa-bank"></i>
                        Bank Details</h2>
                </div>


            </div>
            <div class="box_general padding_bottom">
                <form action="{{ route('seller.bank.create.update') }}" class="d-block" method="post">
                    @csrf
                      <div class="row">
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank-name">Bank Name</label>
                                <input id="bank-name" type="text" class="form-control" name="bank_name" placeholder="Bank Name" value="{{$sellerBank->bank_name ?? ''}}">
                                @if ($errors->has('bank_name'))
                                <span class="text-danger">{{ $errors->first('bank_name') }}</span>
                            @endif
                            </div>
                         </div>
                         <div class="col-md-6">

                            <div class="form-group">
                                <label for="account-number">Account Number</label>
                                <input id="account-number" type="text" class="form-control" name="account_number"
                                    placeholder="Account Number" value="{{$sellerBank->account_number ?? ''}}">
                                    @if ($errors->has('account_number'))
                                    <span class="text-danger">{{ $errors->first('account_number') }}</span>
                                @endif
                            </div>
                         </div>
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirm-account-number">Confirm Account Number</label>
                                <input id="confirm-account-number" type="text" class="form-control" name="confirm_account_number"
                                    placeholder="Confirm Account Number">
                                    @if ($errors->has('confirm_account_number'))
                                    <span class="text-danger">{{ $errors->first('confirm_account_number') }}</span>
                                @endif
                            </div>
                         </div>

                      </div>

                    <div class="text-right">
                        @if(empty($sellerBank))
                        <button type="submit" class="btn btn-primary">Create</button>
                        @else
                        <button type="submit" class="btn btn-primary">Update</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
