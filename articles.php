<?php
/**
 * articles.php
 * AI-Solutions — Database-Driven Articles Listing Page
 */

$page_title = "Articles & Insights";
require_once __DIR__ . '/config/db.php';

// Fetch all published articles ordered by date descending
$articles = [];
try {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare(
        "SELECT id, title, category, excerpt, author, published_date
         FROM articles
         WHERE is_published = true
         ORDER BY published_date DESC"
    );
    $stmt->execute();
    $articles = $stmt->fetchAll();
} catch (PDOException $e) {
    // error_log($e->getMessage());
}

// Map category to Bootstrap icon and badge class
function getCategoryIcon(string $cat): string {
    $map = [
        'AI'                => 'bi-cpu-fill',
        'Innovation'        => 'bi-lightbulb-fill',
        'Technology'        => 'bi-gear-fill',
        'Virtual Assistant' => 'bi-headset',
        'Prototyping'       => 'bi-tools',
        'Digital'           => 'bi-people-fill',
    ];
    return $map[$cat] ?? 'bi-newspaper';
}

function getCategoryBadge(string $cat): string {
    $map = [
        'AI'                => 'bg-primary',
        'Innovation'        => 'bg-info text-dark',
        'Technology'        => 'bg-success',
        'Virtual Assistant' => 'bg-warning text-dark',
        'Prototyping'       => 'bg-secondary',
        'Digital'           => 'bg-dark',
    ];
    return $map[$cat] ?? 'bg-secondary';
}

function getCategoryGradient(string $cat): string {
    $map = [
        'AI'                => 'linear-gradient(135deg, #0f172a, #1e3a8a)',
        'Innovation'        => 'linear-gradient(135deg, #0e7490, #06b6d4)',
        'Technology'        => 'linear-gradient(135deg, #065f46, #10b981)',
        'Virtual Assistant' => 'linear-gradient(135deg, #78350f, #f59e0b)',
        'Prototyping'       => 'linear-gradient(135deg, #374151, #6b7280)',
        'Digital'           => 'linear-gradient(135deg, #4c1d95, #7c3aed)',
    ];
    return $map[$cat] ?? 'linear-gradient(135deg, #1e3a8a, #2563eb)';
}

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
                <li class="breadcrumb-item active" aria-current="page">Articles</li>
            </ol>
        </nav>
        <h1>Articles &amp; Insights</h1>
        <p class="text-white-50 mt-2" style="max-width:580px;">
            Expert perspectives on artificial intelligence, machine learning, and digital transformation
            from the AI-Solutions team.
        </p>
    </div>
</section>

<!-- ============================================================
     ARTICLE GRID
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">Latest from Our Team</span>
            <div class="section-divider mx-auto my-3"></div>
            <h2 class="section-title">AI Insights &amp; Thought Leadership</h2>
            <p class="text-muted mt-2" style="max-width:520px; margin:0 auto;">
                Stay ahead of the curve with analysis, tutorials, and strategic insights from our in-house AI experts.
            </p>
        </div>

        <?php if (empty($articles)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-newspaper fs-1 d-block mb-3 opacity-30"></i>
            <p>No articles published yet. Check back soon!</p>
        </div>
        <?php else: ?>

        <p class="text-muted small mb-4">
            <i class="bi bi-grid me-1"></i>
            Showing <strong><?php echo count($articles); ?></strong> article<?php echo count($articles) !== 1 ? 's' : ''; ?>
        </p>

        <div class="row g-4">
            <?php foreach ($articles as $article):
                $cat       = htmlspecialchars($article['category']);
                $icon      = getCategoryIcon($article['category']);
                $badge_cls = getCategoryBadge($article['category']);
                $gradient  = getCategoryGradient($article['category']);
                $date_fmt  = date('j M Y', strtotime($article['published_date']));
                $initials  = strtoupper(substr($article['author'], 0, 2));
            ?>
            <div class="col-lg-4 col-md-6">
                <article class="article-card h-100 d-flex flex-column">

                    <!-- Category Banner -->
                    <div style="height:160px; background:<?php echo $gradient; ?>; position:relative; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <i class="bi <?php echo $icon; ?>" style="font-size:7rem; color:rgba(255,255,255,0.07); position:absolute; right:-10px; bottom:-10px;"></i>
                        <i class="bi <?php echo $icon; ?>" style="font-size:3.5rem; color:rgba(255,255,255,0.75); position:relative; z-index:2;"></i>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">

                        <!-- Category + Read time -->
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge <?php echo $badge_cls; ?> badge-category"><?php echo $cat; ?></span>
                            <span class="text-muted" style="font-size:0.78rem;">
                                <i class="bi bi-clock me-1"></i>5 min read
                            </span>
                        </div>

                        <!-- Title -->
                        <h5 class="fw-bold mb-3 lh-sm"><?php echo htmlspecialchars($article['title']); ?></h5>

                        <!-- Excerpt -->
                        <p class="text-muted small lh-lg flex-grow-1"><?php echo htmlspecialchars($article['excerpt']); ?></p>

                        <!-- Author + Date + Button -->
                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.7rem;font-weight:700;">
                                    <?php echo $initials; ?>
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:0.8rem;"><?php echo htmlspecialchars($article['author']); ?></div>
                                    <div class="text-muted" style="font-size:0.72rem;"><?php echo $date_fmt; ?></div>
                                </div>
                            </div>
                            <a href="/AI-Solutions-Website/article_detail.php?id=<?php echo (int)$article['id']; ?>"
                               class="btn btn-outline-primary btn-sm">Read More</a>
                        </div>

                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div><!-- /.row -->

        <?php endif; ?>

    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <div class="col-lg-7 mx-auto">
            <h2 class="fw-800 text-white mb-3" style="font-weight:800;">Have a Question About AI for Your Business?</h2>
            <p class="text-white-50 mb-4">Our team would love to discuss your specific challenges and explore how AI can make a real difference.</p>
            <a href="/AI-Solutions-Website/contact.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary shadow">
                <i class="bi bi-send-fill me-2"></i>Get In Touch
            </a>
        </div>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
