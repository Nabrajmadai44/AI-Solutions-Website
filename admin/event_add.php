<?php
/**
 * admin/event_add.php
 * AI-Solutions Admin — Add New Event
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$error_messages = [];
$form_data      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim(htmlspecialchars($_POST['title']       ?? ''));
    $event_date  = trim($_POST['event_date']  ?? '');
    $location    = trim(htmlspecialchars($_POST['location']    ?? ''));
    $description = trim(htmlspecialchars($_POST['description'] ?? ''));
    $is_upcoming = (($_POST['status'] ?? 'upcoming') === 'upcoming');

    $form_data = compact('title','event_date','location','description');
    $form_data['status'] = $is_upcoming ? 'upcoming' : 'past';

    if (empty($title))       $error_messages[] = 'Title is required.';
    if (empty($event_date))  $error_messages[] = 'Event date is required.';
    if (empty($location))    $error_messages[] = 'Location is required.';
    if (empty($description)) $error_messages[] = 'Description is required.';

    if (empty($error_messages)) {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare(
                "INSERT INTO events (title, event_date, location, description, is_upcoming)
                 VALUES (:title, :event_date, :location, :description, :is_upcoming)"
            );
            $stmt->execute([
                ':title'       => $title,
                ':event_date'  => $event_date,
                ':location'    => $location,
                ':description' => $description,
                ':is_upcoming' => $is_upcoming ? 'true' : 'false',
            ]);
            header('Location: events.php?added=1');
            exit();
        } catch (PDOException $e) {
            $error_messages[] = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Add Event | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
</head>
<body>
<?php require_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="events.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Events</a>
        <h4 class="fw-800 mb-0" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-plus-circle me-2 text-success"></i>Add New Event</h4>
    </div>

    <?php if (!empty($error_messages)): ?>
    <div class="alert alert-danger mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2 ps-3"><?php foreach ($error_messages as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
        <div class="card-section-header">
            <h5 class="text-white fw-bold mb-0"><i class="bi bi-calendar-event me-2"></i>Event Details</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="event_add.php" novalidate>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title" maxlength="255" required
                           value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>"
                           placeholder="e.g. AI Solutions Demo Day">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Event Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="event_date" required
                               value="<?php echo htmlspecialchars($form_data['event_date'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" name="status" required>
                            <option value="upcoming" <?php echo (($form_data['status'] ?? 'upcoming') === 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="past" <?php echo (($form_data['status'] ?? '') === 'past') ? 'selected' : ''; ?>>Past / Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Location <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="location" maxlength="200" required
                               value="<?php echo htmlspecialchars($form_data['location'] ?? ''); ?>"
                               placeholder="Tinkune, Kathmandu or Online — Zoom">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="description" rows="5" required
                              placeholder="Describe the event — agenda, audience, objectives..."><?php echo htmlspecialchars($form_data['description'] ?? ''); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold"><i class="bi bi-check-lg me-2"></i>Add Event</button>
                    <a href="events.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
