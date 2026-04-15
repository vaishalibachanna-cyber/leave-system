<?php
/**
 * submit_leave.php
 * Handles student leave form submission.
 * Saves the request to leaves.xml with a "Pending" status.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: apply_leave.html');
    exit;
}

// Sanitise inputs
$name      = htmlspecialchars(trim($_POST['name']      ?? ''), ENT_XML1, 'UTF-8');
$roll      = htmlspecialchars(trim($_POST['roll']      ?? ''), ENT_XML1, 'UTF-8');
$reason    = htmlspecialchars(trim($_POST['reason']    ?? ''), ENT_XML1, 'UTF-8');
$from_date = htmlspecialchars(trim($_POST['from_date'] ?? ''), ENT_XML1, 'UTF-8');
$to_date   = htmlspecialchars(trim($_POST['to_date']   ?? ''), ENT_XML1, 'UTF-8');

// Validate required fields
if (empty($name) || empty($roll) || empty($reason) || empty($from_date) || empty($to_date)) {
    header('Location: apply_leave.html?error=missing_fields');
    exit;
}

// Validate dates
if ($to_date < $from_date) {
    header('Location: apply_leave.html?error=invalid_dates');
    exit;
}

// Load or create XML file
$xml_file = __DIR__ . '/leaves.xml';

if (file_exists($xml_file) && filesize($xml_file) > 0) {
    $xml = simplexml_load_file($xml_file);
    if ($xml === false) {
        // Corrupted — rebuild
        $xml = new SimpleXMLElement('<leaves></leaves>');
    }
} else {
    $xml = new SimpleXMLElement('<leaves></leaves>');
}

// Append new leave node
$leave = $xml->addChild('leave');
$leave->addChild('name',      $name);
$leave->addChild('roll',      $roll);
$leave->addChild('reason',    $reason);
$leave->addChild('from',      $from_date);
$leave->addChild('to',        $to_date);
$leave->addChild('status',    'Pending');
$leave->addChild('submitted', date('Y-m-d H:i:s'));

// Save back to file
$result = $xml->asXML($xml_file);

if ($result) {
    header('Location: apply_leave.html?success=1');
} else {
    header('Location: apply_leave.html?error=save_failed');
}
exit;
