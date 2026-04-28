@extends('layouts.doctor')

@section('doctor-content')
<div class="page-content">

    <!-- Table Card -->
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Awaitng Patients</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th># <img src="{{ asset('assets/images/icons/Group9.png') }}"></th>
                            <th>Name <img src="{{ asset('assets/images/icons/Group9.png') }}"> </th>
                            <th>Condition <img src="{{ asset('assets/images/icons/Group9.png') }}"></th>
                            <th>Type <img src="{{ asset('assets/images/icons/Group9.png') }}"></th>
                            <th>Action <img src="{{ asset('assets/images/icons/Group9.png') }}"></th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img" style="width: 60px; height: 60px; padding: 6px; border:none;">
                                        <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Sara Ahmed" style="width: 60px; height: 60px; padding: 6px; border:none;">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14 fw-bold">Sara Ahmed</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Weight Loss</td>
                            <td>New</td>
                            <td>
                    <a class="btn view-btn" href="{{ url('patient/detail/002') }}">
                        <img src="{{ asset('assets/images/icons/Eye.png') }}"> View
                    </a>
                </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img" style="width: 60px; height: 60px; padding: 6px; border:none;">
                                        <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Sonia Khan" style="width: 60px; height: 60px; padding: 6px; border:none;">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14 fw-normal">Sonia Khan</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Weight Loss</td>
                            <td>Followup</td>
                            <td>
                    <a class="btn view-btn" href="{{ url('patient/detail/002') }}">
                        <img src="{{ asset('assets/images/icons/Eye.png') }}"> View
                    </a>
                </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
