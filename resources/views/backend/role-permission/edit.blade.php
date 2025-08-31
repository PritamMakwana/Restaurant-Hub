@extends('admin.admin_master')
@section('admin')

    <div class="content-wrapper" style="min-height: 984.547px;">

        <div class="container-full">
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <div class="mr-auto">
                        <h4 class="page-title">Restaurant Lists</h4>
                        <div class="d-inline-block align-items-center">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->

            <div class="col-12">
                <h2>Edit Role</h2>
            </div>

            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="col-12 mb-5">
                <div class="col-auto ms-auto text-end mt-n1 d-flex justify-content-end">
                    <a href="{{ route('role.permission.view') }}" class="btn btn-primary"><i style="margin-right: 10px;"
                            class="fa fa-arrow-left" aria-hidden="true"></i>Back</a>
                </div>
                {{-- --}}
                <form method="POST" action="{{ route('role.permission.update') }}">
                    <input name="id" value="{{ $role['id'] }}" hidden>
                    @csrf
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5 class="card-title">Enter Role Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="roleName">Role Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="roleName" name="role_name"
                                        value="{{ $role['name'] }}" placeholder="Enter Role Name" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5 class="card-title">Permissions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <label class="form-check-label">Administrative Access:</label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-check form-check-inline">
                                        <input id="allPermissions" onchange="checkAllPermissions();"
                                            class="form-check-input" type="checkbox" value="allPermissions">
                                        <span class="form-check-label">Select All</span>
                                    </label>
                                </div>
                            </div>
                            <hr>
                            @php
                                $permissions = [
                                    'Admin Panel' => [
                                        'admin.profile' => 'Profile Show',
                                        'adminpassword.change' => 'Change Password Page',
                                        'adminprofile.edit' => 'Edit Profile Page',
                                        'adminprofile.store' => 'Profile Update Data',
                                        'update.password' => 'Update Password Data',
                                        'admin.logout' => 'Logout',
                                    ],
                                    'Dashboard' => [
                                        'admin.dashboard' => 'Show',
                                    ],
                                    'Configurations' => [
                                        'admin.configurations' => 'Read',
                                        'admin.configurations.update' => 'Update',
                                        'admin.generate-receipt' => 'Generate Receipt',
                                        'admin.configure.receipt.pinter' => 'Receipt Pinter',
                                    ],
                                    'Orders' => [
                                        'admin.manage.orders' => 'Read',
                                        'admin.manage.orders.datatable' => 'Datatable',
                                        'admin.orders.getcomission' => 'Get Comission',
                                        'admin.realtime.orders.stream' => 'New Orders Stream',
                                        'admin.order.notification.change' => 'Change Order Notification',
                                        'admin.mark.read.notifications.alert' => 'Mark Read Notifications',
                                        'admin.manage.order' => 'Manage Order',
                                        'admin.manage.order.update' => 'Manage Order Update',
                                        'admin.send.food.preparation.time.notification' =>
                                            'Send Food Preparation Time Notification Email',
                                    ],
                                    'Header Footer Change' => [
                                        'companydetails.page' => 'Company Details Page',
                                        'termsconditions.page' => 'Terms Conditions Page',
                                        'addheaderfooter.page' => 'Add Page',
                                        'headerfooter.store' => 'Add Data',
                                        'headerfooter.view' => 'View',
                                        'headerfooter.edit' => 'Edit Page',
                                        'headerfooter.update' => 'Update Data',
                                        'privacypolicy.page' => 'Privacy Policy Page',
                                        'takeawaydeliveryinfo.page' => 'Take Away Delivery Info Page',
                                    ],
                                    'Slider' => [
                                        'view-mainslider' => 'Show Page',
                                        'slider.store' => 'Add Data',
                                        'slider.edit' => 'Show Edit Page',
                                        'slider.update' => 'Update Data',
                                        'slider.delete' => 'Delete',
                                        'slider.inactive' => 'Inactive Access',
                                        'slider.active' => 'Active Access',
                                        'viewsliderdetails' => 'view Details',
                                    ],
                                    'Other Details' => [
                                        'all.otherview' => 'Show Page',
                                        'add.otherdetails' => 'Add Page',
                                        'otherdetails.store' => 'Add Data',
                                    ],
                                    'Seller' => [
                                        'sellerlist' => 'List Show',
                                        'seller.delete' => 'Delete',
                                        'seller.edit' => 'Edit Page',
                                        'seller.update' => 'Update Data',
                                        'seller.inactive' => 'Inactive Access',
                                        'seller.active' => 'Active Access',
                                        'seller.register.create' => 'Add Data',
                                        'newrequest.sellerlist' => 'New Seller List Show',
                                    ],
                                    'Payouts' => [
                                        'admin.payouts' => 'Show Page',
                                        'admin.payouts.status.change' => 'Status Change',
                                    ],
                                    'Food Category' => [
                                        'view-foodcategory' => 'Show Page',
                                        'foodcategory.store' => 'Add Data',
                                        'foodcategory.edit' => 'Edit Page',
                                        'foodcategory.update' => 'Update Data',
                                        'foodcategory.delete' => 'Delete',
                                        'foodcategory.inactive' => 'Inactive Access',
                                        'foodcategory.active' => 'Active Access',
                                    ],
                                    'Restaurant' => [
                                        'all.restaurant' => 'Show Page',
                                        'add.restaurant' => 'Add Page',
                                        'restaurant.store' => 'Add Data',
                                        'restaurant.edit' => 'Edit Page',
                                        'restaurant.update' => 'Update Data',
                                        'seller.restaurant.update' => 'Seller Owner Restaurant Update Data',
                                        'restaurant.delete' => 'Delete',
                                        'restaurant.viewdetails' => 'View Details',
                                        'restaurant.inactive' => 'Inactive Access',
                                        'restaurant.active' => 'Active Access',
                                    ],
                                    'Restaurant City Code' => [
                                        'view-citypostcode' => 'Show Page',
                                        'citypostcode.store' => 'Add Data',
                                        'citypostcode.edit' => 'Edit Page',
                                        'citypost.update' => 'Update Data',
                                        'citypostcode.delete' => 'Delete',
                                        'citypostcode.inactive' => 'Inactive Access',
                                        'citypostcode.active' => 'Active Access',
                                    ],
                                    'Restaurant Openings Hour' => [
                                        'view.openinghours' => 'View Opening Hours',
                                        'all.open' => 'Show Page',
                                        'add.open' => 'Add Page',
                                        'open.store' => 'Add Data',
                                        'open.edit' => 'Edit Page',
                                        'open.update' => 'Update Data',
                                        'open.delete' => 'Delete',
                                    ],
                                    'Restaurant Delivery Post Code' => [
                                        'view.deliverypostcode' => 'Show Page',
                                        'store.deliverypostcode' => 'Add Data',
                                        'edit.deliverypostcode' => 'Edit Page',
                                        'update.deliverypostcode' => 'Updata Data',
                                        'delete.deliverypostcode' => 'Delete',
                                        'importdeliverypostcode' => 'Import Page',
                                        'deliverypostcode.import' => 'Import Data',
                                        'exportdeliverypostcode.excel' => 'Export Excel',
                                        'exportdeliverypostcode.csv' => 'Export CSV',
                                    ],
                                    'Category' => [
                                        'view.category' => 'Show Page',
                                        'category.store' => 'Add Data',
                                        'category.edit' => 'Edit Page',
                                        'category.update' => 'Update Data',
                                        'category.delete' => 'Delete',
                                        'importcategory' => 'Import Page',
                                        'category.import' => 'Import Data',
                                        'exportcategories.excel' => 'Export Excel',
                                        'exportcategories.csv' => 'Export CSV',
                                    ],
                                    'Sub Category' => [
                                        'view.subcategory' => 'Show Page',
                                        'subcategory.store' => 'Add Data',
                                        'subcategory.edit' => 'Edit Page',
                                        'subcategory.update' => 'Update Data',
                                        'subcategory.delete' => 'Delete',
                                    ],
                                    'Sub Sub Category' => [
                                        'all.subsubcategory' => 'Show Page',
                                        'subsubcategory.store' => 'Add Data',
                                        'subsubcategory.edit' => 'Edit Data',
                                        'subsubcategory.update' => 'Update Data',
                                        'subsubcategory.delete' => 'Delete',
                                        'subcategory-seller.ajax' => 'Load Data List of Sub Sub Category',
                                    ],
                                    'Product' => [
                                        'viewproducts' => 'Show Page',
                                        'addproduct' => 'Add Page',
                                        'product.store' => 'Add Data',
                                        'product.edit' => 'Edit Page',
                                        'product.update' => 'Update Data',
                                        'product.delete' => 'Delete',
                                        'update-product-image' => 'Upload Multiple Image',
                                        'product.inactive' => 'Inactive Access',
                                        'product.active' => 'Active Access',
                                        'importproduct' => 'Import Page',
                                        'product.import' => 'Import Data',
                                        'exportproducts.excel' => 'Export Excel',
                                        'exportproducts.csv' => 'Export Csv',
                                    ],
                                    'Manage Mollie' => [
                                        'admin.manage.mollie' => 'Show Page',
                                        'updat.mollie.connection' => 'Update Mollie Connection',
                                    ],
                                    'Manage Stripe' => [
                                        'admin.manage.stripe' => 'Show Page',
                                        'update.stripe.connection' => 'Update Stripe Connection',
                                    ],
                                    'Promotions Coupon' => [
                                        'admin.promotions' => 'Show Page',
                                        'admin.coupon.add' => 'Add Data',
                                        'admin.coupon.edit' => 'Edit Page',
                                        'admin.coupon.update' => 'Update Data',
                                        'admin.coupon.delete' => 'Delete',
                                    ],
                                    'Gift Card' => [
                                        'admin.gift.card.view' => 'Show Page',
                                        'admin.gift.card.store' => 'Add Data',
                                        'admin.gift.card.edit' => 'Edit Page',
                                        'admin.gift.card.update' => 'Update Data',
                                        'admin.gift.card.delete' => 'Delete',
                                    ],
                                    'Coupons' => [
                                        'manage-coupon' => 'Show Page',
                                        'coupon.store' => 'Add Data',
                                        'coupon.edit' => 'Edit Page',
                                        'coupon.update' => 'Update Data',
                                        'coupon.delete' => 'Delete',
                                        'coupon.inactive' => 'Inactive Access',
                                        'coupon.active' => 'Active Access',
                                    ],
                                    'Referral Code' => [
                                        'admin.referral.code.view' => 'Show Page',
                                        'admin.referral.code.create' => 'Add Page',
                                        'admin.referral.code.store' => 'Add Data',
                                        'admin.referral.code.edit' => 'Edit Page',
                                        'admin.referral.code.update' => 'Update Data',
                                        'referral.checkout' => 'Referral Checkout',
                                        'admin.referral.update' => 'Referral Update',
                                        'admin.referral.delete' => 'Referral Delete',
                                    ],
                                    'Riders' => [
                                        'admin.riders' => 'Show Page',
                                        'view.rider' => 'View Rider',
                                        'approve.rider' => 'Approve Rider',
                                        'reject.rider' => 'Reject Rider',
                                    ],
                                    'Riders Wallet' => [
                                        'admin.riders.wallet' => 'Show',
                                        'admin.rider.wallet' => 'Only One Rider Show',
                                        'admin.rider.wallet.transactions' => 'Show Transactions',
                                        'admin.rider.wallet.transaction.status.change' =>
                                            'Rider Eallet Transaction Status Change',
                                    ],
                                    'Riders Commission' => [
                                        'admin.riders.commission' => 'Show Page',
                                        'admin.riders.commission.create' => 'Add Page',
                                        'admin.riders.commission.store' => 'Add Data',
                                        'admin.riders.commission.update' => 'Update Data',
                                        'admin.riders.commission.edit' => 'Edit Page',
                                        'admin.riders.commission.destroy' => 'Delete',
                                    ],
                                    'Riders Commission Histories' => [
                                        'admin.riders.commission.histories' => 'Show Page',
                                        'admin.riders.commission.histories.edit' => 'Edit Data',
                                        'admin.riders.commission.histories.update' => 'Update Page',
                                    ],
                                    'Restaurant Reviews' => [
                                        'admin.manage.restaurant.reviews' => 'Restaurant Reviews Manage Page',
                                        'admin.manage.restaurant.reviews.setstatus' =>
                                            'Restaurant Reviews Manage Set Status',
                                    ],
                                    'Printer' => [
                                        'admin.manage.printer' => 'Show',
                                        'gcprinter.store' => 'Update',
                                    ],
                                    'Users' => [
                                        'all.roles.view' => 'Show Page',
                                        'roles.fetch.all' => 'Fetch Data',
                                        'roles.edit' => 'Edit Page',
                                        'roles.update' => 'Update Data',
                                        'roles.delete' => 'Delete',
                                    ],
                                    'role-permission' => [
                                        'role.permission.view' => 'Show Page',
                                        'role.permission.fetch.data' => 'Fetch Data',
                                        'role.permission.create' => 'Add Page',
                                        'role.permission.store' => 'Add Data',
                                        'role.permission.edit' => 'Edit Page',
                                        'role.permission.update' => 'Update Data',
                                        'role.permission.delete' => 'Delete',
                                    ],
                                    'Customer' => [
                                        'customerlist' => 'Show List',
                                        'customer.inactive' => 'Inactive Access',
                                        'customer.active' => 'Active Access',
                                        'customer.profile.update' => 'Update Data',
                                    ],
                                ];
                            @endphp

                            @foreach ($permissions as $section => $perms)
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label class="form-check-label">{{ $section }}:</label>
                                    </div>
                                    <div class="col-md-8">
                                        @foreach ($perms as $perm => $label)
                                            <label class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="permission[]"
                                                    onclick="checkEvent();" value="{{ $perm }}"
                                                    {{ in_array($perm, $role_permissions) ? 'checked' : '' }}>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <hr>
                            @endforeach
                            <button type="submit" class="btn btn-primary">
                                Update
                            </button>
                        </div>
                    </div>

                </form>


                {{-- --}}
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
        </section>
        <!-- /.content -->

    </div>
    {{-- </div> --}}
@endsection
@push('scripts')
    <script>
        function checkAllPermissions() {
            if (document.getElementById('allPermissions').checked) {
                var checkboxes = document.querySelectorAll("input[type=checkbox]");
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = true;
                });
            } else {
                var checkboxes = document.querySelectorAll("input[type=checkbox]");
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = false;
                });
            }
        }

        function checkEvent() {
            var checkboxes = document.querySelectorAll("input[name='permission[]']");
            var allCheckbox = document.getElementById('allPermissions');
            var all = checkboxes.length;
            var checked = 0;
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked === true) {
                    checked++;
                }
            });
            if (all != checked) {
                allCheckbox.checked = false;
            } else {
                allCheckbox.checked = true;
            }
        }
        document.addEventListener("DOMContentLoaded", function(event) {
            var checkboxes = document.querySelectorAll("input[name='permission[]']");
            var all = checkboxes.length;
            var checked = 0;
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked === true) {
                    checked++;
                }
            });
            if (all == checked) {
                document.getElementById('allPermissions').checked = true;
            }
        });
    </script>
@endpush
