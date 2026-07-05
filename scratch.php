<?php
require_once 'system/Test/bootstrap.php';
$db = \Config\Database::connect();
$q = $db->query("SELECT created_at FROM bookings ORDER BY id DESC LIMIT 1");
$r = $q->getRow();
echo "Latest booking created_at: " . ($r->created_at ?? 'NONE') . "\n";
echo "PHP date('Y-m-d H:i:s'): " . date('Y-m-d H:i:s') . "\n";
