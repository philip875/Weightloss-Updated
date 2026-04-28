@extends('layouts.app')
@section('content')
@include('loader.loader')
<div class="page-content">
		 
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Orders</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="{{ route('super-admin.orders.index') }}"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Orders</li>
							</ol>
						</nav>
					</div>
				 
				</div>
                <div class="card radius-10">
                    <div class="card-body">
						<h5 class="card-title">Shipped Order
						</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="dataTable">
								<thead class="table-light">
									<tr>
										<th># <img src="assets/images/icons/Group 9.png"></th>
										<th>Order No <img src="assets/images/icons/Group 9.png"> </th>
										<th>Total Orders <img src="assets/images/icons/Group 9.png"></th>
										<th>Date/Time <img src="assets/images/icons/Group 9.png"></th>
										<th>Customer Name <img src="assets/images/icons/Group 9.png"></th>
										<th>DOB <img src="assets/images/icons/Group 9.png"></th>
										<th>Total Atm <img src="assets/images/icons/Group 9.png"></th>
										<th>Payment Status <img src="assets/images/icons/Group 9.png"></th>
										<th>Order Status <img src="assets/images/icons/Group 9.png"></th>
 

									 </tr>
								</thead>
								<tbody>
									<tr>
										<td>1</td>
										<td>
											#897656
										</td>
										<td>5435</td>
										<td>12 Jul 2020</td>
										<td>Muhammad Nawaz</td>  
										<td>12 Jul 2000</td>  
										<td>190$</td>
										<td>
											<div class="badge rounded-pill bg-light-info text-info w-100 payment-status-paid">Paid</div>
										</td>
										<td>
											<div class="badge rounded-pill order-status-approved">Shipped</div>
										</td>
										
									</tr>
									<tr>
										<td>1</td>
										<td>
											#897656
										</td>
										<td>5435</td>
										<td>12 Jul 2020</td>
										<td>Muhammad Nawaz</td>  
										<td>12 Jul 2000</td>  
										<td>190$</td>
										<td>
											<div class="badge rounded-pill bg-light-info text-info w-100 payment-status-paid">Paid</div>
										</td>
										<td>
											<div class="badge rounded-pill order-status-approved">Shipped</div>
										</td>
										
									</tr>
									 
									
									

									

								</tbody>
								
                            </table>
                        </div>
                    </div>
                </div>
			</div>
			@endsection
