<?php
/**
 * contact_confirmation.php
 * AI-Solutions — Contact Form Submission Confirmation Page
 */

$page_title = "Message Sent — Thank You";
require_once __DIR__ . '/includes/header.php';
?>

<main>

<section style="min-height:70vh;display:flex;align-items:center;padding:5rem 0;background:linear-gradient(135deg,#f8fafc 0%,#eff6ff 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">

                <!-- Success Icon -->
                <div style="width:110px;height:110px;border-radius:50%;background:linear-gradient(135deg,#10b981,#06b6d4);display:flex;align-items:center;justify-content:center;margin:0 auto 2rem;box-shadow:0 20px 60px rgba(16,185,129,0.3);animation:float 3s ease-in-out infinite;">
                    <i class="bi bi-check-lg" style="font-size:3.5rem;color:#fff;"></i>
                </div>

                <h1 class="fw-bold mb-3" style="font-size:clamp(1.75rem,4vw,2.5rem);color:#f0f4f8;">
                    Message Sent — Thank You!
                </h1>
                <p class="text-muted lh-lg mb-5" style="font-size:1.05rem;max-width:520px;margin:0 auto;">
                    We have received your enquiry and a member of our team will respond within <strong>4 business hours</strong>.
                    We look forward to discussing how AI-Solutions can help your organisation.
                </p>

                <!-- What Happens Next -->
                <div class="text-start p-4 rounded-3 border mb-5" style="background:#111827;max-width:520px;margin:0 auto;">
                    <h6 class="fw-bold mb-4 text-center"><i class="bi bi-clock-history me-2 text-primary"></i>What Happens Next</h6>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div style="width:32px;height:32px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;color:#2563eb;font-size:.85rem;">1</div>
                        <div>
                            <div class="fw-semibold" style="font-size:.92rem;">Confirmation Email</div>
                            <div class="text-muted small">Check your inbox — we have sent a confirmation of your enquiry.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div style="width:32px;height:32px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;color:#2563eb;font-size:.85rem;">2</div>
                        <div>
                            <div class="fw-semibold" style="font-size:.92rem;">Team Review</div>
                            <div class="text-muted small">Our relevant specialist will review your enquiry and prepare a personalised response.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:32px;height:32px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;color:#2563eb;font-size:.85rem;">3</div>
                        <div>
                            <div class="fw-semibold" style="font-size:.92rem;">We Will Be In Touch</div>
                            <div class="text-muted small">Expect a response within 4 business hours, or by the next business day at the latest.</div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="/AI-Solutions-Website/index.php" class="btn btn-primary btn-lg px-5 py-3 fw-semibold shadow-sm">
                        <i class="bi bi-house-fill me-2"></i>Go to Homepage
                    </a>
                    <a href="/AI-Solutions-Website/articles.php" class="btn btn-outline-primary btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-newspaper me-2"></i>Read Our Articles
                    </a>
                    <a href="/AI-Solutions-Website/schedule_demo.php" class="btn btn-outline-secondary btn-lg px-4 py-3 fw-semibold">
                        <i class="bi bi-calendar-check me-2"></i>Book a Demo
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

</main>

<style>
@keyframes float {
    0%,100% { transform:translateY(0); }
    50%      { transform:translateY(-10px); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
