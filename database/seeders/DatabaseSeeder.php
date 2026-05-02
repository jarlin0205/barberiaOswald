<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Professional;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::create([
            'name' => 'Oswal Admin',
            'email' => 'admin@oswal.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Professionals
        $oswal = Professional::create([
            'name' => 'Oswal Quintero',
            'email' => 'oswal@oswal.com',
            'phone' => '123456789',
            'specialties' => ['Corte Clásico', 'Barbería de Lujo', 'Mascarillas'],
            'is_active' => true,
        ]);

        $johan = Professional::create([
            'name' => 'Johan Barber',
            'email' => 'johan@oswal.com',
            'phone' => '987654321',
            'specialties' => ['Fades Modernos', 'Diseños', 'Colorimetría'],
            'is_active' => true,
        ]);

        // 3. Services
        $corte = Service::create([
            'name' => 'Corte Oswal Signature',
            'slug' => 'corte-signature',
            'description' => 'Corte completo con lavado y acabado.',
            'price' => 15.00,
            'duration_minutes' => 45,
            'category' => 'corte',
        ]);

        $barba = Service::create([
            'name' => 'Ritual de Barba',
            'slug' => 'ritual-barba',
            'description' => 'Afeitado tradicional con toalla caliente.',
            'price' => 12.00,
            'duration_minutes' => 30,
            'category' => 'barberia',
        ]);

        $facial = Service::create([
            'name' => 'Limpieza Facial Premium',
            'slug' => 'limpieza-facial',
            'description' => 'Hidratación y mascarilla negra.',
            'price' => 10.00,
            'duration_minutes' => 20,
            'category' => 'mascarilla',
        ]);

        // 4. Products
        $pomada = Product::create([
            'name' => 'Pomada Mate Oswal',
            'price' => 18.00,
            'stock' => 50,
            'category' => 'Peinado',
        ]);

        $aceite = Product::create([
            'name' => 'Aceite para Barba Wood & Spice',
            'price' => 12.00,
            'stock' => 20,
            'category' => 'Cuidado Barba',
        ]);

        // 5. Appointments (Dummy)
        Appointment::create([
            'client_name' => 'Carlos Gomez',
            'client_phone' => '5551234',
            'professional_id' => $oswal->id,
            'service_id' => $corte->id,
            'scheduled_at' => Carbon::today()->setHour(9)->setMinute(0),
            'status' => 'confirmed',
        ]);

        Appointment::create([
            'client_name' => 'Luis Martinez',
            'client_phone' => '5559876',
            'professional_id' => $johan->id,
            'service_id' => $barba->id,
            'scheduled_at' => Carbon::today()->setHour(10)->setMinute(30),
            'status' => 'pending',
        ]);

        // 6. Sales (Dummy)
        $sale = Sale::create([
            'appointment_id' => 1, // Vinculado a la cita de Carlos Gomez
            'professional_id' => $oswal->id,
            'total' => 33.00,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'service_id' => $corte->id,
            'quantity' => 1,
            'unit_price' => 15.00,
            'subtotal' => 15.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $pomada->id,
            'quantity' => 1,
            'unit_price' => 18.00,
            'subtotal' => 18.00,
        ]);

        // 7. Expenses
        Expense::create([
            'name' => 'Alquiler Local',
            'amount' => 500.00,
            'category' => 'Insumos',
            'date' => Carbon::now(),
        ]);
        
        Expense::create([
            'name' => 'Productos de limpieza',
            'amount' => 45.50,
            'category' => 'Mantenimiento',
            'date' => Carbon::now(),
        ]);
    }
}
