<?php
/**
 * article_detail.php
 * AI-Solutions — Single Article Detail Page
 */

require_once __DIR__ . '/config/db.php';

// Validate and sanitise the ID parameter
$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
}

if ($id <= 0) {
    header('Location: /AI-Solutions-Website/articles.php');
    exit();
}

// Fetch the article
$article = null;
try {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare(
        "SELECT * FROM articles WHERE id = :id AND is_published = true LIMIT 1"
    );
    $stmt->execute([':id' => $id]);
    $article = $stmt->fetch();
} catch (PDOException $e) {
    // error_log($e->getMessage());
}

// Fetch 3 related articles (random, excluding current)
$related = [];
try {
    $stmt2 = $pdo->prepare(
        "SELECT id, title, category, author, published_date
         FROM articles
         WHERE is_published = true AND id != :id
         ORDER BY RANDOM()
         LIMIT 3"
    );
    $stmt2->execute([':id' => $id]);
    $related = $stmt2->fetchAll();
} catch (PDOException $e) {
    // silent
}

// Set page title — must be done before header include
$page_title = $article ? htmlspecialchars($article['title']) : 'Article Not Found';

require_once __DIR__ . '/includes/header.php';

// Category badge helper
function detailBadge(string $cat): string {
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
?>

<main>

<?php if (!$article): ?>
<!-- ============================================================
     ARTICLE NOT FOUND
     ============================================================ -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/articles.php">Articles</a></li>
                <li class="breadcrumb-item active">Not Found</li>
            </ol>
        </nav>
        <h1>Article Not Found</h1>
    </div>
</section>
<section style="padding:5rem 0; background:#111827; text-align:center;">
    <div class="container">
        <i class="bi bi-newspaper" style="font-size:5rem; color:rgba(37,99,235,0.15); display:block; margin-bottom:1.5rem;"></i>
        <h2 class="fw-bold mb-3">This article does not exist</h2>
        <p class="text-muted mb-4">The article you are looking for may have been removed or is no longer published.</p>
        <a href="/AI-Solutions-Website/articles.php" class="btn btn-primary px-5 py-3">
            <i class="bi bi-arrow-left me-2"></i>Back to Articles
        </a>
    </div>
</section>

<?php else:
    $date_fmt = date('j F Y', strtotime($article['published_date']));
    $badge    = detailBadge($article['category']);
    $initials = strtoupper(substr($article['author'], 0, 2));
?>

<!-- ============================================================
     PAGE HEADER
     ============================================================ -->
<section class="page-header" style="padding:60px 0 50px;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="/AI-Solutions-Website/articles.php">Articles</a></li>
                <li class="breadcrumb-item active" aria-current="page">Article</li>
            </ol>
        </nav>

        <span class="badge <?php echo $badge; ?> badge-category mb-3">
            <?php echo htmlspecialchars($article['category']); ?>
        </span>

        <h1 style="font-size:clamp(1.5rem,4vw,2.5rem); max-width:780px; line-height:1.25;">
            <?php echo htmlspecialchars($article['title']); ?>
        </h1>

        <!-- Author + Date -->
        <div class="d-flex align-items-center gap-3 mt-4">
            <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0;">
                <?php echo $initials; ?>
            </div>
            <div>
                <div class="fw-semibold text-white"><?php echo htmlspecialchars($article['author']); ?></div>
                <div class="text-white-50 small">
                    <i class="bi bi-calendar3 me-1"></i><?php echo $date_fmt; ?>
                    &nbsp;&bull;&nbsp;
                    <i class="bi bi-clock me-1"></i>8 min read
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ARTICLE CONTENT + SIDEBAR
     ============================================================ -->
<section style="padding:5rem 0; background:#111827;">
    <div class="container">
        <div class="row g-5">

            <!-- Main Content -->
            <div class="col-lg-8">

                <!-- Excerpt Callout -->
                <div class="p-4 rounded-3 mb-4" style="background:linear-gradient(135deg,rgba(37,99,235,0.06),rgba(6,182,212,0.04)); border-left:4px solid #2563eb;">
                    <p class="text-muted lh-lg mb-0 fst-italic" style="font-size:1.05rem;">
                        <?php echo htmlspecialchars($article['excerpt']); ?>
                    </p>
                </div>

                <!-- Full Content -->
                <div class="article-body" style="line-height:1.85; font-size:1rem; color:#c8d3e0;">
                    <?php
                    // Convert newlines to paragraphs for readable output
                    $paragraphs = array_filter(explode("\n\n", trim($article['content'])));
                    foreach ($paragraphs as $para):
                        $para = trim($para);
                        if (!empty($para)):
                    ?>
                    <p class="mb-4"><?php echo nl2br(htmlspecialchars($para)); ?></p>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>

                <!-- Tags / Share row -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-5 pt-4 border-top">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="text-muted small fw-semibold me-2">Tags:</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2"><?php echo htmlspecialchars($article['category']); ?></span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">AI-Solutions</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Technology</span>
                    </div>
                    <a href="/AI-Solutions-Website/articles.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Articles
                    </a>
                </div>

                <!-- Author Bio -->
                <div class="mt-4 p-4 rounded-3 border" style="background:#0d1220;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;font-weight:700;flex-shrink:0;">
                            <?php echo $initials; ?>
                        </div>
                        <div>
                            <div class="fw-bold"><?php echo htmlspecialchars($article['author']); ?></div>
                            <div class="text-muted small mb-2">AI-Solutions Team</div>
                            <p class="text-muted small mb-0 lh-lg">
                                A member of the AI-Solutions expert team, bringing deep technical and strategic expertise
                                in artificial intelligence, machine learning, and digital transformation.
                            </p>
                        </div>
                    </div>
                </div>

            </div><!-- /col-lg-8 -->

            <!-- Sidebar -->
            <div class="col-lg-4">

                <!-- Related Articles -->
                <?php if (!empty($related)): ?>
                <div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
                    <div style="background:linear-gradient(135deg,#0f172a,#1e3a8a); padding:1.25rem;">
                        <h6 class="text-white fw-bold mb-0"><i class="bi bi-bookmark-fill me-2 text-primary"></i>Related Articles</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex flex-column gap-3">
                        <?php foreach ($related as $rel):
                            $rel_badge = detailBadge($rel['category']);
                            $rel_date  = date('j M Y', strtotime($rel['published_date']));
                        ?>
                            <div class="d-flex gap-3 align-items-start pb-3 border-bottom">
                                <div style="width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#1e3a8a,#2563eb);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bi bi-newspaper text-white" style="font-size:1.1rem;"></i>
                                </div>
                                <div>
                                    <a href="/AI-Solutions-Website/article_detail.php?id=<?php echo (int)$rel['id']; ?>"
                                       class="text-decoration-none text-dark fw-semibold small lh-sm d-block mb-1">
                                        <?php echo htmlspecialchars(substr($rel['title'], 0, 60)) . (strlen($rel['title']) > 60 ? '…' : ''); ?>
                                    </a>
                                    <span class="badge <?php echo $rel_badge; ?> px-2 py-1 me-1" style="font-size:0.65rem;"><?php echo htmlspecialchars($rel['category']); ?></span>
                                    <span class="text-muted" style="font-size:0.7rem;"><?php echo $rel_date; ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- CTA Card -->
                <div class="p-4 rounded-3 text-center" style="background:linear-gradient(135deg,#0f172a,#1e3a8a);">
                    <img src="/AI-Solutions-Website/images/logo.jpg" alt="AI-Solutions" style="width:70px;height:70px;object-fit:contain;border-radius:50%;margin-bottom:1rem;display:block;margin-left:auto;margin-right:auto;">
                    <h6 class="text-white fw-bold mb-2">Ready to Start Your AI Journey?</h6>
                    <p class="text-white-50 small mb-3">Talk to our experts about your specific challenges.</p>
                    <a href="/AI-Solutions-Website/contact.php" class="btn btn-primary btn-sm w-100 py-2">
                        <i class="bi bi-send-fill me-2"></i>Get In Touch
                    </a>
                    <a href="/AI-Solutions-Website/schedule_demo.php" class="btn btn-outline-light btn-sm w-100 py-2 mt-2">
                        <i class="bi bi-calendar-check me-2"></i>Schedule a Demo
                    </a>
                </div>

            </div><!-- /sidebar -->

        </div>
    </div>
</section>

<?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
