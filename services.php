<?php
/**
 * services.php
 * AI-Solutions — Services Page
 */

$page_title = "Services";
require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- ============================================================
     SECTION 1: PAGE HEADER
     ============================================================ -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item">
                    <a href="/AI-Solutions-Website/index.php">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
        <h1>Our Services</h1>
        <p class="text-white-50 mt-2" style="max-width:580px;">
            Three specialised service pillars — designed to take your organisation from AI ambition to
            operational reality.
        </p>
    </div>
</section>

<!-- ============================================================
     SECTION 2a: SERVICE 1 — AI SOFTWARE SOLUTIONS
     ============================================================ -->
<section class="service-detail-section" id="ai-software">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Icon (left) -->
            <div class="col-lg-5 d-flex align-items-center justify-content-center">
                <div class="service-big-icon">
                    <i class="bi bi-cpu-fill text-primary"></i>
                </div>
            </div>

            <!-- Text (right) -->
            <div class="col-lg-7">
                <span class="section-label">Service 01</span>
                <div class="section-divider my-3"></div>
                <h2 class="section-title mb-4">AI Software Solutions</h2>

                <p class="text-muted lh-lg mb-3">
                    In today's fast-moving digital economy, businesses that harness the power of artificial
                    intelligence gain an insurmountable competitive edge. Our AI Software Solutions service
                    delivers fully bespoke, production-grade AI platforms engineered specifically around your
                    organisation's unique challenges, data assets, and operational objectives.
                </p>

                <p class="text-muted lh-lg mb-3">
                    We begin every engagement with a thorough discovery and data audit phase, ensuring that
                    the AI models we build are trained on high-quality, relevant data. Our machine learning
                    engineers then design, train, and optimise models — from classification and regression
                    to deep neural networks and large language model (LLM) fine-tuning — deploying them
                    into robust, cloud-native architectures that scale with your business.
                </p>

                <p class="text-muted lh-lg mb-4">
                    Whether you need an intelligent document processing pipeline, a real-time anomaly
                    detection system, a predictive analytics dashboard, or a fully integrated AI decision
                    engine embedded in your existing enterprise stack — we have the expertise to design,
                    build, and maintain it to the highest standards.
                </p>

                <h5 class="fw-bold mb-3">Key Features &amp; Capabilities</h5>
                <ul class="feature-list list-unstyled">
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0"></i>
                        <span>Custom machine learning model development &amp; training (supervised, unsupervised, reinforcement)</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0"></i>
                        <span>Natural language processing (NLP) — text classification, sentiment analysis, entity extraction</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0"></i>
                        <span>Real-time predictive analytics &amp; intelligent business dashboards</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0"></i>
                        <span>Enterprise system integration (CRM, ERP, BI platforms) via RESTful APIs</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0"></i>
                        <span>End-to-end MLOps pipeline — model monitoring, retraining, and version management</span>
                    </li>
                </ul>

                <a href="/AI-Solutions-Website/contact.php" class="btn btn-primary mt-4 px-4 py-3">
                    <i class="bi bi-send-fill me-2"></i>Request a Consultation
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2b: SERVICE 2 — VIRTUAL ASSISTANT SERVICES
     ============================================================ -->
