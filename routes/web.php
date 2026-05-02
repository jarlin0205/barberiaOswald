<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Models\Professional;
use App\Models\Service;

Route::get('/', function () {
    $professionals = Professional::where('is_active', true)->get();
    $services = Service::all();
    $categories = \App\Models\ServiceCategory::with('services')
                    ->orderByRaw("CASE WHEN name LIKE '%corte%' THEN 0 ELSE 1 END")
                    ->orderBy('name')
                    ->get();
    return view('welcome', compact('professionals', 'services', 'categories'));
});

Route::get('/api/availability', [\App\Http\Controllers\BookingController::class, 'getAvailability']);
Route::post('/api/appointments', [\App\Http\Controllers\BookingController::class, 'store']);

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/mark-as-read', [DashboardController::class, 'markAsRead'])->name('admin.notifications.markAsRead');
    Route::post('/appointments/{appointment}/confirm', [DashboardController::class, 'markAsConfirmed'])->name('admin.appointments.markAsConfirmed');
    Route::post('/appointments/{appointment}/see', [DashboardController::class, 'markIndividualAsSeen'])->name('admin.appointments.markIndividualAsSeen');
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('admin.appointments');
    Route::post('/appointments', [AdminController::class, 'storeAppointment'])->name('admin.appointments.store');
    Route::get('/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
    Route::post('/inventory', [AdminController::class, 'storeProduct'])->name('admin.inventory.store');
    Route::put('/inventory/{product}', [AdminController::class, 'updateProduct'])->name('admin.inventory.update');
    Route::delete('/inventory/{product}', [AdminController::class, 'destroyProduct'])->name('admin.inventory.destroy');
    Route::get('/sales', [AdminController::class, 'sales'])->name('admin.sales');
    Route::get('/expenses', [AdminController::class, 'expenses'])->name('admin.expenses');
    Route::get('/professionals', [AdminController::class, 'professionals'])->name('admin.professionals');
    Route::post('/professionals', [AdminController::class, 'storeProfessional'])->name('admin.professionals.store');
    Route::put('/professionals/{professional}', [AdminController::class, 'updateProfessional'])->name('admin.professionals.update');
    Route::delete('/professionals/{professional}', [AdminController::class, 'destroyProfessional'])->name('admin.professionals.destroy');
    
    Route::get('/services', [AdminController::class, 'services'])->name('admin.services');
    Route::post('/services', [AdminController::class, 'storeService'])->name('admin.services.store');
    Route::put('/services/{service}', [AdminController::class, 'updateService'])->name('admin.services.update');
    Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('admin.services.destroy');

    // Gestión de Citas (Acciones)
    Route::post('/appointments/{appointment}/cancel', [AdminController::class, 'cancelAppointment'])->name('admin.appointments.cancel');
    Route::post('/appointments/{appointment}/reschedule', [AdminController::class, 'rescheduleAppointment'])->name('admin.appointments.reschedule');
    Route::post('/appointments/{appointment}/complete', [AdminController::class, 'completeAppointment'])->name('admin.appointments.complete');
    Route::delete('/appointments/{appointment}/delete', [AdminController::class, 'deleteAppointment'])->name('admin.appointments.delete');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');

    // Facturación PDF
    Route::get('/sales/{sale}/invoice', [AdminController::class, 'downloadInvoice'])->name('admin.sales.invoice');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
