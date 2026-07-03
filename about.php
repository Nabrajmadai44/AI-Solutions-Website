<?php
/**
 * about.php
 * AI-Solutions — About Us Page
 */

$page_title = "About Us";
require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- ============================================================
     SECTION 1: PAGE HEADER
     ============================================================ -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item">
                            <a href="/AI-Solutions-Website/index.php">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
                <h1>About AI-Solutions</h1>
                <p class="text-white-50 mt-2" style="max-width:560px;">
                    Pioneering AI innovation from Kathmandu, Nepal — delivering intelligent
                    solutions to industries across the globe.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2: COMPANY STORY
     ============================================================ -->
<section style="padding:5rem 0; background:#0d1220;">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left: Text -->
            <div class="col-lg-7">
                <span class="section-label">Our Story</span>
                <div class="section-divider my-3"></div>
                <h2 class="section-title mb-4">About AI-Solutions</h2>

                <p class="text-muted lh-lg mb-3">
                    Founded in 2020 in the heart of Kathmandu, Nepal, AI-Solutions was born from
                    a shared conviction that artificial intelligence should not be the exclusive domain of
                    large enterprises with enormous budgets. Our founders — a team of data scientists,
                    software engineers, and business strategists — recognised that mid-market and
                    emerging-market businesses were being left behind in the AI revolution, and they set
                    out to change that.
                </p>

                <p class="text-muted lh-lg mb-3">
                    From our base in the North East of England, we have grown from a three-person start-up
                    into a dynamic team of over 25 AI specialists, serving clients across Nepal,
                    Europe, Asia, the Middle East, and the Americas. Our mission has remained unchanged:
                    to make enterprise-grade AI solutions accessible, affordable, and impactful for
                    organisations of every size.
                </p>

                <p class="text-muted lh-lg mb-4">
                    Today, AI-Solutions is recognised as one of Nepal's most innovative AI consultancies,
                    with a portfolio spanning automated customer service platforms, predictive analytics
                    engines, intelligent document processing systems, and rapid AI prototyping. We are
                    proud to call Kathmandu our home — a city with a bold entrepreneurial spirit and an
                    equally bold digital future.
                </p>

                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:rgba(37,99,235,0.06); border:1px solid rgba(37,99,235,0.12);">
                            <div class="fw-800 text-primary" style="font-size:2rem; font-weight:800;">2020</div>
                            <div class="text-muted small">Founded</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:rgba(37,99,235,0.06); border:1px solid rgba(37,99,235,0.12);">
                            <div class="fw-800 text-primary" style="font-size:2rem; font-weight:800;">25+</div>
                            <div class="text-muted small">Team Members</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:rgba(37,99,235,0.06); border:1px solid rgba(37,99,235,0.12);">
                            <div class="fw-800 text-primary" style="font-size:2rem; font-weight:800;">18+</div>
                            <div class="text-muted small">Countries Served</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Decorative -->
            <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center">
                <div style="
                    width:320px; height:380px;
                    background: linear-gradient(145deg, #0f172a, #1e3a8a);
                    border-radius:24px;
                    display:flex; flex-direction:column;
                    align-items:center; justify-content:center;
                    position:relative; overflow:hidden;
                    box-shadow: 0 20px 60px rgba(37,99,235,0.3);
                ">
                    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%, rgba(37,99,235,0.4) 0%, transparent 70%);"></div>
                    <i class="bi bi-building-fill-gear" style="font-size:7rem; color:rgba(255,255,255,0.15); position:absolute; bottom:-10px; right:-10px;"></i>
                    <i class="bi bi-geo-alt-fill text-primary fs-1 mb-3" style="position:relative;z-index:2;"></i>
                    <h4 class="text-white fw-bold text-center mb-1" style="position:relative;z-index:2;">Kathmandu, Nepal</h4>
                    <p class="text-white-50 text-center small px-3" style="position:relative;z-index:2;">
                        Innovation Park, SR5 3XB<br>
                        North East England
                    </p>
                    <div class="d-flex gap-2 mt-3" style="position:relative;z-index:2;">
                        <span class="badge bg-primary">AI Software</span>
                        <span class="badge bg-info text-dark">Prototyping</span>
                    </div>
                    <div class="d-flex gap-2 mt-2" style="position:relative;z-index:2;">
                        <span class="badge bg-success">Virtual Assistants</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 3: MISSION & VALUES
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">What Drives Us</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Our Mission &amp; Core Values</h2>
        </div>

        <div class="row g-4">

            <!-- Innovation -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4 text-center">
                    <div class="service-icon-wrapper mx-auto">
                        <i class="bi bi-lightbulb-fill fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Innovation</h4>
                    <p class="text-muted lh-lg">
                        We relentlessly pursue the frontier of AI and machine learning, investing in
                        continuous research to ensure our clients always have access to the most
                        advanced and effective solutions available.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Always Evolving</span>
                    </div>
                </div>
            </div>

            <!-- Integrity -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4 text-center">
                    <div class="service-icon-wrapper mx-auto">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Integrity</h4>
                    <p class="text-muted lh-lg">
                        We operate with complete transparency — in our pricing, our processes, and our
                        communication. Our clients trust us because we tell the truth, deliver on our
                        promises, and treat every project with the utmost professionalism.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Honest &amp; Transparent</span>
                    </div>
                </div>
            </div>

            <!-- Impact -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card card h-100 p-4 text-center">
                    <div class="service-icon-wrapper mx-auto">
                        <i class="bi bi-graph-up-arrow fs-2 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Impact</h4>
                    <p class="text-muted lh-lg">
                        We measure our success by the tangible results we create for our clients —
                        reduced costs, improved customer satisfaction, faster processes, and
                        competitive advantages that endure long after project delivery.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Results-Driven</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 4: TEAM
     ============================================================ -->