<section class="service-detail-section" id="virtual-assistant">
    <div class="container">
        <div class="row align-items-center g-5 flex-lg-row-reverse">

            <!-- Icon (right on large screens) -->
            <div class="col-lg-5 d-flex align-items-center justify-content-center">
                <div class="service-big-icon" style="background: linear-gradient(135deg, rgba(6,182,212,0.12), rgba(14,165,233,0.1));">
                    <i class="bi bi-headset text-info"></i>
                </div>
            </div>

            <!-- Text (left) -->
            <div class="col-lg-7">
                <span class="section-label" style="color:#0ea5e9;">Service 02</span>
                <div class="section-divider my-3" style="background:linear-gradient(90deg,#0ea5e9,#06b6d4);"></div>
                <h2 class="section-title mb-4">Virtual Assistant Services</h2>

                <p class="text-muted lh-lg mb-3">
                    Modern customers expect instant, intelligent, and personalised support — 24 hours a day,
                    seven days a week. Our AI-powered Virtual Assistant Services make this a reality for
                    businesses of all sizes, delivering enterprise-grade conversational AI experiences without
                    the enterprise price tag.
                </p>

                <p class="text-muted lh-lg mb-3">
                    Our virtual assistants are built on advanced large language models and proprietary
                    intent-recognition frameworks, enabling them to understand complex, nuanced queries
                    and respond with accuracy that consistently exceeds 95%. We design each assistant with
                    your brand's tone of voice, your product catalogue, and your customer journey in mind —
                    resulting in interactions that feel genuinely natural, not robotic.
                </p>

                <p class="text-muted lh-lg mb-4">
                    Deployable across web chat, mobile apps, WhatsApp, SMS, Microsoft Teams, and custom
                    voice interfaces, our virtual assistants integrate seamlessly with your existing helpdesk,
                    ticketing, and CRM systems — creating a unified, data-rich customer service ecosystem
                    that improves with every interaction.
                </p>

                <h5 class="fw-bold mb-3">Key Features &amp; Capabilities</h5>
                <ul class="feature-list list-unstyled">
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <span>24/7 AI-powered customer query handling with &gt;95% intent recognition accuracy</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <span>Multi-channel deployment: web, mobile, WhatsApp, SMS, Teams, and voice interfaces</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <span>Multi-lingual support covering 30+ languages with real-time translation</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <span>Smart handoff to human agents with full conversation context transfer</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <span>Comprehensive analytics dashboard — conversation volumes, resolution rates, CSAT</span>
                    </li>
                </ul>

                <a href="/AI-Solutions-Website/contact.php" class="btn btn-info mt-4 px-4 py-3 text-white">
                    <i class="bi bi-send-fill me-2"></i>Schedule a Demo
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2c: SERVICE 3 — PROTOTYPING SOLUTIONS
     ============================================================ -->
<section class="service-detail-section" id="prototyping">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Icon (left) -->
            <div class="col-lg-5 d-flex align-items-center justify-content-center">
                <div class="service-big-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(5,150,105,0.1));">
                    <i class="bi bi-tools text-success"></i>
                </div>
            </div>

            <!-- Text (right) -->
            <div class="col-lg-7">
                <span class="section-label" style="color:#10b981;">Service 03</span>
                <div class="section-divider my-3" style="background:linear-gradient(90deg,#10b981,#06b6d4);"></div>
                <h2 class="section-title mb-4">Prototyping Solutions</h2>

                <p class="text-muted lh-lg mb-3">
                    The biggest risk in AI development is committing to full-scale build before validating
                    whether the concept works in the real world. Our Rapid Prototyping Solutions service
                    eliminates that risk — giving you a functional, demonstrable AI proof-of-concept in
                    as little as two weeks, at a fraction of the cost of a full development engagement.
                </p>

                <p class="text-muted lh-lg mb-3">
                    Whether you're preparing for an investor pitch, testing a product hypothesis with real
                    users, or evaluating the technical feasibility of an AI feature — our prototyping team
                    delivers polished, realistic demos that faithfully represent the end-product experience.
                    We use real or representative data, production-quality UI, and genuine AI functionality
                    so that what you see is what you'll get.
                </p>

                <p class="text-muted lh-lg mb-4">
                    Once your prototype is validated, we offer a seamless transition to full-scale development
                    — with all prototyping assets, code, and documentation carrying forward into production.
                    No wasted effort, no throwaway code. Our phased approach reduces both technical and
                    commercial risk while dramatically accelerating your time-to-market.
                </p>

                <h5 class="fw-bold mb-3">Key Features &amp; Capabilities</h5>
                <ul class="feature-list list-unstyled">
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                        <span>Rapid delivery of working AI prototypes in 2–6 weeks end-to-end</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                        <span>Investor-ready demos with production-quality UI and genuine AI functionality</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                        <span>Feasibility assessment &amp; technical architecture design before build commences</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                        <span>Agile sprint-based delivery with weekly demos and incorporated feedback</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                        <span>Full codebase handover with documentation — seamlessly transitions to production build</span>
                    </li>
                </ul>

                <a href="/AI-Solutions-Website/contact.php" class="btn btn-success mt-4 px-4 py-3 text-white">
                    <i class="bi bi-send-fill me-2"></i>Start Your Prototype
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 3: CTA
     ============================================================ -->
<section class="cta-section">
    <div class="container text-center">
        <div class="col-lg-7 mx-auto">
            <span class="badge text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">
                Let's Talk
            </span>
            <h2 class="fw-800 text-white mb-3" style="font-weight:800; font-size:clamp(1.8rem,4vw,2.6rem);">
                Ready to Explore What AI Can Do for Your Business?
            </h2>
            <p class="text-white-50 mb-5 lh-lg">
                Speak with one of our AI specialists today. We'll listen to your challenges and design
                a tailored solution that delivers measurable ROI.
            </p>
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow">
                <i class="bi bi-send-fill me-2"></i>Contact Us Now
            </a>
        </div>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
