<?php
/**
 * contact.php
 * AI-Solutions — Contact Us Page
 * Full form with PHP/PDO validation + sanitisation + insert
 */

$page_title = "Contact Us";
require_once __DIR__ . '/config/db.php';

// ----------------------------------------------------------------
// Backend: Handle POST submission
// ----------------------------------------------------------------
$success_message = '';
$error_messages  = [];
$form_data       = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitise all inputs
    $full_name    = trim(htmlspecialchars($_POST['full_name']    ?? ''));
    $email        = trim(htmlspecialchars($_POST['email']        ?? ''));
    $phone        = trim(htmlspecialchars($_POST['phone']        ?? ''));
    $company_name = trim(htmlspecialchars($_POST['company_name'] ?? ''));
    $country      = trim(htmlspecialchars($_POST['country']      ?? ''));
    $job_title    = trim(htmlspecialchars($_POST['job_title']    ?? ''));
    $job_details  = trim(htmlspecialchars($_POST['job_details']  ?? ''));

    // Repopulate on validation failure
    $form_data = compact(
        'full_name', 'email', 'phone',
        'company_name', 'country', 'job_title', 'job_details'
    );

    // ------ Validation ------
    if (empty($full_name)) {
        $error_messages[] = 'Full name is required.';
    } elseif (strlen($full_name) > 100) {
        $error_messages[] = 'Full name must be 100 characters or fewer.';
    }

    if (empty($email)) {
        $error_messages[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_messages[] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 150) {
        $error_messages[] = 'Email address is too long (max 150 characters).';
    }

    // Phone format validation (if provided): allow + digits spaces dashes brackets
    if (!empty($phone) && !preg_match('/^[\+\d\s\-\(\)]{7,20}$/', $phone)) {
        $error_messages[] = 'Phone number format is invalid (digits, spaces, +, -, brackets only; 7–20 characters).';
    }

    if (empty($job_details)) {
        $error_messages[] = 'Job details / project description is required.';
    }

    // ------ Insert if valid ------
    if (empty($error_messages)) {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare(
                "INSERT INTO contact_inquiries
                    (full_name, email, phone, company_name, country, job_title, job_details)
                 VALUES
                    (:full_name, :email, :phone, :company_name, :country, :job_title, :job_details)"
            );

            $stmt->execute([
                ':full_name'    => $full_name,
                ':email'        => $email,
                ':phone'        => !empty($phone)        ? $phone        : null,
                ':company_name' => !empty($company_name) ? $company_name : null,
                ':country'      => !empty($country)      ? $country      : null,
                ':job_title'    => !empty($job_title)    ? $job_title    : null,
                ':job_details'  => $job_details,
            ]);

            $success_message = "Thank you, {$full_name}! Your inquiry has been received. Our team will be in touch within 24 hours.";
            $form_data = []; // Clear form after successful submission

        } catch (PDOException $e) {
            $error_messages[] = 'A server error occurred while submitting your inquiry. Please try again or email us directly at info@ai-solutions.com.';
            // error_log($e->getMessage());
        }
    }
}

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
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
            </ol>
        </nav>
        <h1>Contact Us</h1>
        <p class="text-white-50 mt-2" style="max-width:600px;">
            Ready to explore what AI can do for your organisation? Submit your inquiry below
            and an AI-Solutions specialist will respond within one business day.
        </p>
    </div>
</section>

