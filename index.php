<?php
// Detect protocol
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";

// Build full redirect URL
$uri = $protocol . $_SERVER['HTTP_HOST'] . "/dashboard/";

// Redirect to dashboard
header("Location: " . $uri);
exit;
?>
