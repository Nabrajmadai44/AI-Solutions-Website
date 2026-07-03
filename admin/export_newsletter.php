<?php
/**
 * admin/export_newsletter.php
 * AI-Solutions Admin — Export Newsletter Subscribers as CSV
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$pdo = getDBConnection();

try {
    $rows = $pdo->query("SELECT id, email, subscribed_at, is_active FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
} catch (PDOException $e) {
    $rows = [];
}

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

fputcsv($output, ['ID', 'Email', 'Subscribed At', 'Active']);
foreach ($rows as $row) {
    fputcsv($output, [
        $row['id'],
        $row['email'],
        date('Y-m-d H:i:s', strtotime($row['subscribed_at'])),
        $row['is_active'] ? 'Yes' : 'No',
    ]);
}

fclose($output);
exit();
