<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Appointment;
use Carbon\Carbon;

echo "Iniciando migración de estados...\n";

// 1. Pending -> agendada
$count1 = Appointment::where('status', 'pending')->update(['status' => Appointment::STATUS_SCHEDULED]);
echo "Citas 'pending' actualizadas a 'agendada': $count1\n";

// 2. confirmed/CONFIRMED -> confirmada
$count2 = Appointment::whereIn('status', ['confirmed', 'CONFIRMED'])->update(['status' => Appointment::STATUS_CONFIRMED]);
echo "Citas de confirmación actualizadas a 'confirmada': $count2\n";

// 3. Pasadas -> cancelada
$count3 = Appointment::where('scheduled_at', '<', Carbon::now())
    ->whereIn('status', [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CONFIRMED])
    ->update(['status' => Appointment::STATUS_CANCELLED]);
echo "Citas pasadas marcadas como 'cancelada': $count3\n";

echo "Migración completada.\n";
