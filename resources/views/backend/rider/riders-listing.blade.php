@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-5">
        <ol class="breadcrumb">
            <li class="breadcru
                mb-item">
                <a href="#">Dashboard / Riders</a>
            </li>

        </ol>

        <div class="box_general padding_bottom d-flex justify-content-between">
            <div class="header_box version_2">
                <h2><i class="fa fa-map-marker"></i>
                    Riders List</h2>
            </div>

            <div>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    Add Rider
                </button>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <i class="fa fa-table"></i> Apply Rider
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>License</th>
                                <th>Status</th>
                                <th>Restaurant</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appliedRiders as $rider)
                            <tr>
                                <td>{{ $rider->name }}</td>
                                <td>{{ $rider->email }}</td>
                                <td>{{ $rider->phone }}</td>
                                <td>{{ $rider->address }}</td>
                                <td>
                                    @if (Str::endsWith($rider->license, ['.jpg', '.jpeg', '.png', '.gif', '.bmp']))
                                    <a href="{{ asset($rider->license) }}" target="_blank">
                                        <img src="{{ asset($rider->license) }}" alt="License Image"
                                            style="width: 60px; height: 70px">
                                    </a>
                                    @elseif (Str::endsWith($rider->license, ['.pdf']))
                                    <a href="{{ asset($rider->license) }}" target="_blank">View PDF</a>
                                    @else
                                    Unknown file format
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="{{ $rider->status == 'pending' ? 'bg-info' : 'bg-danger' }} badge p-1 rounded-pill text-white">{{
                                        $rider->status }}</span>
                                </td>
                                <td>{{ $rider->restaurant_names }}</td>
                                <td>
                                    @haveaccess('view.rider')
                                    <a href="{{ route('view.rider', ['riderId' => $rider->id]) }}"
                                        class="btn btn-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @endhaveaccess
                                    @haveaccess('approve.rider')
                                    <a href="{{ route('approve.rider', ['riderId' => $rider->id]) }}"
                                        class="btn btn-success">
                                        Approve
                                    </a>
                                    @endhaveaccess
                                    @if ($rider->status == 'pending')
                                    @haveaccess('reject.rider')
                                    <a href="{{ route('reject.rider', ['riderId' => $rider->id]) }}"
                                        class="btn btn-danger">
                                        Reject
                                    </a>
                                    @endhaveaccess
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card mt-5">
            <div class="card-header">
                <i class="fa fa-table"></i> Approved Rider
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>License</th>
                                <th>Status</th>
                                <th>Restaurant</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($approvedRiders as $rider)
                            <tr>
                                <td>{{ $rider->name }}</td>
                                <td>{{ $rider->email }}</td>
                                <td>{{ $rider->phone }}</td>
                                <td>{{ $rider->address }}</td>
                                <td>
                                    @if (Str::endsWith($rider->license, ['.jpg', '.jpeg', '.png', '.gif', '.bmp']))
                                    <img src="{{ asset($rider->license) }}" alt="License Image"
                                        style="width: 60px; height: 70px">
                                    @elseif (Str::endsWith($rider->license, ['.pdf']))
                                    <a href="{{ asset($rider->license) }}" target="_blank">View PDF</a>
                                    @else
                                    Unknown file format
                                    @endif
                                </td>
                                <td>
                                    <span class="badge p-1 rounded-pill text-white bg-success">{{ $rider->status
                                        }}</span>
                                </td>
                                <td>{{ $rider->restaurant_names }}</td>
                                <td>
                                    @haveaccess('view.rider')
                                    <a href="{{ route('view.rider', ['riderId' => $rider->id]) }}"
                                        class="btn btn-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @endhaveaccess
                                    @haveaccess('reject.rider')
                                    <a href="{{ route('reject.rider', ['riderId' => $rider->id]) }}"
                                        class="btn btn-danger">
                                        Reject
                                    </a>
                                    @endhaveaccess
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('backend.rider.add-rider-modal')
    @endsection

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $("#restaurant").multiselect({

                buttonClass: ' form-control text-start',
                buttonWidth: '100%',
                includeSelectAllOption: false,
                nonSelectedText: 'Choose Restaurant',
                maxHeight: 600,
            });
    </script>
    @endpush