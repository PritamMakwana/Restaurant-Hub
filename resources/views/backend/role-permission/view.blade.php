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
            <h2>Role Permission</h2>
        </div>
        @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="col-12 mb-5">

            <div class="col-auto ms-auto text-end mt-n1 d-flex justify-content-end">
                <a href="{{route('role.permission.create')}}" class="btn btn-primary"><i style="margin-right: 10px;"
                        class="fa fa-plus" aria-hidden="true"></i>Create
                    Role</a>
            </div>

            <div id="success_message"></div>
            <div class="container mt-5">
                <table id="role-permission" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role Name</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                    </tbody>
                </table>
            </div>
            <!-- /.box -->
            <!-- /.box -->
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" 
href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css">
<script>
    $(document).ready(function() {
    var table = $('#role-permission').DataTable();
    fetchRolesData();
    //1.fetch data
    function fetchRolesData(){
        $.ajax({
        type: "GET",
        url: "{{ route('role.permission.fetch.data') }}", 
        dataType: "json",
        success: function (response) {
            $('#tbody').empty();
            table.clear().destroy();
            $.each(response.roles, function (key, item) {
                var editUrl = '{{ route("role.permission.edit", ":id") }}'.replace(':id', item.id);
                $('#tbody').append('<tr>\
                    <td>' + (key + 1) + '</td>\
                    <td>' + item.name + '</td>\
                    <td><a href="' + editUrl + '" class="btn btn-primary editbtn btn-sm">Edit</a></td>\
                    <td><button type="button" id="' + item.id + '" class="btn btn-danger deletebtn btn-sm">Delete</button></td>\
                    \</tr>');
            });
        table = $('#role-permission').DataTable();
        }
        });
    }
    


    $(document).on('click', '.deletebtn', function() {
        swal({
                title: "Are you sure?",
                text: "Once deleted, we won't be able to recover your data...",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    id = $(this).attr('id');
                    var url = '{{ route("role.permission.delete", ":id") }}';
                    url = url.replace(':id', id);
                    $.ajax({
                        type: "GET",
                        url: url,
                        data: {
                            _token: $('meta[name="csrf_token"]').attr('content')
                        },
                        success: function(data) {
                            swal(data.message, {
                                icon: "success",
                            });
                            fetchRolesData();
                        },
                        error: function(data) {
                            swal(data.responseJSON.message, {
                                icon: "warning",
                            });
                        },
                    });
                } else {
                    swal("Operation Cancelled");
                }
            });
    });
});
</script>
@endpush