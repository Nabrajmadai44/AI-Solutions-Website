<?php
/**
 * index.php
 * AI-Solutions — Home Page
 */

$page_title = "Home";
require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- ============================================================
     SECTION 1: HERO
     ============================================================ -->
<section class="hero-section">
    <!-- Decorative Orbs -->
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>

    <div class="container py-5">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-9 text-center text-lg-start">

                <!-- Badge -->
                <div class="hero-badge mb-4 fade-in-up" style="display:inline-flex;">
                    <i class="bi bi-stars"></i>
                    <span>AI-Powered Innovation from Kathmandu, Nepal</span>
                </div>

                <!-- Heading -->
                <h1 class="hero-title mb-4 fade-in-up fade-in-up-delay-1">
                    Innovating the<br>
                    Future with <span class="text-gradient">AI</span>
                </h1>

                <!-- Subheading -->
                <p class="hero-subtitle mb-5 fade-in-up fade-in-up-delay-2">
                    AI-Solutions empowers businesses worldwide with cutting-edge artificial intelligence —
                    from intelligent software platforms and virtual assistants to rapid prototyping.
                    We transform your ideas into production-ready AI products, faster than ever.
                </p>

                <!-- CTA Buttons -->
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start fade-in-up fade-in-up-delay-3">
                    <a href="/AI-Solutions-Website/contact.php"
                       class="btn btn-primary btn-lg px-4 py-3 shadow-lg">
                        <i class="bi bi-send-fill me-2"></i>Get In Touch
                    </a>
                    <a href="/AI-Solutions-Website/services.php"
                       class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="bi bi-grid-fill me-2"></i>Our Services
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="d-flex flex-wrap gap-4 mt-5 justify-content-center justify-content-lg-start fade-in-up fade-in-up-delay-4">
                    <div class="d-flex align-items-center gap-2 text-secondary">
                        <i class="bi bi-shield-check-fill text-primary"></i>
                        <small>GDPR Compliant</small>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-secondary">
                        <i class="bi bi-globe-europe-africa text-primary"></i>
                        <small>Global Clients</small>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-secondary">
                        <i class="bi bi-award-fill text-primary"></i>
                        <small>Award-Winning Team</small>
                    </div>
                </div>
            </div>


        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2: SERVICES OVERVIEW
     ============================================================ -->
<section class="py-6" style="padding: 5rem 0;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">What We Offer</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Solutions Built for the AI Era</h2>
            <p class="text-muted mt-2" style="max-width:560px; margin:0 auto;">
                From intelligent software to virtual agents and prototype development —
                we deliver end-to-end AI solutions tailored to your business goals.
            </p>
        </div>

        <div class="row g-4">

            <!-- Card 1: AI Software Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-cpu-fill fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-700 mb-2" style="font-weight:700;">AI Software Solutions</h4>
                    <p class="text-muted lh-lg">
                        We design and build bespoke AI-powered software platforms that automate complex
                        workflows, extract deep insights from your data, and supercharge operational efficiency.
                    </p>
                    <a href="/AI-Solutions-Website/services.php#ai-software"
                       class="btn btn-outline-primary btn-sm mt-auto align-self-start">
                        Learn More <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: Virtual Assistant Services -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-headset fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-700 mb-2" style="font-weight:700;">Virtual Assistant Services</h4>
                    <p class="text-muted lh-lg">
                        Our AI virtual assistants deliver intelligent, 24/7 customer engagement —
                        handling queries, booking systems, and support tickets with human-like accuracy.
                    </p>
                    <a href="/AI-Solutions-Website/services.php#virtual-assistant"
                       class="btn btn-outline-primary btn-sm mt-auto align-self-start">
                        Learn More <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Card 3: Prototyping Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-tools fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-700 mb-2" style="font-weight:700;">Prototyping Solutions</h4>
                    <p class="text-muted lh-lg">
                        From concept to working prototype in weeks — we rapid-build proof-of-concept
                        AI demos that validate your ideas and impress investors before full development.
                    </p>
                    <a href="/AI-Solutions-Website/services.php#prototyping"
                       class="btn btn-outline-primary btn-sm mt-auto align-self-start">
                        Learn More <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div><!-- /.row -->

        <div class="text-center mt-5">
            <a href="/AI-Solutions-Website/services.php" class="btn btn-primary px-5 py-3">
                <i class="bi bi-grid-fill me-2"></i>View All Services
            </a>
        </div>

    </div>
</section>

<!-- ============================================================
     SECTION 3: WHY CHOOSE US
     ============================================================ -->