<!-- ============================================================
     SECTION 2: TWO-COLUMN LAYOUT
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">
        <div class="row g-5">

            <!-- ================================================
                 LEFT COLUMN (col-lg-8): Contact Form
                 ================================================ -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm" style="border-radius:20px; overflow:hidden;">

                    <!-- Card Header -->
                    <div style="
                        background: linear-gradient(135deg, #0f172a, #1e3a8a);
                        padding:1.75rem;
                    ">
                        <h4 class="text-white fw-bold mb-1">
                            <i class="bi bi-envelope-fill text-primary me-2"></i>Submit Your Inquiry
                        </h4>
                        <p class="text-white-50 small mb-0">
                            Fields marked with <span class="text-danger">*</span> are required.
                            All data is handled in accordance with our Privacy Policy.
                        </p>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        <!-- Success Message -->
                        <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex gap-3" role="alert">
                            <i class="bi bi-check-circle-fill fs-4 flex-shrink-0 mt-1"></i>
                            <div>
                                <strong>Inquiry Submitted!</strong><br>
                                <?php echo htmlspecialchars($success_message); ?>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Error Messages -->
                        <?php if (!empty($error_messages)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2 ps-3">
                                <?php foreach ($error_messages as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Contact Form -->
                        <form method="POST"
                              action="/AI-Solutions-Website/contact.php"
                              novalidate
                              id="contactForm">

                            <!-- Row 1: Full Name + Email -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label fw-semibold">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-person text-primary"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control border-start-0"
                                               id="full_name"
                                               name="full_name"
                                               placeholder="e.g. Nabraj Madai"
                                               value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                                               required
                                               maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-envelope text-primary"></i>
                                        </span>
                                        <input type="email"
                                               class="form-control border-start-0"
                                               id="email"
                                               name="email"
                                               placeholder="you@company.com"
                                               value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                                               required
                                               maxlength="150">
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Phone + Company -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">
                                        Phone Number
                                        <span class="text-muted fw-normal">(optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-telephone text-primary"></i>
                                        </span>
                                        <input type="tel"
                                               class="form-control border-start-0"
                                               id="phone"
                                               name="phone"
                                               placeholder="+977 9806438442"
                                               value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
                                               maxlength="20">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="company_name" class="form-label fw-semibold">
                                        Company Name
                                        <span class="text-muted fw-normal">(optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-building text-primary"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control border-start-0"
                                               id="company_name"
                                               name="company_name"
                                               placeholder="Your Organisation"
                                               value="<?php echo htmlspecialchars($form_data['company_name'] ?? ''); ?>"
                                               maxlength="150">
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Country + Job Title -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="country" class="form-label fw-semibold">
                                        Country
                                        <span class="text-muted fw-normal">(optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-globe-europe-africa text-primary"></i>
                                        </span>
                                        <select class="form-select border-start-0"
                                                id="country"
                                                name="country">
                                            <option value="" <?php echo empty($form_data['country']) ? 'selected' : ''; ?>>
                                                Select your country...
                                            </option>
                                            <?php
                                            $countries = [
                                                'United Kingdom', 'United States', 'India',
                                                'UAE', 'Australia', 'Canada',
                                                'Germany', 'France', 'Singapore', 'Other'
                                            ];
                                            foreach ($countries as $c):
                                                $selected = (isset($form_data['country']) && $form_data['country'] === $c) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $selected; ?>>
                                                <?php echo htmlspecialchars($c); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="job_title" class="form-label fw-semibold">
                                        Job Title
                                        <span class="text-muted fw-normal">(optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-briefcase text-primary"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control border-start-0"
                                               id="job_title"
                                               name="job_title"
                                               placeholder="e.g. Head of Digital Transformation"
                                               value="<?php echo htmlspecialchars($form_data['job_title'] ?? ''); ?>"
                                               maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <!-- Row 4: Job Details -->
                            <div class="mb-4">
                                <label for="job_details" class="form-label fw-semibold">
                                    Project / Job Details <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control"
                                          id="job_details"
                                          name="job_details"
                                          rows="5"
                                          required
                                          placeholder="Describe your project, requirements, timelines, or any specific questions you have for our team..."><?php echo htmlspecialchars($form_data['job_details'] ?? ''); ?></textarea>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    The more detail you provide, the better we can tailor our response.
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="d-flex justify-content-end">
                                <button type="submit"
                                        class="btn btn-primary btn-lg px-5 py-3 fw-semibold"
                                        id="contactSubmitBtn">
                                    <i class="bi bi-send-fill me-2"></i>Submit Inquiry
                                </button>
                            </div>

                        </form>
                    </div>
                </div><!-- /.card -->

            </div><!-- /LEFT COLUMN -->

            <!-- ================================================
                 RIGHT COLUMN (col-lg-4): Contact Info
                 ================================================ -->
            <div class="col-lg-4">

                <!-- Contact Info Card -->
                <div class="contact-info-card p-4 mb-4">
                    <h5 class="fw-bold text-white mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>Contact Information
                    </h5>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-geo-alt-fill text-white"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Office Address</div>
                            <div class="text-white-50 small">
                                14 Innovation Park,<br>
                                Kathmandu, Nepal
                                United Kingdom
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-envelope-fill text-white"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Email</div>
                            <a href="mailto:info@ai-solutions.com"
                               class="text-white-50 small text-decoration-none">
                                info@ai-solutions.com
                            </a>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-telephone-fill text-white"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Phone</div>
                            <a href="tel:+9779806438442"
                               class="text-white-50 small text-decoration-none">
                                +977 9806438442
                            </a>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-clock-fill text-white"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-white mb-1">Opening Hours</div>
                            <div class="text-white-50 small">
                                Monday – Friday<br>
                                9:00 AM – 5:00 PM (GMT)
                            </div>
                        </div>
                    </div>

                </div><!-- /.contact-info-card -->

                <!-- Response Promise -->
                <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Our Promise to You
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">We respond to every inquiry within <strong>24 business hours</strong></span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">Initial consultations are <strong>completely free</strong> — no obligation</span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">Your data is handled securely and <strong>never shared</strong> with third parties</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                            <span class="small text-muted">You'll be connected with a <strong>specialist</strong> who understands your industry</span>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="card border-0 shadow-sm p-4 mt-4" style="border-radius:16px;">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-share-fill text-primary me-2"></i>Connect With Us
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-linkedin me-1"></i>LinkedIn
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-twitter-x me-1"></i>X (Twitter)
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-youtube me-1"></i>YouTube
                        </a>
                        <a href="#" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-github me-1"></i>GitHub
                        </a>
                    </div>
                </div>

            </div><!-- /RIGHT COLUMN -->

        </div><!-- /.row -->
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
