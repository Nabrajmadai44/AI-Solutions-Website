<?php
/**
 * 404.php
 * AI-Solutions — Custom 404 Not Found Page
 */

http_response_code(404);
$page_title = "Page Not Found";

require_once __DIR__ . '/includes/header.php';
?>

<main>

<section style="min-height:70vh;display:flex;align-items:center;padding:5rem 0;background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7">

                <!-- Animated 404 -->
                <div style="position:relative;margin-bottom:2.5rem;">
                    <div style="font-size:clamp(7rem,18vw,12rem);font-weight:900;line-height:1;background:linear-gradient(135deg,#2563eb,#06b6d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:-4px;opacity:0.15;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:100%;">404</div>
                    <div style="position:relative;z-index:2;">
                        <div style="width:120px;height:120px;border-radius:50%;background:linear-gradient(135deg,#b8902e,#d4a847);display:flex;align-items:center;justify-content:center;margin:0 auto 2rem;box-shadow:0 20px 60px rgba(212,168,71,0.35);animation:float 3s ease-in-out infinite;">
                                <img src="/AI-Solutions-Website/images/logo.jpg" alt="AI-Solutions" style="width:80px;height:80px;object-fit:contain;border-radius:50%;">
                            </div>
                        <h1 class="fw-bold mb-3" style="font-size:clamp(1.75rem,4vw,2.5rem);color:#f0f4f8;">Oops — Page Not Found</h1>
                        <p class="text-muted lh-lg mb-4" style="font-size:1.1rem;max-width:480px;margin:0 auto;">
                            Our AI couldn't locate the page you're looking for. It may have been moved, renamed, or never existed.
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap gap-3 justify-content-center mb-5">
                    <a href="/AI-Solutions-Website/index.php" class="btn btn-primary btn-lg px-5 py-3 fw-semibold shadow-sm">
                        <i class="bi bi-house-fill me-2"></i>Go to Homepage
                    </a>
                    <a href="/AI-Solutions-Website/contact.php" class="btn btn-outline-primary btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-send me-2"></i>Contact Us
                    </a>
                    <a href="javascript:history.back();" class="btn btn-outline-secondary btn-lg px-4 py-3 fw-semibold">
                        <i class="bi bi-arrow-left me-2"></i>Go Back
                    </a>
                </div>

                <!-- Quick Links -->
                <div class="p-4 rounded-3 border" style="background:#0d1220;max-width:500px;margin:0 auto;">
                    <p class="fw-semibold mb-3 text-muted small text-uppercase" style="letter-spacing:.5px;">Or try one of these popular pages:</p>
                    <div class="row g-2">
                        <div class="col-6"><a href="/AI-Solutions-Website/about.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-building me-1"></i>About Us</a></div>
                        <div class="col-6"><a href="/AI-Solutions-Website/services.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-cpu me-1"></i>Services</a></div>
                        <div class="col-6"><a href="/AI-Solutions-Website/articles.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-newspaper me-1"></i>Articles</a></div>
                        <div class="col-6"><a href="/AI-Solutions-Website/projects.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-kanban me-1"></i>Projects</a></div>
                        <div class="col-6"><a href="/AI-Solutions-Website/events.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-calendar-event me-1"></i>Events</a></div>
                        <div class="col-6"><a href="/AI-Solutions-Website/schedule_demo.php" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-calendar-check me-1"></i>Book a Demo</a></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

</main>

<style>
@keyframes float {
    0%,100% { transform:translateY(0); }
    50%      { transform:translateY(-12px); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
