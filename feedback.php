<?php
/**
 * feedback.php
 * AI-Solutions — Feedback Page
 * Handles feedback form submission + displays recent feedback from DB
 */

$page_title = "Feedback";
require_once __DIR__ . '/config/db.php';

// ----------------------------------------------------------------
// Backend: Handle POST submission
// ----------------------------------------------------------------
$success_message = '';
$error_messages  = [];
$form_data       = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitise inputs
    $customer_name = trim(htmlspecialchars($_POST['customer_name'] ?? ''));
    $email         = trim(htmlspecialchars($_POST['email'] ?? ''));
    $rating        = (int) ($_POST['rating'] ?? 0);
    $comments      = trim(htmlspecialchars($_POST['comments'] ?? ''));

    // Repopulate on error
    $form_data = [
        'customer_name' => $customer_name,
        'email'         => $email,
        'rating'        => $rating,
        'comments'      => $comments,
    ];

    // Validate
    if (empty($customer_name)) {
        $error_messages[] = 'Your name is required.';
    } elseif (strlen($customer_name) > 100) {
        $error_messages[] = 'Name must be 100 characters or fewer.';
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_messages[] = 'Please enter a valid email address.';
    }

    if ($rating < 1 || $rating > 5) {
        $error_messages[] = 'Please select a star rating between 1 and 5.';
    }

    // Insert if valid
    if (empty($error_messages)) {
        try {
            $pdo = getDBConnection();

            $stmt = $pdo->prepare(
                "INSERT INTO feedback (customer_name, email, rating, comments)
                 VALUES (:customer_name, :email, :rating, :comments)"
            );

            $stmt->execute([
                ':customer_name' => $customer_name,
                ':email'         => !empty($email) ? $email : null,
                ':rating'        => $rating,
                ':comments'      => !empty($comments) ? $comments : null,
            ]);

            $success_message = "Thank you, {$customer_name}! Your feedback has been submitted successfully.";
            $form_data = []; // Clear form after success

        } catch (PDOException $e) {
            $error_messages[] = 'A database error occurred. Please try again later.';
            // Log: error_log($e->getMessage());
        }
    }
}

