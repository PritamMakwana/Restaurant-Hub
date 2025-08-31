@extends('admin.admin_master')
@section('admin')

<div class="content-wrapper" style="min-height: 984.547px;">

    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h4 class="page-title">Restaurant Lists</h4>
                    <div class="d-inline-block align-items-center">
                        <!-- Breadcrum - Item
                            <nav>
               <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                <li class="breadcrumb-item" aria-current="page">Tables</li>
                <li class="breadcrumb-item active" aria-current="page">Data Tables</li>
               </ol>
              </nav>
            -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->

        <div class="col-12">
            <h2>Users</h2>
        </div>
        @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        {{-- Delete Modal --}}
        <div class="modal fade show" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete User </h5>
                    </div>
                    <div class="modal-body">
                        <h4>Confirm to Delete Data ? <p id="deleteing_name"></p>
                        </h4>

                        <input type="hidden" id="deleteing_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            onclick="deleteClose()">Close</button>
                        <button type="button" class="btn btn-primary delete_admin">Yes Delete</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- End - Delete Modal --}}

        <div class="col-12 mb-5">
            {{-- Edit Modal --}}
            <div class="modal fade show" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit & Update User Data</h5>
                        </div>

                        <div class="modal-body">
                            <ul id="update_msgList"></ul>

                            <input type="hidden" id="admin_id" />


                            <div class="form-group mb-3">
                                <div class="col-sm-10">
                                    <label for="">Select Status</label>
                                    <select class="form-control stauts" name="stauts" id="stauts" required>
                                        <option value="1">Enable
                                        </option>
                                        <option value="0">Disable
                                        </option>
                                    </select>
                                </div>
                            </div>


                            <div class="form-group mb-3">
                                <div class="col-sm-10">
                                    <label for="">Select Role</label>
                                    <select class="form-control role_id" name="role_id" id="role_id" required>
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">
                                            {{ $role->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                onclick="editClose();">Close</button>
                            <button type="submit" class="btn btn-primary update_admin">Update</button>
                        </div>

                    </div>
                </div>
            </div>
            {{-- Edn- Edit Modal --}}

            <div id="success_message"></div>
            <div class="container mt-5">
                <table id="roles" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Roles</th>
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
<script>
    $(document).ready(function() {
    var table = $('#roles').DataTable();
    fetchRoles();

    //1.fetch data
    function fetchRoles(){
        $.ajax({
        type: "GET",
        url: "{{ route('roles.fetch.all') }}", 
        dataType: "json",
        success: function (response) {
            $('#tbody').empty();
            table.clear().destroy();
            $.each(response.admins, function (key, item) {
                var role;
                if(item.role_id == null){
                    role = '<p class="text-danger">No assign</p>';
                }else{
                    role = item.role.name
                }
                stauts = 'disable';
                if(item.stauts){
                    stauts = '<p class="badge bg-success text-light" >Enable</p>';
                }else{
                    stauts = '<p class="badge bg-danger text-light" >Disable</p>'
                }

                $('#tbody').append('<tr>\
                    <td>' + (key + 1) + '</td>\
                    <td>' + item.name + '</td>\
                    <td>' + item.email + '</td>\
                    <td>' + item.phone + '</td>\
                    <td>' + stauts + '</td>\
                    <td>' + role + '</td>\
                    <td><button type="button" value="' + item.id + '" class="btn btn-primary editbtn btn-sm">Edit</button></td>\
                    <td><button type="button" value="' + item.id + '" class="btn btn-danger deletebtn btn-sm">Delete</button></td>\
                    \</tr>');
            });
        table = $('#roles').DataTable();
        }
        });
    }
    // edit
    $(document).on('click', '.editbtn', function (e) {
            e.preventDefault();
            var admin_id = $(this).val();
            $('#editModal').css('display', 'block');
            var url = "{{ route('roles.edit', ':id') }}".replace(':id', admin_id);
            $.ajax({
                type: "GET",
                url: url,
                success: function (response) {
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#editModal').css('display', 'none')
                    } else {

                        var role;
                        if(response.admin.role_id == null){
                            role = null;
                         }else{
                            role = response.admin.role_id;
                        }

                        $('#admin_id').val(admin_id);
                         $('#stauts').val(response.admin.stauts);
                         $('#role_id').val(role);
                    }
                }
            });
            $('.btn-close').find('input').val('');

        });
        //update
        $(document).on('click', '.update_admin', function (e) {
            e.preventDefault();
            $(this).text('Updating..');
            var id = $('#admin_id').val();

            var formData = new FormData();
            formData.append('role_id', $('#role_id').val());
            formData.append('stauts', $('#stauts').val());

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var url = "{{ route('roles.update', ':id') }}".replace(':id', id);

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.status == 400) {
                        $('#update_msgList').html("");
                        $('#update_msgList').addClass('alert alert-danger');
                        $.each(response.errors, function (key, err_value) {
                            $('#update_msgList').append('<li>' + err_value +
                                '</li>');
                        });
                        $('.update_admin').text('Update');
                    } else {
                        $('#update_msgList').html("");

                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('#editModal').find('input').val('');
                        $('.update_admin').text('Update');
                        $('#editModal').css('display', 'none')
                        fetchRoles();
                    }
                }

            });
        });
         //delete
         $(document).on('click', '.deletebtn', function () {
            var admin_id = $(this).val();
            $('#DeleteModal').css('display', 'block');
            $('#deleteing_id').val(admin_id);
            $('#deleteing_name').text('Id : '+admin_id);
        });
        $(document).on('click', '.delete_admin', function (e) {
            e.preventDefault();
            $(this).text('Deleting..');
            var id = $('#deleteing_id').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var url = "{{ route('roles.delete', ':id') }}".replace(':id', id);
            $.ajax({
                type: "GET",
                url: url,
                dataType: "json",
                success: function (response) {
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.delete_admin').text('Yes Delete');
                    } else {
                        $('#success_message').html("");
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.delete_admin').text('Yes Delete');
                        $('#DeleteModal').css('display', 'none');
                        fetchRoles();
                    }
                }
            });
        });
    });

    function editClose()
    {
        $('#editModal').css('display', 'none');
    }
    function deleteClose()
    {
        $('#DeleteModal').css('display', 'none');
    }

</script>
@endpush