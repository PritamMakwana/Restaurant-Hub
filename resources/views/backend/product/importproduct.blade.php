@extends('admin.admin_master')
@section('admin')


<br><br>

<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard / </a>
            </li>
            <li class="breadcrumb-item active">Add listing</li>
        </ol>





        <section style="padding-to:60px;">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <div class="card">
                            <div class="card-header">
                                Import
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('product.import') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group">
                                        <label for="title">Choose CSV </label>
                                        <input type="file" name="file" class="form-control" />
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>


@endsection