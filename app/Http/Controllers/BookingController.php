<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Professional;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function getAvailability(Request $request)
    {
        $request->validate([
            'professional_id' => 'required|exists:professionals,id',
            'date' => 'required|date_format:Y-m-d',
            'service_id' => 'required|exists:services,id',
        ]);

        // Forzar zona horaria de Bogotá para todos los cálculos
        $timezone = 'America/Bogota';
        $date = Carbon::createFromFormat('Y-m-d', $request->date, $timezone)->startOfDay();
        $now = Carbon::now($timezone);
        
        // Si la fecha elegida es en el pasado, no hay disponibilidad
        if ($date->lt($now->copy()->startOfDay())) {
            return response()->json(['available_slots' => []]);
        }

        $startOfDay = $date->copy()->setTime(8, 0);
        $endOfDay = $date->copy()->setTime(21, 0); // 9 PM

        $service = Service::find($request->service_id);
        $duration = $service->duration_minutes ?? 45;

        // Obtener citas del día
        $appointments = Appointment::where('professional_id', $request->professional_id)
            ->whereDate('scheduled_at', $date->toDateString())
            ->whereIn('status', [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CONFIRMED])
            ->get();

        $slots = [];
        $current = $startOfDay->copy();

        while ($current->copy()->addMinutes($duration)->lte($endOfDay)) {
            // Si es hoy, filtrar slots que ya pasaron (margen 30 min)
            if ($date->isSameDay($now) && $current->lt($now->copy()->addMinutes(30))) {
                $current->addMinutes(15);
                continue;
            }

            $slotEnd = $current->copy()->addMinutes($duration);
            $isConflict = false;

            foreach ($appointments as $app) {
                // ... lógica de conflicto mantenida ...
                $appDuration = $app->service ? ($app->service->duration_minutes ?? 45) : 45;
                $appStart = Carbon::parse($app->scheduled_at);
                $appEnd = $appStart->copy()->addMinutes($appDuration);

                if ($current->lt($appEnd) && $slotEnd->gt($appStart)) {
                    $isConflict = true;
                    break;
                }
            }

            if (!$isConflict) {
                $slots[] = $current->format('H:i');
            }

            $current->addMinutes(15);
        }

        return response()->json(['available_slots' => $slots]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => ['required', 'string', 'regex:/^[0-9\s]{7,15}$/'],
            'service_id' => 'required|exists:services,id',
            'professional_id' => 'required|exists:professionals,id',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
        ], [
            'whatsapp.regex' => 'El número de WhatsApp debe contener entre 7 y 15 dígitos.',
            'name.required' => 'El nombre es obligatorio.',
            'scheduled_date.after_or_equal' => 'La fecha de la cita no puede ser en el pasado.'
        ]);

        $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['time']);

        // Doble verificación de disponibilidad (seguridad)
        $conflicts = Appointment::where('professional_id', $validated['professional_id'])
            ->where('scheduled_at', $scheduledAt)
            ->exists();

        if ($conflicts) {
            return response()->json(['message' => 'Lamentablemente este horario se acaba de ocupar.'], 422);
        }

        $appointment = Appointment::create([
            'client_name' => $validated['name'],
            'client_phone' => $validated['whatsapp'],
            'client_email' => $validated['email'] ?? null,
            'professional_id' => $validated['professional_id'],
            'service_id' => $validated['service_id'],
            'scheduled_at' => $scheduledAt,
            'status' => Appointment::STATUS_SCHEDULED,
            'notes' => $validated['notes'] ?? null,
        ]);
        return response()->json([
            'message' => 'Reserva confirmada con éxito.',
            'appointment' => $appointment
        ]);
    }
}
