@extends('layouts.ecommerce')
@section('page_title', 'Delivery and Returns')
@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="text-center mb-5">Delivery Information</h1>
            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body p-4">
                    <div class="alert alert-info">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                            </div>
                            <div>
                                <h4>Important Information About Your Order</h4>
                                <p class="mb-0">Prescription orders must be approved before they can be shipped. Please note that express delivery will only be available after the prescriber approves the item. It usually takes a few hours, but it can take up to 72 hours after placing your order.</p>
                            </div>
                        </div>
                    </div>

                    <h3 class="mt-4">Delivery Policy</h3>
                    <p>Please note any incorrect delivery address details entered we are not responsible for and a re-shipping fee will be applied. Additionally, if you have missed the multiple re-delivery attempts and the item is returned to us, we will have to re-charge you postage to re-ship the item back out to you.</p>

                    <p>Prescription items must be shipped signed for or guaranteed to express delivery. Customer services cannot expedite your order so that the prescriber can review it.</p>

                    <div class="alert alert-warning mt-4">
                        <p class="mb-0"><strong>*Please note:</strong> Estimated delivery times include processing time at the warehouse and are calculated from the date the order is placed. During exceptionally busy periods, processing times may be longer and delivery times can be affected by adverse weather conditions. Delivery estimates exclude Bank Holidays, public holidays and weekends. Please check Royal Mail for potential delivery delays in their network. Additional delivery terms apply, please see below for full terms.</p>
                    </div>

                    <h3 class="mt-4">Shipping Methods</h3>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Shipping Method</th>
                                    <th>Estimated Delivery Time</th>
                                    <th>Cost</th>
                                    <th>Tracking</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Standard Shipping</td>
                                    <td>5-6 business days </td>
                                    <td>Free</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>Express Delivery</td>
                                    <td>1-2 business days is</td>
                                    <td>£5.95</td>
                                    <td>Yes</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h3 class="mt-4">Delivery FAQs</h3>
                    <div class="accordion" id="deliveryFAQ">
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    How long will it take for my prescription to be approved?
                                </button>
                            </h4>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#deliveryFAQ">
                                <div class="accordion-body">
                                    Prescriptions are typically reviewed within a few hours, but can take up to 72 during extremely busy periods. You will receive notification once your prescriptions been approved.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What happens if I enter the wrong delivery address?
                                </button>
                            </h4>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#deliveryFAQ">
                                <div class="accordion-body">
                                    We are not responsible for parcels sent to incorrect addresses. If your parcel is returned to us due to an incorrect address, you will need to pay a re-shipping fee for us to send it to the correct address.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What if I miss my delivery?
                                </button>
                            </h4>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#deliveryFAQ">
                                <div class="accordion-body">
                                    If you miss multiple delivery attempts and the item is returned to us, we will need to charge you again for postage to re-ship the item to you.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h1 class="text-center mb-5">Returns Policy</h1>
            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body p-4">
                    <div class="alert alert-warning">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            </div>
                            <div>
                                <h4>Important Information About Returns</h4>
                                <p class="mb-0">All prescriptions once issued are non-refundable and cannot be cancelled. Once an item has been dispensed, it is also non-refundable and non-returnable.</p>
                            </div>
                        </div>
                    </div>
                    <h3 class="mt-4">Return Eligibility for Non-Prescription Products</h3>
                    <p>For non-prescription products, our standard return policy applies:</p>
                    <ul>
                        <li>Items must be unopened and in their original packaging</li>
                        <li>Returns must be initiated within 14 days of receipt</li>
                        <li>Return shipping costs are the responsibility of the customer</li>
                        <li>Refunds will be processed to the original payment method</li>
                    </ul>
                    <h3 class="mt-4">Non-Returnable Items</h3>
                    <p>The following items cannot be returned under any circumstances:</p>
                    <ul>
                        <li>Prescription medications (for safety and regulatory reasons)</li>
                        <li>Opened products (for hygiene reasons)</li>
                        <li>Products with broken seals</li>
                    </ul>
                </div>
            </div>
            <div class="bg-light p-4 p-md-5 rounded text-center">
                <h3>Need More Help?</h3>
                <p class="mb-4">Our customer service team is available to answer any questions about deliveries and returns.</p>
                <div class="d-flex justify-content-center align-items-center mb-3">
                    <i class="fas fa-envelope text-primary fa-2x me-3"></i>
                    <span>orders@myweightlosscentre.co.uk</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
