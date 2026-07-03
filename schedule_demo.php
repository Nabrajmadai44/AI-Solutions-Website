<?php
/**
 * schedule_demo.php
 * AI-Solutions — Schedule a Demo Page
 */

$page_title = "Schedule a Demo";
require_once __DIR__ . '/config/db.php';

$success_message = '';
$error_messages  = [];
$form_data       = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name      = trim(htmlspecialchars($_POST['full_name']      ?? ''));
    $email          = trim(htmlspecialchars($_POST['email']          ?? ''));
    $phone          = trim(htmlspecialchars($_POST['phone']          ?? ''));
    $company_name   = trim(htmlspecialchars($_POST['company_name']   ?? ''));
    $country        = trim(htmlspecialchars($_POST['country']        ?? ''));
    $interest       = trim(htmlspecialchars($_POST['interest']       ?? ''));
    $preferred_date = trim($_POST['preferred_date'] ?? '');
    $message        = trim(htmlspecialchars($_POST['message']        ?? ''));

    $form_data = compact('full_name','email','phone','company_name','country','interest','preferred_date','message');

    // Validate
    if (empty($full_name))                                   $error_messages[] = 'Full name is required.';
    if (empty($email))                                       $error_messages[] = 'Email address is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))      $error_messages[] = 'Please enter a valid email address.';
    if (empty($interest))                                    $error_messages[] = 'Please select what you are interested in.';
    if (!empty($preferred_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferred_date)) {
        $error_messages[] = 'Preferred date format is invalid.';
        $preferred_date   = null;
    }

    if (empty($error_messages)) {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare(
                "INSERT INTO demo_requests
                    (full_name, email, phone, company_name, country, interest, preferred_date, message)
                 VALUES
                    (:full_name, :email, :phone, :company_name, :country, :interest, :preferred_date, :message)"
            );
            $stmt->execute([
                ':full_name'      => $full_name,
                ':email'          => $email,
                ':phone'          => !empty($phone)          ? $phone          : null,
                ':company_name'   => !empty($company_name)   ? $company_name   : null,
                ':country'        => !empty($country)        ? $country        : null,
                ':interest'       => $interest,
                ':preferred_date' => !empty($preferred_date) ? $preferred_date : null,
                ':message'        => !empty($message)        ? $message        : null,
            ]);
            $success_message = "Thank you, {$full_name}! Your demo request has been received. Our team will confirm your booking within 4 business hours.";
            $form_data = [];
        } catch (PDOException $e) {
            $error_messages[] = 'A server error occurred. Please try again or contact us directly.';
        }
    }
}

$countries = ['United Kingdom','United States','India','UAE','Australia','Canada','Germany','France','Singapore','Other'];
$interests = ['AI Software Solutions','Virtual Assistant Services','Prototyping Solutions','General Enquiry'];

require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Schedule a Demo</li>
            </ol>
        </nav>
        <h1>Schedule a Demo</h1>
        <p class="text-white-50 mt-2" style="max-width:580px;">
            Book a personalised demonstration of our AI solutions with our expert team.
            All demos are free with no obligation.
        </p>
    </div>
</section>

