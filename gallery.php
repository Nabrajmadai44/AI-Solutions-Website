<?php
/**
 * gallery.php
 * AI-Solutions — Database-Driven Gallery Page
 */

$page_title = "Gallery";
require_once __DIR__ . '/config/db.php';

// Fetch all gallery images from DB
$images = [];
try {
    $pdo  = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM gallery_images ORDER BY uploaded_at DESC");
    $images = $stmt->fetchAll();
} catch (PDOException $e) {}

// Static fallback placeholders if DB is empty
$static_placeholders = [
    ['title' => 'AI Demo Day — Main Stage',      'category' => 'Events',   'gradient' => 'linear-gradient(135deg,#1e3a8a,#2563eb)', 'icon' => 'bi-display'],
    ['title' => 'Predictive Analytics Dashboard', 'category' => 'Projects', 'gradient' => 'linear-gradient(135deg,#065f46,#10b981)', 'icon' => 'bi-graph-up'],
    ['title' => 'Team Strategy Day',              'category' => 'Team',     'gradient' => 'linear-gradient(135deg,#4c1d95,#7c3aed)', 'icon' => 'bi-people-fill'],
    ['title' => 'Virtual Assistant Workshop',     'category' => 'Events',   'gradient' => 'linear-gradient(135deg,#0e7490,#06b6d4)', 'icon' => 'bi-headset'],
    ['title' => 'NLP Pipeline Deployment',        'category' => 'Projects', 'gradient' => 'linear-gradient(135deg,#78350f,#f59e0b)', 'icon' => 'bi-cpu-fill'],
    ['title' => 'Annual Client Showcase',         'category' => 'Team',     'gradient' => 'linear-gradient(135deg,#be185d,#ec4899)', 'icon' => 'bi-calendar-event'],
];

