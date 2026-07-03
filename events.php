<?php
/**
 * events.php
 * AI-Solutions — Database-Driven Events Page
 */

$page_title = "Events";
require_once __DIR__ . '/config/db.php';

// Fetch upcoming events
$upcoming = [];
try {
    $pdo   = getDBConnection();
    $stmt  = $pdo->prepare("SELECT * FROM events WHERE is_upcoming = true ORDER BY event_date ASC");
    $stmt->execute();
    $upcoming = $stmt->fetchAll();
} catch (PDOException $e) {}

// Fetch past events
$past = [];
try {
    $stmt2 = $pdo->prepare("SELECT * FROM events WHERE is_upcoming = false ORDER BY event_date DESC");
    $stmt2->execute();
    $past = $stmt2->fetchAll();
} catch (PDOException $e) {}

// Gradient pool for event cards
$gradients = [
    'linear-gradient(135deg, #1e3a8a, #2563eb)',
    'linear-gradient(135deg, #065f46, #10b981)',
    'linear-gradient(135deg, #4c1d95, #7c3aed)',
    'linear-gradient(135deg, #0e7490, #06b6d4)',
    'linear-gradient(135deg, #78350f, #f59e0b)',
    'linear-gradient(135deg, #be185d, #ec4899)',
];

require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- ============================================================
     PAGE HEADER
     ============================================================ -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Events</li>
            </ol>
        </nav>
        <h1>Events</h1>
        <p class="text-white-50 mt-2" style="max-width:560px;">
            Connect with the AI-Solutions team at our upcoming workshops, demos, and industry conferences — in Kathmandu and globally online.
        </p>
    </div>
</section>

<!-- ============================================================
     UPCOMING EVENTS
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">What's On</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Upcoming Events</h2>
            <p class="text-muted mt-2" style="max-width:520px; margin:0 auto;">
                Join us at our next events — from hands-on workshops to large-scale technology conferences.
            </p>
        </div>

        <?php if (empty($upcoming)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-30"></i>
            <p>No upcoming events at this time. Check back soon!</p>
        </div>
        <?php else: ?>

        <div class="row g-4">
            <?php foreach ($upcoming as $i => $ev):
                $gradient  = $gradients[$i % count($gradients)];
                $day       = date('d', strtotime($ev['event_date']));
                $month     = date('M', strtotime($ev['event_date']));
                $year      = date('Y', strtotime($ev['event_date']));
                $is_online = stripos($ev['location'], 'online') !== false || stripos($ev['location'], 'zoom') !== false || stripos($ev['location'], 'teams') !== false;
                $loc_icon  = $is_online ? 'bi-camera-video-fill' : 'bi-geo-alt-fill';
                $type_lbl  = $is_online ? 'Online' : 'In-Person';
                $type_cls  = $is_online ? 'bg-success' : 'bg-primary';
            ?>
            <div class="col-lg-6">
                <div class="event-card card h-100">

                    <!-- Coloured Header -->
                    <div style="background:<?php echo $gradient; ?>; padding:1.5rem; position:relative; overflow:hidden;">
                        <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 0% 0%,rgba(255,255,255,0.1) 0%,transparent 60%);"></div>
                        <div class="d-flex align-items-start gap-4 position-relative">

                            <!-- Date Badge -->
                            <div class="event-date-badge flex-shrink-0">
                                <div class="day"><?php echo htmlspecialchars($day); ?></div>
                                <div class="month"><?php echo htmlspecialchars($month); ?></div>
                            </div>

                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge <?php echo $type_cls; ?> px-2 py-1"><?php echo $type_lbl; ?></span>
                                    <span class="text-white-50 small"><?php echo htmlspecialchars($month . ' ' . $day . ', ' . $year); ?></span>
                                </div>
                                <h4 class="fw-bold text-white mb-0"><?php echo htmlspecialchars($ev['title']); ?></h4>
                            </div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 text-muted mb-3">
                            <i class="bi <?php echo $loc_icon; ?> text-primary"></i>
                            <span class="small"><?php echo htmlspecialchars($ev['location']); ?></span>
                        </div>
                        <p class="text-muted lh-lg flex-grow-1"><?php echo htmlspecialchars($ev['description']); ?></p>
                        <a href="/AI-Solutions-Website/contact.php" class="btn btn-primary mt-3 align-self-start">
                            <i class="bi bi-calendar-check me-2"></i>Register Interest
                        </a>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     PAST EVENTS
     ============================================================ -->
<?php if (!empty($past)): ?>
<section style="padding:5rem 0; background:#0d1220;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Archive</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Past Events</h2>
            <p class="text-muted mt-2" style="max-width:520px; margin:0 auto;">
                A look back at our recent events — the conversations, insights, and connections that continue to shape our community.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($past as $pev):
                $pday   = date('d', strtotime($pev['event_date']));
                $pmonth = date('M', strtotime($pev['event_date']));
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 event-card-past" style="border-radius:16px; border:1px solid #e2e8f0; overflow:hidden;">
                    <div style="background:linear-gradient(135deg,#374151,#6b7280); padding:1.25rem;">
                        <div class="d-flex align-items-center gap-3">
                            <div style="min-width:60px;height:60px;border-radius:12px;background:rgba(255,255,255,0.15);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;">
                                <div style="font-size:1.4rem;font-weight:800;line-height:1;"><?php echo htmlspecialchars($pday); ?></div>
                                <div style="font-size:0.65rem;font-weight:600;text-transform:uppercase;opacity:0.8;letter-spacing:1px;"><?php echo htmlspecialchars($pmonth); ?></div>
                            </div>
                            <div>
                                <span class="badge bg-secondary mb-1">Completed</span>
                                <h5 class="fw-bold text-white mb-0" style="font-size:1rem;"><?php echo htmlspecialchars($pev['title']); ?></h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 text-muted mb-3">
                            <i class="bi bi-geo-alt text-secondary"></i>
                            <span class="small"><?php echo htmlspecialchars($pev['location']); ?></span>
                        </div>
                        <p class="text-muted small lh-lg mb-0"><?php echo htmlspecialchars($pev['description']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <div class="col-lg-7 mx-auto">
            <h2 class="fw-800 text-white mb-3" style="font-weight:800;">Don't Miss Our Next Event</h2>
            <p class="text-white-50 mb-4">Register your interest to secure your place at upcoming workshops, webinars, and in-person demo days.</p>
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow">
                <i class="bi bi-calendar-check me-2"></i>Register Interest
            </a>
        </div>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
