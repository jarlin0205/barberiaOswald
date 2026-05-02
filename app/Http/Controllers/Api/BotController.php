<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Professional;
use App\Models\Service;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class BotController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken($request->device_name)->plainTextToken
        ]);
    }

    public function getProfessionals()
    {
        return Professional::where('is_active', true)->get();
    }

    public function getServices()
    {
        return Service::all();
    }

    public function getAvailability(Request $request)
    {
        $request->validate([
            'professional_id' => 'required|exists:professionals,id',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $date = $request->date;
        $professionalId = $request->professional_id;

        // Lógica básica: 9 AM a 6 PM, cada hora
        $slots = [];
        $start = Carbon::parse($date . ' 09:00:00');
        $end = Carbon::parse($date . ' 18:00:00');

        while ($start < $end) {
            $time = $start->format('H:i');
            $isBooked = Appointment::where('professional_id', $professionalId)
                ->where('scheduled_at', $start->toDateTimeString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if (!$isBooked) {
                $slots[] = $time;
            }
            $start->addHour();
        }

        return response()->json($slots);
    }

    public function storeAppointment(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required|string',
            'client_phone' => 'required|string',
            'professional_id' => 'required|exists:professionals,id',
            'service_id' => 'required|exists:services,id',
            'scheduled_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $appointment = Appointment::create($data);

        return response()->json($appointment, 201);
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($data);

        return response()->json($appointment);
    }
}