// Category colours for badges
$cat_badge = ['Events' => 'bg-primary', 'Projects' => 'bg-success', 'Team' => 'bg-info text-dark'];
$cat_grad  = [
    'Events'   => 'linear-gradient(135deg,#1e3a8a,#2563eb)',
    'Projects' => 'linear-gradient(135deg,#065f46,#10b981)',
    'Team'     => 'linear-gradient(135deg,#4c1d95,#7c3aed)',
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
                <li class="breadcrumb-item active" aria-current="page">Gallery</li>
            </ol>
        </nav>
        <h1>Gallery</h1>
        <p class="text-white-50 mt-2" style="max-width:560px;">
            Explore AI-Solutions through our events, project deliveries, and team moments.
        </p>
    </div>
</section>

<!-- ============================================================
     GALLERY SECTION
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Our Visual Story</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Gallery</h2>
        </div>

        <?php if (!empty($images)): ?>
        <!-- Filter Tabs -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" role="group" aria-label="Gallery filters">
            <button class="btn btn-primary gallery-filter-btn" data-gallery-filter="all">
                <i class="bi bi-grid-fill me-1"></i>All
            </button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="events">
                <i class="bi bi-calendar-event me-1"></i>Events
            </button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="projects">
                <i class="bi bi-kanban me-1"></i>Projects
            </button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="team">
                <i class="bi bi-people-fill me-1"></i>Team
            </button>
        </div>

        <div class="row g-3" id="galleryGrid">
    <?php foreach ($images as $img):
        $full_path   = $_SERVER['DOCUMENT_ROOT'] . '/AI-Solutions-Website/' . $img['image_path'];
        $file_exists = file_exists($full_path);
        $cat_key     = strtolower($img['category']);
        $badge       = $cat_badge[$img['category']] ?? 'bg-secondary';
        $grad        = $cat_grad[$img['category']]  ?? 'linear-gradient(135deg,#374151,#6b7280)';
        $date_fmt    = date('j M Y', strtotime($img['uploaded_at']));
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6" data-gallery-category="<?php echo htmlspecialchars($cat_key); ?>">
                <div class="gallery-item-wrap" style="position:relative;border-radius:14px;overflow:hidden;cursor:pointer;">

                    <?php if ($file_exists): ?>
                    <img src="/AI-Solutions-Website/<?php echo htmlspecialchars($img['image_path']); ?>"
                         alt="<?php echo htmlspecialchars($img['title']); ?>"
                         style="width:100%;height:250px;object-fit:cover;display:block;">
                    <?php else: ?>
                    <div style="width:100%;height:250px;background:<?php echo $grad; ?>;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-image" style="font-size:3rem;color:rgba(255,255,255,0.3);"></i>
                    </div>
                    <?php endif; ?>

                    <!-- Overlay -->
                    <div class="gallery-overlay" style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.8) 0%,transparent 50%);display:flex;flex-direction:column;justify-content:flex-end;padding:1rem;opacity:0;transition:opacity .3s ease;">
                        <span class="badge <?php echo $badge; ?> mb-1" style="width:fit-content;font-size:.72rem;"><?php echo htmlspecialchars($img['category']); ?></span>
                        <div class="text-white fw-semibold" style="font-size:.88rem;"><?php echo htmlspecialchars($img['title']); ?></div>
                        <div class="text-white-50" style="font-size:.72rem;"><?php echo $date_fmt; ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>
        <!-- Static Fallback -->
        <p class="text-center text-muted small mb-4">
            <i class="bi bi-info-circle me-1"></i>
            Gallery images will appear here once uploaded via the admin panel. Showing sample layout:
        </p>

        <!-- Filter Tabs -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <button class="btn btn-primary gallery-filter-btn" data-gallery-filter="all"><i class="bi bi-grid-fill me-1"></i>All</button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="events"><i class="bi bi-calendar-event me-1"></i>Events</button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="projects"><i class="bi bi-kanban me-1"></i>Projects</button>
            <button class="btn btn-outline-primary gallery-filter-btn" data-gallery-filter="team"><i class="bi bi-people-fill me-1"></i>Team</button>
        </div>

        <div class="row g-3" id="galleryGrid">
            <?php foreach ($static_placeholders as $ph):
                $cat_key = strtolower($ph['category']);
                $badge   = $cat_badge[$ph['category']] ?? 'bg-secondary';
            ?>
            <div class="col-lg-4 col-md-6" data-gallery-category="<?php echo htmlspecialchars($cat_key); ?>">
                <div class="gallery-item-wrap" style="position:relative;border-radius:14px;overflow:hidden;">
                    <div class="gallery-placeholder" style="height:250px;background:<?php echo $ph['gradient']; ?>;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;">
                        <i class="bi <?php echo $ph['icon']; ?>" style="font-size:3.5rem;color:rgba(255,255,255,0.6);"></i>
                        <span class="text-white fw-semibold" style="font-size:.9rem;"><?php echo htmlspecialchars($ph['title']); ?></span>
                    </div>
                    <div class="gallery-overlay" style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:flex;flex-direction:column;justify-content:flex-end;padding:1rem;opacity:0;transition:opacity .3s ease;">
                        <span class="badge <?php echo $badge; ?> mb-1" style="width:fit-content;font-size:.72rem;"><?php echo htmlspecialchars($ph['category']); ?></span>
                        <div class="text-white fw-semibold" style="font-size:.88rem;"><?php echo htmlspecialchars($ph['title']); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <div class="col-lg-7 mx-auto">
            <h2 class="fw-800 text-white mb-3" style="font-weight:800;">See AI-Solutions in Action</h2>
            <p class="text-white-50 mb-4">Ready to experience our AI platforms first-hand? Book a personalised demo with our team.</p>
            <a href="/AI-Solutions-Website/schedule_demo.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow me-3">
                <i class="bi bi-calendar-check me-2"></i>Schedule a Demo
            </a>
            <a href="/AI-Solutions-Website/events.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-semibold">
                <i class="bi bi-calendar-event me-2"></i>View Events
            </a>
        </div>
    </div>
</section>

</main>

<script>
// Gallery filter tab behaviour
document.querySelectorAll('.gallery-filter-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var filter = this.getAttribute('data-gallery-filter');

        // Update active button state
        document.querySelectorAll('.gallery-filter-btn').forEach(function(b) {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        });
        this.classList.remove('btn-outline-primary');
        this.classList.add('btn-primary');

        // Show/hide items
        document.querySelectorAll('#galleryGrid [data-gallery-category]').forEach(function(item) {
            if (filter === 'all' || item.getAttribute('data-gallery-category') === filter) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
});

// Gallery overlay hover
document.querySelectorAll('.gallery-item-wrap').forEach(function(el) {
    el.addEventListener('mouseenter', function() {
        var overlay = this.querySelector('.gallery-overlay');
        if (overlay) overlay.style.opacity = '1';
    });
    el.addEventListener('mouseleave', function() {
        var overlay = this.querySelector('.gallery-overlay');
        if (overlay) overlay.style.opacity = '0';
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
