<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Appointment;
use App\Models\Sale;
use App\Models\Expense;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $stats = [
            'appointments_today_count' => Appointment::whereDate('scheduled_at', $today)->count(),
            'sales_today_sum' => Sale::whereDate('created_at', $today)->sum('total'),
            'expenses_month_sum' => Expense::whereMonth('date', Carbon::now()->month)->sum('amount'),
            'total_professionals_count' => \App\Models\Professional::where('is_active', true)->count(),
            'unread_appointments' => Appointment::where('is_read', false)->count(),
        ];

        // Datos para los modales de detalle
        $todayAppointments = Appointment::with(['professional', 'service'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $todaySales = Sale::whereDate('created_at', $today)
            ->with(['appointment.service', 'professional', 'items.service', 'items.product'])
            ->get();

        $monthExpenses = Expense::whereMonth('date', Carbon::now()->month)
            ->orderBy('date', 'desc')
            ->get();

        $allProfessionals = \App\Models\Professional::where('is_active', true)->get();
        $allProducts = \App\Models\Product::where('stock', '>', 0)->orderBy('name', 'asc')->get();

        // Traer las 5 citas más próximas (del día de hoy en adelante) ordenadas por cercanía
        $recentAppointments = Appointment::with(['professional', 'service'])
            ->where('scheduled_at', '>=', Carbon::today()) 
            ->orderBy('scheduled_at', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentAppointments', 'todayAppointments', 'todaySales', 'monthExpenses', 'allProfessionals', 'allProducts'));
    }

    public function markAsRead()
    {
        Appointment::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function markAsConfirmed(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'CONFIRMED',
            'is_read' => true
        ]);
        return response()->json(['success' => true]);
    }

    public function markIndividualAsSeen(Appointment $appointment)
    {
        $appointment->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
