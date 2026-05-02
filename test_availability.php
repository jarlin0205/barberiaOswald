<?php
require __DIR__ . '/vendor/autoload.php';

use Carbon\Carbon;

$dateStr = '2026-03-22';
$date = Carbon::parse($dateStr);
$now = Carbon::now('America/Bogota');

echo "--- DEBUG AVAILABILITY ---\n";
var_dump($date);
var_dump($now);
echo "Date Requested: " . $date->toDateTimeString() . "\n";
echo "Now (Bogota): " . $now->toDateTimeString() . "\n";
echo "Is Same Day: " . ($date->isSameDay($now) ? 'YES' : 'NO') . "\n";

$startOfDay = $date->copy()->setTime(8, 0);
$endOfDay = $date->copy()->setTime(21, 0);
echo "Range: " . $startOfDay->toDateTimeString() . " to " . $endOfDay->toDateTimeString() . "\n";

$duration = 45;
$slots = [];
$current = $startOfDay->copy();

while ($current->copy()->addMinutes($duration)->lte($endOfDay)) {
    $isPast = false;
    if ($date->isSameDay($now) && $current->lt($now->copy()->addMinutes(30))) {
        $isPast = true;
    }

    if (!$isPast) {
        $slots[] = $current->format('H:i');
    }
    $current->addMinutes(15);
}

echo "Available Slots Found: " . count($slots) . "\n";
if (count($slots) > 0) {
    echo "First 5 slots: " . implode(', ', array_slice($slots, 0, 5)) . "\n";
} else {
    echo "NO SLOTS GENERATED\n";
}
