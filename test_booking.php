<?php
// Simple test script for BookingService
require __DIR__ . '/../vendor/autoload.php';
$bookingService = new \App\Services\BookingService();
try {
    $data = $bookingService->getScheduleWithBookedSeats(1);
    echo "Success!\n";
    var_export($data);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
