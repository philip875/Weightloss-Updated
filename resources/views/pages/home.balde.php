<!-- resources/views/pages/home.blade.php -->
@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
<div class="page-wrapper">
			<div class="page-content">
				<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
					<div class="col">
						<div class="card radius-10 bg-gradient-blue position-relative">
							<div class="card-body text-white text-center">
								<i class="fa-solid fa-truck-fast card-icon"></i>
								<p class="mb-1 card-p fs-4" style="font-size: 15px !important;">Shipped Orders</p>
								<h5 class="mb-0 card-h5">67</h5>
							</div>
						</div>
					</div>
					<div class="col">
						<div class="card radius-10 bg-gradient-red position-relative">
							<div class="card-body text-white text-center">
								<i class="fa-solid fa-cart-shopping card-icon"></i>
								<p class="mb-1 card-p" style="font-size: 15px !important;">Pending Orders</p>
								<h5 class="mb-0 card-h5">09</h5>
							</div>
						</div>
					</div>
					<div class="col">
						<div class="card radius-10 bg-gradient-purple position-relative">
							<div class="card-body text-white text-center">
								<i class="fa-brands fa-shopify card-icon"></i>
								<p class="mb-1 card-p" style="font-size: 15px !important;">New Orders</p>
								<h5 class="mb-0 card-h5">35</h5>
							</div>
						</div>
					</div>
					<div class="col">
						<div class="card radius-10 bg-gradient-orange position-relative">
							<div class="card-body text-white text-center">
								<i class="fa-brands fa-shopify card-icon"></i>
								<p class="mb-1 card-p" style="font-size: 15px !important;">Total Orders</p>
								<h5 class="mb-0 card-h5">111</h5>
							</div>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 col-lg-8 col-xl-8 d-flex">
						<div class="card radius-10 w-100">
							<div class="card-body">
								<div class="d-flex align-items-center">
									<div>
										<h6 class="mb-0">Sales Overview</h6>
									</div>
									<div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
								</div>
								<div class="d-flex align-items-center ms-auto font-13 gap-2 my-3">
									<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #14abef"></i>New Sales</span>
									<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #ade2f9"></i>Returning Customers</span>
								</div>
								<div class="chart-container-1">
									<canvas id="chart1"></canvas>
								</div>
							</div>
							 
						</div>
					</div>
					
					<div class="col-12 col-lg-4 col-xl-4 d-flex">
						<div class="card radius-10 overflow-hidden w-100">
							<div class="card-body">
								<div class="d-flex align-items-center">
									<div>
										<h6 class="mb-0">Recently Added Products</h6>
									</div>
									<div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
								</div>
								<div class="table-responsive">
									<table class="table align-items-center mb-0">
										<tbody>
											<tr>
												<td><i class="bx bxs-box me-2" style="color: #14abef"></i>Product A</td>
												<td>$120</td>
												<td>50 units</td>
											</tr>
											<tr>
												<td><i class="bx bxs-box me-2" style="color: #02ba5a"></i>Product B</td>
												<td>$85</td>
												<td>30 units</td>
											</tr>
											<tr>
												<td><i class="bx bxs-box me-2" style="color: #d13adf"></i>Product C</td>
												<td>$150</td>
												<td>20 units</td>
											</tr>
											<tr>
												<td><i class="bx bxs-box me-2" style="color: #fba540"></i>Product D</td>
												<td>$99</td>
												<td>75 units</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div><!--End Row-->
				   <div class="card radius-10">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<h5 class="mb-0">Latest Order</h5>
								</div>
								<div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i>
								</div>
							</div>
							<hr>
							<div class="table-responsive">
								<table class="table align-middle mb-0">
									<thead class="table-light">
										<tr>
											<th>Order id <img src="assets/icon/Group.png"></th>
											<th>Product <img src="assets/icon/Group.png"></th>
											<th>Customer <img src="assets/icon/Group.png"></th>
											<th>Date <img src="assets/icon/Group.png"></th>
											<th>Price <img src="assets/icon/Group.png"></th>
											<th>Status <img src="assets/icon/Group.png"></th>
 										</tr>
									</thead>
									<tbody>
										<tr>
											<td>#897656</td>
											<td>
												<div class="d-flex align-items-center">
													<div class="recent-product-img">
														<img src="assets/images/icons/chair.png" alt="">
													</div>
													<div class="ms-2">
														<h6 class="mb-1 font-14">Light Blue Chair</h6>
													</div>
												</div>
											</td>
											<td>Faizan Tariq</td>
											<td>12 Jul 2020</td>
											<td>$64.00</td>
											<td>
												<div class="badge rounded-pill bg-light-info text-info w-100">In Progress</div>
											</td>
											 
										</tr>
										<tr>
											<td>#987549</td>
											<td>
												<div class="d-flex align-items-center">
													<div class="recent-product-img">
														<img src="assets/images/icons/shoes.png" alt="">
													</div>
													<div class="ms-2">
														<h6 class="mb-1 font-14">Green Sport Shoes</h6>
													</div>
												</div>
											</td>
											<td>Muhammad Nawaz</td>
											<td>14 Jul 2020</td>
											<td>$45.00</td>
											<td>
												<div class="badge rounded-pill bg-light-success text-success w-100">Completed</div>
											</td>
											 
									 
									</tbody>
								</table>
							</div>
						</div>
					</div>

			</div>
		</div>
@endsection
