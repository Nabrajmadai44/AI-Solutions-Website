<?php
/**
 * admin/export_inquiries.php
 * AI-Solutions Admin — Export Contact Inquiries as CSV
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

// Set CSV download headers
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="inquiries_' . date('Y-m-d') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$pdo = getDBConnection();

try {
    $stmt = $pdo->query(
        "SELECT id, full_name, email, phone, company_name, country,
                job_title, job_details, submitted_at, status
         FROM contact_inquiries
         ORDER BY submitted_at DESC"
    );
    $rows = $stmt->fetchAll();
} catch (PDOException $e) {
    $rows = [];
}

$output = fopen('php://output', 'w');

// UTF-8 BOM for Excel compatibility
fwrite($output, "\xEF\xBB\xBF");

// Header row
fputcsv($output, [
    'ID', 'Full Name', 'Email', 'Phone', 'Company',
    'Country', 'Job Title', 'Job Details', 'Submitted At', 'Status'
]);

// Data rows
foreach ($rows as $row) {
    fputcsv($output, [
        $row['id'],
        $row['full_name'],
        $row['email'],
        $row['phone']        ?? '',
        $row['company_name'] ?? '',
        $row['country']      ?? '',
        $row['job_title']    ?? '',
        $row['job_details'],
        date('Y-m-d H:i:s', strtotime($row['submitted_at'])),
        $row['status'],
    ]);
}

fclose($output);
exit();
