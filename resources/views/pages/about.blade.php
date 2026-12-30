@extends('layouts.guest')

@section('title', 'How Our Bus Pass Portal Works - Bus Pass Management System')

@section('content')
<!-- Hero Section -->
<div class="bg-navy py-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-info-circle-fill me-1"></i> User Guide & Information
                </span>
                <h1 class="fw-extrabold display-6 mb-2">How Our Bus Pass Portal Works</h1>
                <p class="lead opacity-75 mb-0">Your complete step-by-step guide to applying, tracking, and using your digital bus pass.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('routes.and.types') }}" class="btn btn-outline-light me-2">
                    <i class="bi bi-signpost-split me-1"></i> View Routes
                </a>
                <a href="#contact-admin" class="btn btn-warning text-dark fw-bold">
                    <i class="bi bi-headset me-1"></i> Contact Desk
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- 1. Welcome to the Bus Pass Portal -->
    <section class="mb-5">
        <div class="card card-custom border-0 shadow-sm p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3">
                            <i class="bi bi-bus-front fs-2"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-navy mb-1">Welcome to the Bus Pass Portal</h3>
                            <p class="text-muted mb-0">Convenient, paperless, and fast transit pass issuance for all commuters</p>
                        </div>
                    </div>
                    <p class="text-secondary mb-3">
                        Welcome to our official <strong>Bus Pass Management Portal</strong>. This platform provides an easy, transparent, and completely digital way for students, faculty members, and regular commuters to apply for daily bus travel passes without waiting in depot queues.
                    </p>
                    <p class="text-secondary mb-4">
                        From this single portal, you can browse verified transit routes starting from Marwadi University, choose your preferred pass duration, submit required identity documents securely, calculate fares and discounts in real-time, track application review progress, and access your verified digital bus pass anytime.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-dark small fw-semibold">
                                <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> 100% Online Application
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-dark small fw-semibold">
                                <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> Instant Fare Calculation
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-dark small fw-semibold">
                                <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> Digital QR Pass
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="p-4 bg-light rounded-4 border">
                        <i class="bi bi-person-badge text-primary display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold mb-2">Ready to Get Started?</h5>
                        <p class="text-muted small mb-3">Create your commuter account in under 2 minutes and submit your first pass application.</p>
                        @auth
                            <a href="{{ route('applicant.applications.create') }}" class="btn btn-primary w-100 fw-bold">
                                <i class="bi bi-plus-circle me-1"></i> Apply for Pass Now
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary w-100 fw-bold mb-2">
                                <i class="bi bi-person-plus-fill me-1"></i> Register as Applicant
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm w-100">
                                Existing User? Log In
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. How to Apply for a Bus Pass -->
    <section class="mb-5">
        <div class="text-center mb-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold">Step-by-Step Instructions</span>
            <h2 class="fw-bold text-navy mt-2">How to Apply for a Bus Pass</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">Follow these simple steps to submit your application and receive your verified digital bus pass.</p>
        </div>

        <div class="row g-3">
            <!-- Step 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">1</span>
                        <h5 class="fw-bold text-navy mb-0">Create an Account</h5>
                    </div>
                    <p class="text-secondary small mb-0">Register a new commuter account or log in if you already have one with your registered email and password.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">2</span>
                        <h5 class="fw-bold text-navy mb-0">Select Category</h5>
                    </div>
                    <p class="text-secondary small mb-0">Choose your commuter category: <strong>Student</strong> or <strong>Faculty</strong> to unlock applicable discounts and document requirements.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">3</span>
                        <h5 class="fw-bold text-navy mb-0">Browse Bus Routes</h5>
                    </div>
                    <p class="text-secondary small mb-0">Browse available bus routes and stops. All routes originate from Marwadi University to various destination points.</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">4</span>
                        <h5 class="fw-bold text-navy mb-0">Select Route & Duration</h5>
                    </div>
                    <p class="text-secondary small mb-0">Select your preferred route and pick your pass duration: <strong>30 Days (Monthly)</strong> or <strong>90 Days (Quarterly)</strong>.</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">5</span>
                        <h5 class="fw-bold text-navy mb-0">Upload Documents</h5>
                    </div>
                    <p class="text-secondary small mb-0">Upload a clear passport photo, your college/employee ID card, and an official identity proof document (JPG, PNG, or PDF).</p>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">6</span>
                        <h5 class="fw-bold text-navy mb-0">Review Pricing & Discount</h5>
                    </div>
                    <p class="text-secondary small mb-0">Review the auto-calculated base fare, your category discount percentage, discount savings, and final payable amount.</p>
                </div>
            </div>

            <!-- Step 7 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">7</span>
                        <h5 class="fw-bold text-navy mb-0">Submit for Verification</h5>
                    </div>
                    <p class="text-secondary small mb-0">Submit the application form. Your submission is instantly queued in the transit administration desk for verification.</p>
                </div>
            </div>

            <!-- Step 8 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">8</span>
                        <h5 class="fw-bold text-navy mb-0">Track Review Status</h5>
                    </div>
                    <p class="text-secondary small mb-0">Monitor your application status from your dashboard. Applications remain Pending until the administrator reviews documents.</p>
                </div>
            </div>

            <!-- Step 9 -->
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-0 shadow-sm position-relative">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success rounded-circle p-2 me-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">9</span>
                        <h5 class="fw-bold text-success mb-0">Access Digital Bus Pass</h5>
                    </div>
                    <p class="text-secondary small mb-0">Once approved, open, display, or print your verified digital bus pass card featuring a verifiable QR code.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Application Status & 4. Documents Required -->
    <div class="row g-4 mb-5">
        <!-- Application Status -->
        <div class="col-lg-6">
            <div class="card card-custom h-100 border-0 shadow-sm p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 me-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-navy mb-0">Application Statuses</h4>
                        <p class="text-muted small mb-0">Understanding your pass application lifecycle</p>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3 mt-2">
                    <div class="p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-hourglass-split text-warning me-2"></i>Pending</h6>
                            <span class="badge bg-warning text-dark">Under Review</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Your application has been received and is waiting for manual verification by an administrator. All new applications remain pending until identity documents and photographs are validated.
                        </p>
                    </div>

                    <div class="p-3 border border-success rounded-3 bg-success bg-opacity-10">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h6 class="fw-bold mb-0 text-success"><i class="bi bi-patch-check-fill text-success me-2"></i>Approved</h6>
                            <span class="badge bg-success">Active Pass</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            The administrator verified your identity and approved your pass. An active digital bus pass is immediately generated with full details, validity dates, and a digital QR code for travel.
                        </p>
                    </div>

                    <div class="p-3 border border-danger rounded-3 bg-danger bg-opacity-10">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-x-circle-fill text-danger me-2"></i>Rejected</h6>
                            <span class="badge bg-danger">Correction Needed</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Your application could not be verified due to missing, unclear, or invalid supporting documents. The administrator includes a specific rejection reason so you can update and reapply.
                        </p>
                    </div>

                    <div class="p-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h6 class="fw-bold mb-0 text-secondary"><i class="bi bi-calendar-x-fill text-secondary me-2"></i>Expired</h6>
                            <span class="badge bg-secondary">Validity Ended</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            The pass duration has passed its end date. Expired passes can no longer be used for transit. You can initiate a <strong>Pass Renewal</strong> with one click from your dashboard.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Required -->
        <div class="col-lg-6">
            <div class="card card-custom h-100 border-0 shadow-sm p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 me-3">
                        <i class="bi bi-file-earmark-check fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-navy mb-0">Documents Required</h4>
                        <p class="text-muted small mb-0">Checklist of documents needed for pass approval</p>
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 border mb-3">
                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-mortarboard-fill me-2"></i>For Student Applicants</h6>
                    <ul class="text-secondary small mb-0 ps-3">
                        <li class="mb-1"><strong>Profile Photograph:</strong> Recent passport-style photograph (JPG, PNG).</li>
                        <li class="mb-1"><strong>College ID Card:</strong> Valid University/College Identity Card proving active enrollment.</li>
                        <li><strong>Identity Proof:</strong> Valid government identity document (Aadhaar Card, Driving License, or Voter ID).</li>
                    </ul>
                </div>

                <div class="p-3 bg-light rounded-3 border mb-3">
                    <h6 class="fw-bold text-info mb-2"><i class="bi bi-person-badge-fill me-2"></i>For Faculty Applicants</h6>
                    <ul class="text-secondary small mb-0 ps-3">
                        <li class="mb-1"><strong>Profile Photograph:</strong> Clear front-facing photograph (JPG, PNG).</li>
                        <li class="mb-1"><strong>Faculty/Employee ID:</strong> Official institution staff ID card.</li>
                        <li><strong>Identity Proof:</strong> Valid government-issued photo ID document.</li>
                    </ul>
                </div>

                <div class="p-3 bg-warning bg-opacity-10 rounded-3 border border-warning small">
                    <div class="fw-bold text-dark mb-1"><i class="bi bi-info-circle-fill text-warning me-1"></i> Document Guidelines:</div>
                    <p class="text-secondary mb-0">
                        Upload legible images or PDFs with maximum file size of 2MB each. Ensure the name on your application matches your uploaded identity card to avoid approval delays.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. Frequently Asked Questions -->
    <section class="mb-5">
        <div class="text-center mb-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold">Help & Support</span>
            <h2 class="fw-bold text-navy mt-2">Frequently Asked Questions</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Quick answers to common questions about the bus pass application and approval process.</p>
        </div>

        <div class="accordion shadow-sm" id="busPassFaqAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="faqHeading1">
                    <button class="accordion-button fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> How do I apply for a bus pass?
                    </button>
                </h2>
                <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#busPassFaqAccordion">
                    <div class="accordion-body text-secondary small">
                        To apply, simply register for an account (or sign in if already registered), navigate to your <strong>Applicant Dashboard</strong>, and click <strong>Apply for Pass</strong>. Choose your category (Student or Faculty), select your route and pass duration (30 or 90 days), upload your photo and identity documents, review the auto-calculated fare, and click Submit.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="faqHeading2">
                    <button class="accordion-button collapsed fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> How can I check my application status?
                    </button>
                </h2>
                <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#busPassFaqAccordion">
                    <div class="accordion-body text-secondary small">
                        You can check your status anytime by logging in and opening your <strong>Applicant Dashboard</strong> or the <strong>My Applications</strong> section. Your application will display a real-time status badge (Pending, Approved, or Rejected) along with submission dates and any administrative notes.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> Why is my application pending?
                    </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#busPassFaqAccordion">
                    <div class="accordion-body text-secondary small">
                        All bus pass applications undergo manual document verification by the transit administration desk to verify applicant enrollment and eligibility. Every submitted application remains <strong>Pending</strong> until an authorized administrator verifies your documents and marks it approved.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="faqHeading4">
                    <button class="accordion-button collapsed fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> What happens if my application is rejected?
                    </button>
                </h2>
                <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#busPassFaqAccordion">
                    <div class="accordion-body text-secondary small">
                        If your application is rejected, the administrator will provide a specific rejection reason explaining why (such as a blurry ID card photo or invalid document). You can read this feedback on your application page, correct the necessary information or documents, and submit a revised application.
                    </div>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="accordion-item border rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="faqHeading5">
                    <button class="accordion-button collapsed fw-bold text-navy" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> Where can I contact the administrator?
                    </button>
                </h2>
                <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#busPassFaqAccordion">
                    <div class="accordion-body text-secondary small">
                        You can reach out directly to the Transit Administration Desk using the <strong>Contact Administrator</strong> section below. You can send an email to our official administrator email address, call our transit helpline during business hours, or visit our desk at Central Transit Bhavan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Contact Administrator Section -->
    <section id="contact-admin">
        <div class="card card-custom border-primary p-4 p-md-5 shadow-sm">
            <div class="d-flex align-items-center mb-4">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3">
                    <i class="bi bi-headset fs-2"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-navy mb-1">Contact Transit Administrator</h3>
                    <p class="text-muted mb-0">Official transit helpdesk contact details for inquiries, document verification, and assistance.</p>
                </div>
            </div>

            @php
                $adminUser = $admin ?? $adminContact ?? \App\Models\User::where('role', 'admin')->first();
                $adminEmail = $adminUser?->email ?? 'admin@buspass.test';
                $adminPhone = $adminUser?->phone ?? '9876543210';
                $adminName = $adminUser?->name ?? 'System Administrator';
            @endphp

            <div class="row g-4">
                <!-- Email Contact Card -->
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-4 border h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-primary mb-3">
                                <i class="bi bi-envelope-at-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-1">Administrator Email</h5>
                            <p class="text-muted small mb-3">Direct email for pass verification support and route inquiries.</p>
                        </div>
                        <div>
                            <a href="mailto:{{ $adminEmail }}" class="btn btn-outline-primary btn-sm w-100 fw-bold">
                                <i class="bi bi-envelope-fill me-1"></i>{{ $adminEmail }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Telephone Contact Card -->
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-4 border h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-success mb-3">
                                <i class="bi bi-telephone-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-1">Telephone Helpline</h5>
                            <p class="text-muted small mb-3">Official transit telephone line for urgent applicant assistance.</p>
                        </div>
                        <div>
                            @if(!empty($adminPhone))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $adminPhone) }}" class="btn btn-outline-success btn-sm w-100 fw-bold">
                                    <i class="bi bi-telephone-outbound-fill me-1"></i>+91 {{ $adminPhone }}
                                </a>
                            @else
                                <div class="alert alert-warning py-1 px-2 mb-0 small text-center">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Phone not configured in Admin Profile
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Office Hours Card -->
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-4 border h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-warning mb-3">
                                <i class="bi bi-clock-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-1">Transit Office Hours</h5>
                            <p class="text-muted small mb-3">Helpdesk counter operating schedule for physical inquiries.</p>
                        </div>
                        <div class="p-2 bg-white rounded border small">
                            <div class="fw-semibold text-dark"><i class="bi bi-calendar-check text-primary me-1"></i>Monday &ndash; Saturday</div>
                            <div class="text-muted"><i class="bi bi-clock text-warning me-1"></i>9:00 AM &ndash; 6:00 PM IST</div>
                            <div class="text-muted mt-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Central Transit Bhavan, Station Road</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection