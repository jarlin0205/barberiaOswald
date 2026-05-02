<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Expense;
use App\Models\Professional;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function appointments(Request $request)
    {
        $query = Appointment::with(['professional', 'service', 'sale.items.product']);

        // Filtro por racha de fechas
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('scheduled_at', \Carbon\Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('scheduled_at', [
                        \Carbon\Carbon::now()->startOfWeek(),
                        \Carbon\Carbon::now()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereMonth('scheduled_at', \Carbon\Carbon::now()->month)
                          ->whereYear('scheduled_at', \Carbon\Carbon::now()->year);
                    break;
                case 'custom':
                    if ($request->filled('custom_date')) {
                        $query->whereDate('scheduled_at', $request->custom_date);
                    }
                    break;
            }
        }

        // Filtro por Profesional
        if ($request->filled('professional_id') && $request->professional_id != 'all') {
            $query->where('professional_id', $request->professional_id);
        }

        // Filtro por Estado
        if ($request->filled('status_filter') && $request->status_filter != 'all') {
            $query->where('status', $request->status_filter);
        }

        $appointments = $query->orderBy('scheduled_at', 'desc')->paginate(20)->withQueryString();
        $professionals = Professional::orderBy('name', 'asc')->get();
        $allServices = Service::orderBy('name', 'asc')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name', 'asc')->get();

        return view('admin.appointments', compact('appointments', 'professionals', 'allServices', 'products'));
    }

    public function storeAppointment(Request $request)
    {
        $data = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => ['required', 'string', 'regex:/^[0-9\s]{7,15}$/'],
            'client_email' => 'nullable|email|max:255',
            'service_id' => 'required|exists:services,id',
            'professional_id' => 'required|exists:professionals,id',
            'scheduled_at_date' => 'required|date|after_or_equal:today',
            'scheduled_at_time' => 'required',
        ], [
            'client_name.required' => 'El nombre del cliente es obligatorio.',
            'client_phone.regex' => 'El número de teléfono debe contener entre 7 y 15 dígitos.',
            'scheduled_at_date.after_or_equal' => 'La fecha no puede ser en el pasado.'
        ]);

        $data['client_phone'] = $request->input('phone_prefix', '+57') . ' ' . $data['client_phone'];
        $data['scheduled_at'] = \Carbon\Carbon::parse($data['scheduled_at_date'] . ' ' . $data['scheduled_at_time']);
        $data['status'] = 'confirmed'; // Por defecto las citas de admin se confirman

        Appointment::create($data);

        return redirect()->route('admin.appointments')->with('success', 'Cita agendada correctamente.');
    }

    public function inventory()
    {
        $products = Product::with('category_rel')->latest()->paginate(15);
        $categories = ProductCategory::orderBy('name')->get();
        return view('admin.inventory', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'product_category_id' => 'required|exists:product_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'El nombre del producto es obligatorio.',
            'price.required' => 'El precio es obligatorio y debe ser numérico.',
            'stock.required' => 'El stock inicial es obligatorio y debe ser un número entero.',
            'product_category_id.required' => 'La categoría es obligatoria.'
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        // Compatibilidad temporal
        $cat = ProductCategory::find($data['product_category_id']);
        $data['category'] = $cat->name;

        Product::create($data);
        return redirect()->route('admin.inventory')->with('success', 'Producto agregado al inventario.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'product_category_id' => 'required|exists:product_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'El nombre del producto es obligatorio.',
            'price.numeric' => 'El precio debe ser un valor numérico.',
            'stock.integer' => 'El stock debe ser un número entero.'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $cat = ProductCategory::find($data['product_category_id']);
        $data['category'] = $cat->name;

        $product->update($data);
        return redirect()->route('admin.inventory')->with('success', 'Producto actualizado.');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        return redirect()->route('admin.inventory')->with('success', 'Producto eliminado.');
    }

    public function sales()
    {
        $sales = Sale::with('items')->latest()->paginate(10);
        return view('admin.sales', compact('sales'));
    }

    public function expenses()
    {
        $expenses = Expense::latest()->paginate(10);
        return view('admin.expenses', compact('expenses'));
    }

    // Gestión de Profesionales
    public function professionals()
    {
        $professionals = Professional::latest()->paginate(10);
        return view('admin.professionals', compact('professionals'));
    }

    public function storeProfessional(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:professionals,email',
            'phone' => ['required', 'string', 'regex:/^[0-9\s]{7,15}$/'],
            'rating' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialties_string' => 'nullable|string',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.unique' => 'Este correo ya está registrado.',
            'phone.regex' => 'El número de teléfono debe contener entre 7 y 15 dígitos.'
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('professionals', 'public');
        }

        $data['phone'] = $request->input('phone_prefix', '+57') . ' ' . $data['phone'];
        $data['is_active'] = true;
        
        // Procesar especialidades desde string a array
        if (!empty($request->specialties_string)) {
            $data['specialties'] = array_map('trim', explode(',', $request->specialties_string));
        } else {
            $data['specialties'] = [];
        }

        Professional::create($data);
        return redirect()->route('admin.professionals')->with('success', 'Profesional registrado.');
    }

    public function updateProfessional(Request $request, Professional $professional)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:professionals,email,' . $professional->id,
            'phone' => ['required', 'string', 'regex:/^[0-9\s]{7,15}$/'],
            'rating' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'specialties_string' => 'nullable|string',
        ], [
            'phone.regex' => 'El número de teléfono debe contener entre 7 y 15 dígitos.',
            'email.email' => 'El formato del correo es inválido.'
        ]);

        if ($request->hasFile('image')) {
            if ($professional->image_path) {
                Storage::disk('public')->delete($professional->image_path);
            }
            $data['image_path'] = $request->file('image')->store('professionals', 'public');
        }

        if ($request->filled('phone')) {
            $data['phone'] = $request->input('phone_prefix', '+57') . ' ' . $data['phone'];
        }

        // Procesar especialidades
        if (isset($request->specialties_string)) {
            $data['specialties'] = array_map('trim', explode(',', $request->specialties_string));
        }

        $professional->update($data);
        return redirect()->route('admin.professionals')->with('success', 'Profesional actualizado.');
    }

    public function destroyProfessional(Professional $professional)
    {
        if ($professional->image_path) {
            Storage::disk('public')->delete($professional->image_path);
        }
        $professional->delete();
        return redirect()->route('admin.professionals')->with('success', 'Profesional eliminado.');
    }

    // Gestión de Categorías
    public function categories()
    {
        $serviceCategories = ServiceCategory::withCount('services')->latest()->get();
        $productCategories = ProductCategory::withCount('products')->latest()->get();
        return view('admin.categories', compact('serviceCategories', 'productCategories'));
    }

    public function storeCategory(Request $request)
    {
        $type = $request->input('type', 'service');
        $table = ($type === 'product') ? 'product_categories' : 'service_categories';
        
        $data = $request->validate([
            'name' => "required|string|max:255|unique:$table,name",
            'type' => 'required|in:service,product',
        ]);

        $data['slug'] = Str::slug($data['name']);

        if ($type === 'product') {
            ProductCategory::create($data);
        } else {
            ServiceCategory::create($data);
        }

        return redirect()->route('admin.categories')->with('success', 'Categoría creada.');
    }

    public function updateCategory(Request $request, $id)
    {
        $type = $request->input('type', 'service');
        $table = ($type === 'product') ? 'product_categories' : 'service_categories';
        
        $request->validate([
            'name' => "required|string|max:255|unique:$table,name,$id",
            'type' => 'required|in:service,product',
        ]);

        $category = ($type === 'product') 
            ? ProductCategory::findOrFail($id) 
            : ServiceCategory::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.categories')->with('success', 'Categoría actualizada.');
    }

    public function destroyCategory(Request $request, $id)
    {
        $type = $request->input('type', 'service');
        $category = ($type === 'product') 
            ? ProductCategory::findOrFail($id) 
            : ServiceCategory::findOrFail($id);
            
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Categoría eliminada.');
    }

    // Gestión de Servicios
    public function services(Request $request)
    {
        $query = Service::with('category_rel')->latest();

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('service_category_id', $request->category_id);
        }

        $services = $query->paginate(15)->withQueryString();
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.services', compact('services', 'categories'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'service_category_id' => 'required|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'El nombre del servicio es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'duration_minutes.required' => 'La duración es obligatoria.',
            'service_category_id.required' => 'La categoría es obligatoria.'
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        // Mantener compatibilidad temporal con campo string si es necesario, 
        // pero priorizamos el ID
        $cat = ServiceCategory::find($data['service_category_id']);
        $data['category'] = $cat->name;
        $data['slug'] = Str::slug($data['name']);

        Service::create($data);
        return redirect()->route('admin.services')->with('success', 'Servicio creado.');
    }

    public function updateService(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'service_category_id' => 'required|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'price.numeric' => 'El precio debe ser un número.',
            'duration_minutes.integer' => 'La duración debe ser un número entero.'
        ]);

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $cat = ServiceCategory::find($data['service_category_id']);
        $data['category'] = $cat->name;
        $data['slug'] = Str::slug($data['name']);

        $service->update($data);
        return redirect()->route('admin.services')->with('success', 'Servicio actualizado.');
    }

    public function destroyService(Service $service)
    {
        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Servicio eliminado.');
    }
    public function cancelAppointment(Appointment $appointment)
    {
        if (in_array($appointment->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_CANCELLED])) {
            return back()->with('error', 'No se puede cancelar una cita terminada.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);
        return back()->with('success', 'Cita cancelada correctamente.');
    }

    public function rescheduleAppointment(Request $request, Appointment $appointment)
    {
        $request->validate([
            'new_date' => 'required|date|after_or_equal:today',
            'new_time' => 'required',
        ]);

        if (in_array($appointment->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_CANCELLED])) {
            return back()->with('error', 'No se puede reprogramar una cita terminada.');
        }

        $newDateTime = \Carbon\Carbon::parse($request->new_date . ' ' . $request->new_time);
        
        $appointment->update([
            'scheduled_at' => $newDateTime,
            'status' => Appointment::STATUS_SCHEDULED
        ]);

        return back()->with('success', 'Cita reprogramada correctamente.');
    }

    public function completeAppointment(Request $request, Appointment $appointment)
    {
        // Si ya estaba completada, vamos a actualizar la venta existente
        // (La lógica de updateOrCreate abajo se encarga de esto)

        $request->validate([
            'payment_method' => 'required|in:cash,card,hybrid', // efectivo, tarjeta (cuenta), hibrido
            'cash_amount' => 'nullable|numeric|min:0',
            'account_amount' => 'nullable|numeric|min:0',
            'products' => 'nullable|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // 1. Calcular total (Servicio + Productos)
        // 1. Restaurar stock de la venta anterior (si existe) para recalcular correctamente
        if ($appointment->sale) {
            foreach ($appointment->sale->items as $oldItem) {
                if ($oldItem->product_id && $oldItem->product) {
                    $oldItem->product->increment('stock', $oldItem->quantity);
                }
            }
        }

        // 2. Preparar nuevos datos
        $total = $appointment->service->price ?? 0;
        $itemsData = [
            [
                'service_id' => $appointment->service_id,
                'quantity' => 1,
                'unit_price' => $appointment->service->price ?? 0,
                'subtotal' => $appointment->service->price ?? 0,
            ]
        ];

        if ($request->has('products')) {
            foreach ($request->products as $p) {
                $product = Product::find($p['id']);
                $subtotal = $product->price * $p['quantity'];
                $total += $subtotal;
                
                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $p['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                // Reducir Stock
                $product->decrement('stock', $p['quantity']);
            }
        }

        // Validación adicional para pago híbrido: la suma debe coincidir con el total
        $cashAmount = $request->payment_method === 'cash' ? $total : ($request->payment_method === 'hybrid' ? $request->cash_amount : 0);
        $accountAmount = $request->payment_method === 'card' ? $total : ($request->payment_method === 'hybrid' ? $request->account_amount : 0);

        if ($request->payment_method === 'hybrid') {
            if (abs(($cashAmount + $accountAmount) - $total) > 0.01) {
                return back()->with('error', 'La suma de efectivo y cuenta ($' . ($cashAmount + $accountAmount) . ') debe ser igual al total ($' . $total . ').');
            }
        }

        // 2. Crear o Actualizar Venta
        $sale = Sale::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'professional_id' => $appointment->professional_id,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'cash_amount' => $cashAmount,
                'account_amount' => $accountAmount,
                'status' => 'completed',
            ]
        );

        // 3. Crear SaleItems (Limpiar anteriores si es actualización)
        $sale->items()->delete();
        foreach ($itemsData as $item) {
            $item['sale_id'] = $sale->id;
            \App\Models\SaleItem::create($item);
        }

        // 4. Marcar Cita como Completada
        $appointment->update(['status' => Appointment::STATUS_COMPLETED]);

        return back()->with('success', 'Cita completada y venta registrada.')
                     ->with('sale_id', $sale->id);
    }

    public function deleteAppointment(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Cita eliminada permanentemente.');
    }

    public function downloadInvoice(\App\Models\Sale $sale)
    {
        $sale->load(['appointment', 'professional', 'items.product', 'items.service']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.invoice', compact('sale'));
        
        return $pdf->stream('factura-' . $sale->id . '.pdf');
    }
}

