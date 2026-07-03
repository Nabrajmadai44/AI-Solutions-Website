<?php
/**
 * projects.php
 * AI-Solutions — Past Projects Showcase
 */

$page_title = "Our Projects";
require_once __DIR__ . '/config/db.php';

$featured_projects = [];
$all_projects      = [];

try {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE is_featured = true ORDER BY year DESC");
    $stmt->execute();
    $featured_projects = $stmt->fetchAll();

    $stmt2 = $pdo->query("SELECT * FROM projects ORDER BY year DESC");
    $all_projects = $stmt2->fetchAll();
} catch (PDOException $e) {}

// Unique industries for filter buttons
$industries = array_unique(array_column($all_projects, 'industry'));

// Industry accent colours
$industry_colours = [
    'Healthcare'    => ['badge' => 'bg-success',  'strip' => '#10b981'],
    'Finance'       => ['badge' => 'bg-primary',  'strip' => '#2563eb'],
    'Retail'        => ['badge' => 'bg-info text-dark', 'strip' => '#06b6d4'],
    'Manufacturing' => ['badge' => 'bg-warning text-dark', 'strip' => '#f59e0b'],
    'Education'     => ['badge' => 'bg-secondary','strip' => '#6b7280'],
    'Logistics'     => ['badge' => 'bg-dark',     'strip' => '#1e293b'],
];

require_once __DIR__ . '/includes/header.php';
?>

<main>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Projects</li>
            </ol>
        </nav>
        <h1>Past Projects</h1>
        <p class="text-white-50 mt-2" style="max-width:580px;">
            A showcase of AI-Solutions projects delivered across industries worldwide —
            real outcomes, real businesses, real impact.
        </p>
    </div>
</section>

<?php if (empty($all_projects)): ?>
<!-- EMPTY STATE -->
<section style="padding:5rem 0; background:#111827; text-align:center;">
    <div class="container">
        <i class="bi bi-kanban" style="font-size:5rem;color:rgba(37,99,235,0.15);display:block;margin-bottom:1.5rem;"></i>
        <h2 class="fw-bold mb-3">No Projects Available</h2>
        <p class="text-muted mb-4">Project case studies will appear here once added via the admin panel.</p>
        <a href="/AI-Solutions-Website/contact.php" class="btn btn-primary px-5 py-3">
            <i class="bi bi-send-fill me-2"></i>Start a Project With Us
        </a>
    </div>
</section>
<?php else: ?>

<!-- FEATURED PROJECTS -->
<?php if (!empty($featured_projects)): ?>
<section style="padding:5rem 0; background:#0d1220;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Highlighted Work</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Featured Projects</h2>
            <p class="text-muted mt-2" style="max-width:520px;margin:0 auto;">
                Our most impactful client engagements — selected for the scale of transformation and measurable outcomes.
            </p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured_projects as $fp):
                $ic = $industry_colours[$fp['industry']] ?? ['badge' => 'bg-secondary', 'strip' => '#6b7280'];
            ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:16px;overflow:hidden;">
                    <div style="height:6px;background:<?php echo $ic['strip']; ?>;"></div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <span class="badge <?php echo $ic['badge']; ?> px-3 py-2"><?php echo htmlspecialchars($fp['industry']); ?></span>
                            <div class="d-flex align-items-center gap-1">
                                <i class="bi bi-star-fill text-warning"></i>
                                <span class="text-muted small">Featured</span>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($fp['title']); ?></h4>
                        <div class="text-muted small mb-3 d-flex align-items-center gap-1">
                            <i class="bi bi-gear-fill text-primary"></i>
                            <span>Solution: <strong><?php echo htmlspecialchars($fp['solution_used']); ?></strong></span>
                        </div>
                        <p class="text-muted lh-lg flex-grow-1"><?php echo htmlspecialchars($fp['outcome']); ?></p>
                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
                            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i>Project Year</span>
                            <span class="badge bg-secondary px-3 py-2"><?php echo (int)$fp['year']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ALL PROJECTS -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Full Portfolio</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">Project Portfolio</h2>
        </div>

        <!-- Industry Filter Buttons -->
        <div class="d-flex flex-wrap gap-2 mb-5 justify-content-center">
            <button class="btn btn-primary" data-industry-filter="all">All Industries</button>
            <?php foreach ($industries as $ind): ?>
            <button class="btn btn-outline-primary" data-industry-filter="<?php echo htmlspecialchars($ind); ?>">
                <?php echo htmlspecialchars($ind); ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="projects-grid">
            <?php foreach ($all_projects as $proj):
                $ic = $industry_colours[$proj['industry']] ?? ['badge' => 'bg-secondary', 'strip' => '#6b7280'];
                $outcome_short = strlen($proj['outcome']) > 160
                    ? substr($proj['outcome'], 0, 157) . '…'
                    : $proj['outcome'];
            ?>
            <div class="col-md-4" data-industry="<?php echo htmlspecialchars($proj['industry']); ?>">
                <div class="card service-card h-100" style="border-top:4px solid <?php echo $ic['strip']; ?>;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge <?php echo $ic['badge']; ?> px-2 py-1"><?php echo htmlspecialchars($proj['industry']); ?></span>
                            <?php if ($proj['is_featured']): ?>
                            <i class="bi bi-star-fill text-warning" title="Featured Project"></i>
                            <?php endif; ?>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($proj['title']); ?></h5>
                        <div class="text-muted small mb-3">
                            <i class="bi bi-gear me-1 text-primary"></i><?php echo htmlspecialchars($proj['solution_used']); ?>
                        </div>
                        <p class="text-muted small lh-lg flex-grow-1"><?php echo htmlspecialchars($outcome_short); ?></p>
                        <div class="d-flex align-items-center justify-content-end mt-3 pt-3 border-top">
                            <span class="badge bg-secondary px-3 py-1"><?php echo (int)$proj['year']; ?></span>
                        </div>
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
            <h2 class="fw-800 text-white mb-3" style="font-weight:800;">Interested in Working With Us?</h2>
            <p class="text-white-50 mb-4">Tell us about your project and let's explore how AI-Solutions can deliver results for your organisation.</p>
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow me-3">
                <i class="bi bi-send-fill me-2"></i>Start a Conversation
            </a>
            <a href="/AI-Solutions-Website/schedule_demo.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-semibold">
                <i class="bi bi-calendar-check me-2"></i>Schedule a Demo
            </a>
        </div>
    </div>
</section>

</main>

<script>
document.querySelectorAll('[data-industry-filter]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var filter = this.getAttribute('data-industry-filter');
        document.querySelectorAll('[data-industry-filter]').forEach(function(b) {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        });
        this.classList.remove('btn-outline-primary');
        this.classList.add('btn-primary');
        document.querySelectorAll('[data-industry]').forEach(function(item) {
            item.style.display = (filter === 'all' || item.getAttribute('data-industry') === filter) ? '' : 'none';
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