<section style="padding:5rem 0; background:#0d1220;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Our People</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Meet Our Team</h2>
            <p class="text-muted mt-2" style="max-width:520px; margin:0 auto;">
                Behind every AI-Solutions product is a passionate, world-class team committed
                to delivering excellence.
            </p>
        </div>

        <div class="row g-4">

            <!-- CEO -->
            <div class="col-lg-3 col-md-6">
                <div class="team-card h-100 p-4">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Nabraj Madai</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 mb-3">Chief Executive Officer</span>
                    <p class="text-muted small lh-lg">
                        Nabraj brings 15 years of technology leadership from Silicon Valley and London.
                        A visionary strategist, he founded AI-Solutions with the mission of democratising
                        artificial intelligence for businesses globally.
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="text-secondary"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>

            <!-- CTO -->
            <div class="col-lg-3 col-md-6">
                <div class="team-card h-100 p-4">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #0ea5e9, #0891b2);">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Dr. Bhupi Sharma</h5>
                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-1 mb-3">Chief Technology Officer</span>
                    <p class="text-muted small lh-lg">
                        Dr. Bhupi Sharma holds a PhD in Machine Learning from the University of Edinburgh. With
                        a background spanning deep learning, NLP, and computer vision, he leads AI-Solutions'
                        technical architecture and R&amp;D strategy.
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="text-secondary"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-github"></i></a>
                    </div>
                </div>
            </div>

            <!-- Lead Developer -->
            <div class="col-lg-3 col-md-6">
                <div class="team-card h-100 p-4">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Mrs. Navya</h5>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 mb-3">Lead Developer</span>
                    <p class="text-muted small lh-lg">
                        Navya is a full-stack engineer with specialisms in Python, cloud-native AI deployment,
                        and MLOps. She leads the engineering team in building scalable, production-ready
                        AI applications for clients worldwide.
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="text-secondary"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-github"></i></a>
                    </div>
                </div>
            </div>

            <!-- Virtual Assistant Specialist -->
            <div class="col-lg-3 col-md-6">
                <div class="team-card h-100 p-4">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Bigyan Patel</h5>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1 mb-3">VA Specialist</span>
                    <p class="text-muted small lh-lg">
                        Bigyan is our virtual assistant lead, with expertise in conversational AI design,
                        intent classification, and multi-lingual chatbot development. He has deployed
                        virtual assistant solutions for clients in healthcare, finance, and retail.
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="#" class="text-secondary"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>

        </div><!-- /.row -->

        <!-- CTA -->
        <div class="text-center mt-5">
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-primary px-5 py-3">
                <i class="bi bi-send-fill me-2"></i>Work With Our Team
            </a>
        </div>

    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