// ----------------------------------------------------------------
// Fetch recent feedback for display (last 6 rows)
// ----------------------------------------------------------------
$recent_feedback = [];
try {
    $pdo   = getDBConnection();
    $stmt  = $pdo->prepare(
        "SELECT customer_name, rating, comments, submitted_at
         FROM feedback
         ORDER BY submitted_at DESC
         LIMIT 6"
    );
    $stmt->execute();
    $recent_feedback = $stmt->fetchAll();
} catch (PDOException $e) {
    // Silently fail — show empty state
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
                <li class="breadcrumb-item active" aria-current="page">Feedback</li>
            </ol>
        </nav>
        <h1>Share Your Feedback</h1>
        <p class="text-white-50 mt-2" style="max-width:560px;">
            Your experience matters to us. Rate our services and let us know how we can
            continue to improve.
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
                 LEFT COLUMN: FEEDBACK FORM
                 ================================================ -->
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm" style="border-radius:20px; overflow:hidden;">

                    <!-- Card Header -->
                    <div style="
                        background: linear-gradient(135deg, #0f172a, #1e3a8a);
                        padding:1.5rem;
                    ">
                        <h4 class="text-white fw-bold mb-1">
                            <i class="bi bi-star-fill text-warning me-2"></i>Leave Your Review
                        </h4>
                        <p class="text-white-50 small mb-0">
                            We read every submission and use your feedback to improve our services.
                        </p>
                    </div>

                    <div class="card-body p-4">

                        <!-- Success Message -->
                        <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div><?php echo htmlspecialchars($success_message); ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Error Messages -->
                        <?php if (!empty($error_messages)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                <?php foreach ($error_messages as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Feedback Form -->
                        <form method="POST" action="/AI-Solutions-Website/feedback.php" novalidate id="feedbackForm">

                            <!-- Your Name -->
                            <div class="mb-3">
                                <label for="customer_name" class="form-label fw-semibold">
                                    Your Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person text-primary"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-start-0"
                                           id="customer_name"
                                           name="customer_name"
                                           placeholder="e.g. Nabraj Madai"
                                           value="<?php echo htmlspecialchars($form_data['customer_name'] ?? ''); ?>"
                                           required
                                           maxlength="100">
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-muted fw-normal">(optional)</span>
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
                                           value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>">
                                </div>
                            </div>

                            <!-- Star Rating -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold d-block">
                                    Your Rating <span class="text-danger">*</span>
                                </label>
                                <p class="text-muted small mb-2">Click a star to rate (5 = Excellent)</p>

                                <div class="star-rating" role="group" aria-label="Star rating">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio"
                                           id="star<?php echo $i; ?>"
                                           name="rating"
                                           value="<?php echo $i; ?>"
                                           <?php echo (isset($form_data['rating']) && (int)$form_data['rating'] === $i) ? 'checked' : ''; ?>>
                                    <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <!-- Comments -->
                            <div class="mb-4">
                                <label for="comments" class="form-label fw-semibold">
                                    Your Comments <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <textarea class="form-control"
                                          id="comments"
                                          name="comments"
                                          rows="4"
                                          placeholder="Tell us about your experience with AI-Solutions..."><?php echo htmlspecialchars($form_data['comments'] ?? ''); ?></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg py-3 fw-semibold">
                                    <i class="bi bi-send-fill me-2"></i>Submit Feedback
                                </button>
                            </div>

                        </form>
                    </div>
                </div><!-- /.card -->

            </div><!-- /LEFT COLUMN -->

            <!-- ================================================
                 RIGHT COLUMN: RECENT FEEDBACK DISPLAY
                 ================================================ -->
            <div class="col-lg-6">

                <span class="section-label">What Others Say</span>
                <div class="section-divider my-3"></div>
                <h3 class="fw-bold mb-4">Recent Feedback</h3>

                <?php if (empty($recent_feedback)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-chat-square-dots fs-1 d-block mb-3 opacity-30"></i>
                        <p>No feedback yet. Be the first to share your experience!</p>
                    </div>
                <?php else: ?>

                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($recent_feedback as $fb): ?>

                        <?php
                            $rating  = (int) $fb['rating'];
                            $date    = date('j M Y', strtotime($fb['submitted_at']));
                        ?>

                        <div class="feedback-display-card p-4">

                            <!-- Stars display -->
                            <div class="star-display mb-2">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="bi <?php echo $s <= $rating ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                <?php endfor; ?>
                            </div>

                            <!-- Comment -->
                            <?php if (!empty($fb['comments'])): ?>
                            <p class="text-muted lh-lg mb-3" style="font-style:italic; font-size:0.92rem;">
                                "<?php echo htmlspecialchars($fb['comments']); ?>"
                            </p>
                            <?php endif; ?>

                            <!-- Author & Date -->
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="
                                        width:36px; height:36px; border-radius:50%;
                                        background: linear-gradient(135deg, #2563eb, #06b6d4);
                                        display:flex; align-items:center; justify-content:center;
                                        color:#fff; font-size:0.75rem; font-weight:700; flex-shrink:0;
                                    ">
                                        <?php echo htmlspecialchars(strtoupper(substr($fb['customer_name'], 0, 2))); ?>
                                    </div>
                                    <strong class="small"><?php echo htmlspecialchars($fb['customer_name']); ?></strong>
                                </div>
                                <span class="text-muted" style="font-size:0.78rem;">
                                    <i class="bi bi-calendar3 me-1"></i><?php echo htmlspecialchars($date); ?>
                                </span>
                            </div>

                        </div><!-- /.feedback-display-card -->

                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </div><!-- /RIGHT COLUMN -->

        </div><!-- /.row -->
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
