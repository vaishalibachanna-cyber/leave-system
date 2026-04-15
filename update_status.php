<?php
/**
 * update_status.php
 * Updates the status of a leave request in leaves.xml.
 * Accepts: ?id=<index>&status=<Approved|Rejected>
 */

$xml_file = __DIR__ . '/leaves.xml';
$allowed  = ['Approved', 'Rejected', 'Pending'];

// Validate params
$id     = isset($_GET['id'])     ? (int)$_GET['id']            : -1;
$status = isset($_GET['status']) ? trim($_GET['status'])        : '';

if ($id < 0 || !in_array($status, $allowed, true)) {
    header('Location: view_leaves.php?error=invalid_params');
    exit;
}

if (!file_exists($xml_file) || filesize($xml_file) === 0) {
    header('Location: view_leaves.php?error=no_data');
    exit;
}

$xml = @simplexml_load_file($xml_file);
if ($xml === false) {
    header('Location: view_leaves.php?error=xml_error');
    exit;
}

// Check index bounds
if (!isset($xml->leave[$id])) {
    header('Location: view_leaves.php?error=not_found');
    exit;
}

// Update status
$xml->leave[$id]->status = $status;

// Save
if ($xml->asXML($xml_file)) {
    header('Location: view_leaves.php?updated=1');
} else {
    header('Location: view_leaves.php?error=save_failed');
}
exit;