<section style="padding: 5rem 0; background:#0d1220; position:relative; overflow:hidden;">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left: Text -->
            <div class="col-lg-6">
                <span class="section-label">Why Choose Us</span>
                <div class="section-divider my-3"></div>
                <h2 class="section-title mb-4">
                    The AI Partner Your Business Deserves
                </h2>
                <p class="text-muted lh-lg mb-4">
                    We're not just a software vendor — we're your strategic AI partner. At AI-Solutions,
                    we combine deep technical expertise with a genuine understanding of business operations
                    to deliver solutions that create measurable, lasting impact.
                </p>

                <ul class="list-unstyled">
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <i class="bi bi-check-circle-fill text-primary why-us-check fs-5 mt-1"></i>
                        <div>
                            <strong>Proven AI Expertise</strong>
                            <p class="text-muted small mb-0">Our team holds advanced qualifications in machine learning, NLP, and computer vision with real-world delivery experience.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <i class="bi bi-check-circle-fill text-primary why-us-check fs-5 mt-1"></i>
                        <div>
                            <strong>Rapid Time-to-Value</strong>
                            <p class="text-muted small mb-0">We deliver working prototypes in weeks, not months — so you can validate, iterate, and launch faster than the competition.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <i class="bi bi-check-circle-fill text-primary why-us-check fs-5 mt-1"></i>
                        <div>
                            <strong>Transparent &amp; Collaborative</strong>
                            <p class="text-muted small mb-0">No hidden costs, no jargon. We work alongside your team with clear communication and full project visibility at every stage.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-check-circle-fill text-primary why-us-check fs-5 mt-1"></i>
                        <div>
                            <strong>Global Reach, Local Values</strong>
                            <p class="text-muted small mb-0">Headquartered in Tinkune, Kathmandu, Nepal, we serve clients across Asia, the Middle East, Europe, and the Americas with consistent excellence.</p>
                        </div>
                    </li>
                </ul>

                <a href="/AI-Solutions-Website/about.php" class="btn btn-primary mt-4 px-4 py-3">
                    <i class="bi bi-info-circle-fill me-2"></i>Learn More About Us
                </a>
            </div>

            <!-- Right: Decorative Icon -->
            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center" style="position:relative;">
                <div style="position:relative; z-index:2;">
                    <div style="
                        width:380px; height:340px;
                        border-radius:20px;
                        border: 1px solid rgba(212,168,71,0.25);
                        overflow:hidden;
                        box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(212,168,71,0.1);
                    ">
                        <img src="/AI-Solutions-Website/images/image.jpg"
                             alt="AI Solutions at Work"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <!-- Floating stat bubbles -->
                    <div class="position-absolute rounded-3 p-3" style="top:-20px; right:-30px; min-width:130px; background:#111827; border:1px solid rgba(212,168,71,0.25); box-shadow:0 8px 24px rgba(0,0,0,0.4);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <div>
                                <div class="fw-bold text-white" style="font-size:1.2rem;">4.9/5</div>
                                <div class="text-muted" style="font-size:0.7rem;">Client Rating</div>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute rounded-3 p-3" style="bottom:-20px; left:-30px; min-width:140px; background:#111827; border:1px solid rgba(212,168,71,0.25); box-shadow:0 8px 24px rgba(0,0,0,0.4);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-primary fs-4"></i>
                            <div>
                                <div class="fw-bold text-white" style="font-size:1.2rem;">50+</div>
                                <div class="text-muted" style="font-size:0.7rem;">Happy Clients</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 4: STATS BAR
     ============================================================ -->
<section class="stats-bar">
    <div class="container">
        <div class="row g-4">

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-number" data-count="50" data-suffix="+">50+</div>
                    <div class="stat-label">Clients Worldwide</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-number" data-count="100" data-suffix="+">100+</div>
                    <div class="stat-label">Projects Delivered</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-number" data-count="5" data-suffix="+">5+</div>
                    <div class="stat-label">Years of Innovation</div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 5: CALL TO ACTION
     ============================================================ -->
<section class="cta-section">
    <div class="container text-center">
        <div class="col-lg-7 mx-auto">
            <span class="badge text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">
                Ready to Get Started?
            </span>
            <h2 class="fw-800 text-white mb-3" style="font-weight:800; font-size:clamp(1.8rem,4vw,2.6rem);">
                Let's Build Your AI Solution Today
            </h2>
            <p class="text-white-50 mb-5 lh-lg" style="font-size:1.05rem;">
                Whether you need an intelligent software platform, a virtual assistant, or a rapid prototype
                to pitch to investors — our expert team is ready to turn your vision into reality.
            </p>
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow">
                <i class="bi bi-send-fill me-2"></i>Contact Us Now
            </a>
        </div>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
