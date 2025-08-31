@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb mt-5">
                <li class="breadcru
                    mb-item">
                    <a href="#">Dashboard / Restaurant Representatives Lists</a>
                </li>
            </ol>
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Restaurant Representatives</h2>
                </div>
                {{-- <div class="col-12">
                <h2>Restaurant Representatives</h2>
            </div> --}}
                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <div class="col-12 mb-5">
                    <div id="success_message"></div>
                    <div class="container mt-5">
                        <table id="list" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile Number</th>
                                    <th>Bank Name</th>
                                    <th>Bank Account Number</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                            </tbody>
                        </table>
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
            var table = $('#list').DataTable();

            // Fetch data
            fetchRestaurantRepresentatives();

            function fetchRestaurantRepresentatives() {
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.fetch.restaurant.representative') }}",
                    dataType: "json",
                    success: function(response) {
                        $('#tbody').empty();
                        table.clear().destroy();

                        $.each(response.restaurantRepresentatives, function(key, item) {

                            var imageUrl = "{{ asset('storage/') }}/" + item.photo;
                            $('#tbody').append('<tr>\
                                            <td>' + (key + 1) + '</td>\
                                            <td><img src="' + imageUrl + '" alt="Photo" width="50" height="50"></td>\
                                            <td>' + item.name + '</td>\
                                            <td>' + item.email + '</td>\
                                            <td>' + item.mobile_number + '</td>\
                                            <td>' + item.bank_name + '</td>\
                                            <td>' + item.bank_account_number + '</td>\
                                            <td>\<a href="{{ route('admin.restaurant.representative.view', '') }}/' + item
                                .id +
                                '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>\</td>\</tr>'
                            );
                        });

                        table = $('#list').DataTable();
                    }
                });
            }
        });
    </script>
@endpush
