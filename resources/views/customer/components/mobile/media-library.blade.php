<div class="col-lg-3 col-md-4 sidebar d-none d-md-block">
    <div class="logo-area d-flex align-items-center gap-3"> 
        <div class="logo-img rounded-circle d-flex align-items-center justify-content-center me-2 p-2">
            <span class="text-white fw-bold">
                <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Image Description" class="ms-2">
            </span>
        </div>
        <div>
            <div class="fw-bold">Muhammad Nawaz</div>
        </div>
    </div>

    <div class="patient-info">
        <div class="d-flex align-items-center justify-content-between mb-3 gap-3">
            <div class="d-flex flex-column">
                <h5 class="mb-1">Sara Khan</h5>
                <small class="text-muted">54, Female</small>
            </div>
            <div class="rounded-circle overflow-hidden me-2 flex-shrink-0" style="width: 50px; height: 50px;">
                <img src="{{ asset('assets/images/avatars/sara.png') }}" alt="Patient" class="img-fluid">
            </div>
        </div>
        
        <div class="patient-info-item">
            <span class="info-label">Height:</span>
            <span class="info-value">172.7cm</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Weight:</span>
            <span class="info-value">92.4kg</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">BMI:</span>
            <span class="info-value">31.0</span>
        </div>
        <div class="patient-info-item">
            <h5 class="info-label">Medical Record:</h5>
            <span class="info-value">-</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Date of Birth:</span>
            <span class="info-value">12/12/1971</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Pregnancy Status:</span>
            <span class="info-value">Nil</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Conditions:</span>
            <span class="info-value">No record</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Medications:</span>
            <span class="info-value">No record</span>
        </div>
        <div class="patient-info-item">
            <span class="info-label">Allergies:</span>
            <span class="info-value">No record</span>
        </div>
    </div>
    
    <div class="accordion" id="patientAccordion">
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingOne">
                <button class="section-header accordion-button p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    Patient Information
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne">
                <div class="accordion-body p-3">
                    <div class="mb-2">
                        <div class="fw-bold mb-1">Phone number:</div>
                        <div>+447169324656</div>
                    </div>
                    <div class="mb-2">
                        <div class="fw-bold mb-1">Email Address:</div>
                        <div>sarakhan@gmail.com</div>
                    </div>
                    <div class="mb-2">
                        <div class="fw-bold mb-1">Shipping Address:</div>
                        <div>29i The Blake Building, UK</div>
                    </div>
                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-link text-decoration-none p-0 allnote-btn">View all notes</button>
                        <button class="btn btn-primary note-btn">Add note</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingTwo">
                <button class="section-header accordion-button collapsed p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Media Library
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo">
                <div class="accordion-body p-0">
                    <div class="row g-2 p-3">
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="media-item">
                                <img src="{{ asset('assets/images/avatars/media.png') }}" alt="Media" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    </div>
</div>