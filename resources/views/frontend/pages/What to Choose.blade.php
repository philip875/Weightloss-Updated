@extends('layouts.ecommerce')
@section('page_title', 'What to Choose? Mounjaro vs Wegovy Comparison')
@section('content')

<style>
    .brand-primary {
        color: #53C0CA;
    }
    .bg-brand-primary {
        background-color: #53C0CA;
    }
    .border-brand-primary {
        border-color: #53C0CA;
    }
    .btn-brand-primary {
        background-color: #53C0CA;
        border-color: #53C0CA;
        color: white;
    }
    .btn-brand-primary:hover {
        background-color: #449CA5;
        border-color: #449CA5;
        color: white;
    }
    .comparison-card {
        border: 2px solid #53C0CA;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    .comparison-card:hover {
        box-shadow: 0 8px 25px rgba(83, 192, 202, 0.3);
        transform: translateY(-5px);
    }
    .feature-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #53C0CA, #449CA5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    .comparison-table th {
        background-color: #53C0CA;
        color: white;
        border: none;
    }
    .comparison-table td {
        border-color: #e9ecef;
        vertical-align: middle;
    }
    .pros-cons-box {
        background: linear-gradient(135deg, rgba(83, 192, 202, 0.1), rgba(83, 192, 202, 0.05));
        border-left: 4px solid #53C0CA;
        padding: 20px;
        border-radius: 0 10px 10px 0;
    }
    .section-divider {
        height: 3px;
        background: linear-gradient(90deg, #53C0CA, transparent);
        border: none;
        margin: 40px 0;
    }
</style>

<div class="container-fluid">
    <!-- Hero Section -->
    <div class="row bg-light py-5">
        <div class="col-12 text-center">
            <h1 class="display-4 brand-primary mb-3">
                <i class="fas fa-balance-scale me-3"></i>
                WHAT TO CHOOSE?
            </h1>
            <p class="lead text-muted">A comprehensive comparison between Mounjaro and Wegovy weight loss treatments</p>
        </div>
    </div>

    <div class="container my-5">
        <!-- Overview Cards -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <div class="comparison-card h-100 p-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-syringe text-white fs-3"></i>
                        </div>
                        <h3 class="brand-primary">Wegovy (Semaglutide)</h3>
                        <p class="text-muted">GLP-1 receptor agonist</p>
                    </div>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check brand-primary me-2"></i> FDA approved for weight loss</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> Proven cardiovascular benefits</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> ~14% average weight loss</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> Lower starting costs</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="comparison-card h-100 p-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-capsules text-white fs-3"></i>
                        </div>
                        <h3 class="brand-primary">Mounjaro (Tirzepatide)</h3>
                        <p class="text-muted">Dual GIP + GLP-1 receptor agonist</p>
                    </div>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check brand-primary me-2"></i> Superior weight loss results</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> ~20% average weight loss</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> Cost-effective at maintenance</li>
                        <li><i class="fas fa-check brand-primary me-2"></i> Dual-action mechanism</li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Mechanism & Approval Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="brand-primary mb-4">
                    <i class="fas fa-microscope me-2"></i>
                    Mechanism & Approval
                </h2>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="pros-cons-box h-100">
                            <h5 class="brand-primary">Wegovy</h5>
                            <p>GLP-1 receptor agonist (semaglutide), approved in many countries for weight loss and for reducing cardiovascular risk in eligible adults.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="pros-cons-box h-100">
                            <h5 class="brand-primary">Mounjaro</h5>
                            <p>Dual GIP + GLP-1 receptor agonist, approved primarily for Type 2 diabetes, and also now approved for weight loss under the name Zepbound.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Effectiveness Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="brand-primary mb-4">
                    <i class="fas fa-chart-line me-2"></i>
                    Effectiveness
                </h2>
                <div class="alert alert-info border-brand-primary">
                    <h5 class="brand-primary">SURMOUNT-5 Head-to-Head Trial Results (May 2025):</h5>
                    <div class="row text-center mt-3">
                        <div class="col-md-6">
                            <div class="bg-brand-primary text-white p-3 rounded">
                                <h3>20.2%</h3>
                                <p class="mb-0">Mounjaro Average Weight Loss</p>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <div class="bg-secondary text-white p-3 rounded">
                                <h3>13.7%</h3>
                                <p class="mb-0">Wegovy Average Weight Loss</p>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0"><strong>Difference:</strong> ~6.5% statistically significant advantage for Mounjaro</p>
                </div>
            </div>
        </div>

        <!-- Detailed Comparison Table -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="brand-primary mb-4">
                    <i class="fas fa-table me-2"></i>
                    Detailed Comparison
                </h2>
                <div class="table-responsive">
                    <table class="table table-bordered comparison-table">
                        <thead>
                            <tr>
                                <th scope="col">Factor</th>
                                <th scope="col">Wegovy (Semaglutide)</th>
                                <th scope="col">Mounjaro (Tirzepatide)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Mechanism</strong></td>
                                <td>GLP-1 only</td>
                                <td>GIP + GLP-1 (dual agonist)</td>
                            </tr>
                            <tr>
                                <td><strong>Average Weight Loss</strong></td>
                                <td>~14% body weight</td>
                                <td class="bg-brand-primary text-white">~20% body weight</td>
                            </tr>
                            <tr>
                                <td><strong>Side Effects</strong></td>
                                <td>GI symptoms, 6–8% stop rate</td>
                                <td>Similar GI symptoms, similar stop rate</td>
                            </tr>
                            <tr>
                                <td><strong>Cardiovascular Evidence</strong></td>
                                <td class="bg-brand-primary text-white">Proven in obese/heart disease context</td>
                                <td>Evidence in diabetes; not yet in obesity-only use</td>
                            </tr>
                            <tr>
                                <td><strong>Price (UK, maintenance)</strong></td>
                                <td>~£188–£299/month</td>
                                <td class="bg-brand-primary text-white">~£199–£249/month</td>
                            </tr>
                            <tr>
                                <td><strong>Regulatory Approval</strong></td>
                                <td>Specifically approved for weight loss & heart risk</td>
                                <td>Approved mainly for diabetes; weight loss off-label or as Zepbound</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Side Effects & Cost Overview -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <h3 class="brand-primary">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Side Effects & Tolerability
                </h3>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0">
                        <i class="fas fa-circle brand-primary me-2" style="font-size: 8px;"></i>
                        Both share similar GI side effects (nausea, diarrhea, constipation)
                    </li>
                    <li class="list-group-item border-0 px-0">
                        <i class="fas fa-circle brand-primary me-2" style="font-size: 8px;"></i>
                        Comparable discontinuation rates during dose escalation
                    </li>
                    <li class="list-group-item border-0 px-0">
                        <i class="fas fa-circle brand-primary me-2" style="font-size: 8px;"></i>
                        Rare cases of pancreatitis and kidney issues reported
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 mb-4">
                <h3 class="brand-primary">
                    <i class="fas fa-pound-sign me-2"></i>
                    Cost Overview (UK Private)
                </h3>
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="card-header bg-brand-primary text-white">
                                <strong>Wegovy Pricing</strong>
                            </div>
                            <div class="card-body">
                                <p class="mb-1"><strong>Starter:</strong> £119–£199/month</p>
                                <p class="mb-0"><strong>Maintenance:</strong> £188–£299/month</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-brand-primary text-white">
                                <strong>Mounjaro Pricing</strong>
                            </div>
                            <div class="card-body">
                                <p class="mb-1"><strong>Starter:</strong> £129–£219/month</p>
                                <p class="mb-0"><strong>Maintenance:</strong> £199–£249/month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cardiovascular Benefits -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="brand-primary mb-4">
                    <i class="fas fa-heartbeat me-2"></i>
                    Cardiovascular Benefits
                </h2>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-brand-primary">
                            <div class="card-header bg-brand-primary text-white">
                                <h5 class="mb-0">Wegovy</h5>
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    <strong>20% reduction</strong> in major cardiovascular events over ~3 years in patients with obesity and heart disease.
                                </p>
                                <span class="badge bg-success">Established Evidence</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-brand-primary">
                            <div class="card-header bg-brand-primary text-white">
                                <h5 class="mb-0">Mounjaro</h5>
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    <strong>8% reduction</strong> in composite risk, 16% overall mortality reduction in diabetes trials.
                                </p>
                                <span class="badge bg-warning text-dark">Limited in Obesity Context</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Decision Guide -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="brand-primary mb-4 text-center">
                    <i class="fas fa-question-circle me-2"></i>
                    WHAT TO CHOOSE?
                </h2>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100 border-brand-primary">
                            <div class="card-header bg-brand-primary text-white text-center">
                                <h4 class="mb-0">Choose Wegovy If:</h4>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You want a medication FDA-/MHRA-approved specifically for weight loss
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You have existing heart disease or want CV benefit evidence
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You prefer slightly lower starting costs
                                    </li>
                                    <li class="mb-0">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You want established regulatory approval for weight management
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card h-100 border-brand-primary">
                            <div class="card-header bg-brand-primary text-white text-center">
                                <h4 class="mb-0">Choose Mounjaro If:</h4>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You're seeking maximum weight loss results (~20% vs ~14%)
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You're comfortable with dual-action medication
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You want cost efficiencies at maintenance doses
                                    </li>
                                    <li class="mb-0">
                                        <i class="fas fa-check-circle brand-primary me-2"></i>
                                        You don't require specific CV endpoint evidence
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Considerations -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="alert alert-warning border-brand-primary">
                    <h4 class="alert-heading brand-primary">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Important Patient Considerations
                    </h4>
                    <ul class="mb-0">
                        <li class="mb-2">
                            <strong>Medical Consultation:</strong> Always consult with a healthcare provider before starting either medication
                        </li>
                        <li class="mb-2">
                            <strong>Contraindications:</strong> Especially important if you have family history of thyroid cancer or medullary thyroid carcinoma
                        </li>
                        <li class="mb-2">
                            <strong>Lifestyle Support:</strong> Both drugs require healthy lifestyle support—diet, exercise, and long-term aftercare
                        </li>
                        <li class="mb-0">
                            <strong>Long-term Safety:</strong> Safety beyond trial durations is still under study
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Final Recommendation -->
        <div class="row">
            <div class="col-12">
                <div class="text-center bg-light p-5 rounded">
                    <h3 class="brand-primary mb-4">
                        <i class="fas fa-lightbulb me-2"></i>
                        Final Take-Home
                    </h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-trophy text-white"></i>
                            </div>
                            <h5 class="brand-primary">Maximum Weight Loss</h5>
                            <p>Mounjaro/tirzepatide is the more effective option overall</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-heart text-white"></i>
                            </div>
                            <h5 class="brand-primary">Cardiovascular Benefits</h5>
                            <p>Wegovy has the proven track record for CV risk reduction</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-user-md text-white"></i>
                            </div>
                            <h5 class="brand-primary">Medical Guidance</h5>
                            <p>Both require medical oversight and lifestyle changes</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-brand-primary btn-lg">
                            <i class="fas fa-phone me-2"></i>
                            Consult with Healthcare Provider
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