<!-- TWO-COLUMN LAYOUT -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">
        <div class="row g-5">

            <!-- LEFT: Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
                    <div style="background:linear-gradient(135deg,#0f172a,#1e3a8a);padding:1.75rem;">
                        <h4 class="text-white fw-bold mb-1">
                            <i class="bi bi-calendar-check-fill text-primary me-2"></i>Request Your Demo
                        </h4>
                        <p class="text-white-50 small mb-0">Fields marked <span class="text-danger">*</span> are required.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">

                        <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex gap-3" role="alert">
                            <i class="bi bi-check-circle-fill fs-4 flex-shrink-0 mt-1"></i>
                            <div><strong>Request Received!</strong><br><?php echo htmlspecialchars($success_message); ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($error_messages)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Please correct:</strong>
                            <ul class="mb-0 mt-2 ps-3"><?php foreach ($error_messages as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="/AI-Solutions-Website/schedule_demo.php" novalidate id="demoForm">

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-person text-primary"></i></span>
                                        <input type="text" class="form-control border-start-0" id="full_name" name="full_name" required maxlength="100"
                                               placeholder="e.g. James Hartwell"
                                               value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                                        <input type="email" class="form-control border-start-0" id="email" name="email" required maxlength="150"
                                               placeholder="you@company.com"
                                               value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Phone <span class="text-muted fw-normal">(optional)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-telephone text-primary"></i></span>
                                        <input type="tel" class="form-control border-start-0" id="phone" name="phone" maxlength="20"
                                               placeholder="+44 7911 123456"
                                               value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="company_name" class="form-label fw-semibold">Company <span class="text-muted fw-normal">(optional)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-building text-primary"></i></span>
                                        <input type="text" class="form-control border-start-0" id="company_name" name="company_name" maxlength="150"
                                               placeholder="Your Organisation"
                                               value="<?php echo htmlspecialchars($form_data['company_name'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="country" class="form-label fw-semibold">Country <span class="text-muted fw-normal">(optional)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-globe-europe-africa text-primary"></i></span>
                                        <select class="form-select border-start-0" id="country" name="country">
                                            <option value="">Select country...</option>
                                            <?php foreach ($countries as $c): ?>
                                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo (($form_data['country'] ?? '') === $c) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($c); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="interest" class="form-label fw-semibold">I Am Interested In <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lightbulb text-primary"></i></span>
                                        <select class="form-select border-start-0" id="interest" name="interest" required>
                                            <option value="">Select an area...</option>
                                            <?php foreach ($interests as $int): ?>
                                            <option value="<?php echo htmlspecialchars($int); ?>" <?php echo (($form_data['interest'] ?? '') === $int) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($int); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="preferred_date" class="form-label fw-semibold">Preferred Demo Date <span class="text-muted fw-normal">(optional)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-calendar3 text-primary"></i></span>
                                    <input type="date" class="form-control border-start-0" id="preferred_date" name="preferred_date"
                                           min="<?php echo date('Y-m-d'); ?>"
                                           value="<?php echo htmlspecialchars($form_data['preferred_date'] ?? ''); ?>">
                                </div>
                                <div class="form-text">Demos conducted via Zoom or Microsoft Teams.</div>
                            </div>

                            <div class="mb-4">
                                <label for="message" class="form-label fw-semibold">Additional Message <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea class="form-control" id="message" name="message" rows="4"
                                          placeholder="Tell us about your specific requirements, industry, or any questions you have..."><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 fw-semibold">
                                    <i class="bi bi-calendar-check me-2"></i>Request Demo
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div><!-- /LEFT -->

            <!-- RIGHT: Info Card -->
            <div class="col-lg-4">
                <div class="contact-info-card p-4 mb-4">
                    <h5 class="fw-bold text-white mb-4"><i class="bi bi-display me-2"></i>What to Expect</h5>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-display text-white"></i></div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Live Product Demonstration</div>
                            <div class="text-white-50 small">We walk you through a live demo of our AI solutions tailored to your industry and use case.</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-chat-dots-fill text-white"></i></div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Q&amp;A Session</div>
                            <div class="text-white-50 small">Ask our technical team anything about capabilities, integrations, pricing, and timelines.</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-file-earmark-text text-white"></i></div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Custom Proposal</div>
                            <div class="text-white-50 small">We follow up with a detailed proposal and pricing tailored to your specific requirements.</div>
                        </div>
                    </div>

                    <div class="border-top border-secondary mt-3 pt-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-clock-fill text-primary mt-1 flex-shrink-0"></i>
                            <p class="text-white-50 small mb-0">
                                We typically confirm demo bookings within <strong class="text-white">4 business hours</strong>.
                                Demos are conducted via Zoom or Microsoft Teams at a time that suits you.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Why Book a Demo?</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">See our AI platforms working <strong>live</strong> on real scenarios</span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">Get answers from <strong>our engineers</strong> — not just a sales pitch</span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">Demos are <strong>completely free</strong> with no obligation</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">Walk away with a <strong>custom proposal</strong> for your business</span>
                        </li>
                    </ul>
                </div>
            </div><!-- /RIGHT -->

        </div>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
