@extends('frontend.main_master')
@section('content')
    <main>
        <br><br>
        <div class="container mt-5">
            <div class="row">
                @include('profile.layouts.sidebar')
                <div class="col-lg-8">
                    {{-- <div class="card-header">{{ auth()->user()->name }}'s Referral </div> --}}
                    <div class="body-content">
                        <div class="container">
                            <div>
                                @if ($commission_amount > 0)
                                    <button type="button" class="btn_1 purchase-gift-btn px-2" data-toggle="modal"
                                        data-target="#transferMoney"> Checkout Money</button>
                                    <br><br>
                                @endif
                                {{-- <!-- <div>Total Commission : {{ $commission_amount }}</div>
<div>Referral Count : {{ $referral_count }}</div>
<div>Referral Code : {{ $referral_code }}</div> -->
<!-- <div class="col-sm-4 mb-3">
<strong>Total Commission:</strong>
<div>{{ $commission_amount }}</div>
</div>
<div class="col-sm-4 mb-3">
<strong>Referral Count:</strong>
<div>{{ $referral_count }}</div>
</div>
 <div class="col-sm-4 mb-3">
<strong>Referral Code:</strong>
<div>{{ $referral_code }}</div>
</div>
</div>
</div> --> --}}
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="padding-right: 10px; border: 1px solid #dee2e6;">Referred TO</th>
                                                <th style="border: 1px solid #dee2e6;">Commission Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($userReferrals as $referral)
                                                <tr>
                                                    <td style="border: 1px solid #dee2e6;">{{ $referral->name }}</td>
                                                    <td style="border: 1px solid #dee2e6;">
                                                        {{ $referral->commission_amount }}</td>
                                                </tr>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    <div> <strong>Total Commission:</strong> : {{ $commission_amount }}</div>
                                    <div> <strong>Referral Count:</strong> : {{ $referral_count }}</div>
                                    <div> <strong>Referral Code:</strong> <span
                                            id="referralCode">{{ $referral_code }}</span>
                                        <button onclick="copyReferralCode()"
                                            class="btn_1 purchase-gift-btn px-2">Copy</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="transferMoney" style="margin-top:6%;z-index: 1000000;">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Checkout Money</h4>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="bankTransferForm" method="post">
                        <div class="form-group">
                            <label for="accountHolderName">Account Holder Name</label>
                            <input type="text" class="form-control" name="accountHolderName" id="accountHolderName"
                                required>
                            <span class="text-danger error-message" id="accountHolderName-error"></span>
                        </div>
                        <div class="form-group">
                            <label for="bankName">Bank Name</label>
                            <input type="text" class="form-control" name="bankName" id="bankName" required>
                            <span class="text-danger error-message" id="bankName-error"></span>
                        </div>
                        <div class="form-group">
                            <label for="accountNumber">Account Number</label>
                            <input type="text" class="form-control" name="accountNumber" id="accountNumber" required>
                            <span class="text-danger error-message" id="accountNumber-error"></span>
                        </div>
                        <div class="form-group">
                            <label for="amount">Amount</label>
                            <input type="text" class="form-control" name="amount" id="amount"
                                value="{{ $commission_amount }}" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn_1 purchase-gift-btn" id="submitTransfer">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).on('click', '#submitTransfer', function() {
            $('.error-message').text('');
            $.ajax({
                type: 'POST',
                url: "{{ route('save.transfer') }}",
                data: $('#bankTransferForm').serialize(),
                success: function(response) {
                    console.log(response);
                    $('#transferMoney').removeClass('show').css('display', 'none').modal('hide');
                    document.body.classList.remove('modal-open');
                    $('#bankTransferForm')[0].reset();

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            confirmButtonText: 'Okay'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message,
                            confirmButtonText: 'Try Again'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload();
                            }
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        for (let field in errors) {
                            $('#' + field + '-error').text(errors[field][0]);
                        }
                    } else {
                        console.error(xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while saving the transfer request. Please try again.',
                            confirmButtonText: 'Try Again'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload();
                            }
                        });
                    }
                }
            });
        });

        function copyReferralCode() {
            var referralCode = document.getElementById("referralCode");
            var tempInput = document.createElement("input");
            tempInput.value = referralCode.textContent;
            document.body.appendChild(tempInput);
            tempInput.select();
            tempInput.setSelectionRange(0, 99999);
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("Referral code copied to clipboard!");
        }

        function copyReferralCode() {
            var referralCode = document.getElementById("referralCode").textContent;

            // Create a temporary input element
            var tempInput = document.createElement("input");
            tempInput.value = referralCode;
            document.body.appendChild(tempInput);
            tempInput.select();
            tempInput.setSelectionRange(0, 99999);
            document.execCommand("copy");
            document.body.removeChild(tempInput);

            // Construct the referral link
            var referralLink = window.location.origin + '/signup/?referralcode=' + referralCode;

            // Create a temporary textarea element to copy the link
            var tempTextarea = document.createElement("textarea");
            tempTextarea.value = referralLink;
            document.body.appendChild(tempTextarea);
            tempTextarea.select();
            tempTextarea.setSelectionRange(0, 99999);
            document.execCommand("copy");
            document.body.removeChild(tempTextarea);

            // Alert the user
            alert("Referral code and link copied to clipboard:\n\nReferral code: " + referralCode + "\nReferral link: " +
                referralLink);
        }
    </script>
@endpush
