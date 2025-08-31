@push('scripts')
<script>
    var editCouponUrl = "{{ route('admin.coupon.edit', ':id') }}";
    var updateCouponUrl = "{{ route('admin.coupon.update', ':id') }}";
    var deleteCouponUrl = "{{ route('admin.coupon.delete', ':id') }}";
    $('.coupon-edit').click(function() {
        var couponId = $(this).data('coupon-id');
        var url = editCouponUrl.replace(':id', couponId);
        $.ajax({
            type: 'GET',
            url: url,
            success: function(data) {
                var modal = $('#editCouponModal');
                var couponData = data.data;
                updateCouponEndpoint = updateCouponUrl.replace(':id', couponData.id);
                modal.find('form').attr('action', updateCouponEndpoint);
                modal.find('select[name="coupon_restaurant"]').val(couponData.coupon_restaurant);
                modal.find('input[name="coupon_name"]').val(couponData.coupon_name);
                modal.find('input[name="coupon_code"]').val(couponData.coupon_code);
                modal.find('textarea[name="coupon_description"]').val(couponData.coupon_description);
                modal.find('input[name="percent_off"]').val(couponData.percent_off);
                modal.find('input[name="uses_limit"]').val(couponData.uses_limit);
                modal.find('input[name="total_uses"]').val(couponData.total_uses);
                modal.find('select[name="coupon_status"]').val(couponData.coupon_status);
                modal.find('input[name="coupon_validity"]').val(couponData.coupon_validity);
                modal.modal('show');
            },
            error: function(error) {
                Swal.fire({
                    icon: 'success',
                    title: error.responseJSON.message,
                })
            }
        })
    })
    $('.coupon-delete').click(function() {
        Swal.fire({
            title: 'Do you want to Delete this Coupon?',
            showCancelButton: true,
            confirmButtonText: 'Delete',
        }).then((success) => {
            if (success.isConfirmed) {
                var couponId = $(this).data('coupon-id');
                var url = deleteCouponUrl.replace(':id', couponId);
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: {
                        _token: $('meta[name=csrf-token]').attr('content'),
                    },
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            title: data.message,
                        }).then(function() {
                            location.reload();
                        })
                    },
                    error: function(error) {
                        Swal.fire({
                            icon: 'error',
                            title: error.responseJSON.message,
                        })
                    }
                })
            }
        })
    })
</script>
@endpush