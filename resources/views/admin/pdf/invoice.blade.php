<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura - {{ $sale->id }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1c1917; margin: 0; padding: 0; font-size: 11px; line-height: 1.5; background: #fff; }
        
        .premium-border { position: fixed; top: 20px; bottom: 20px; left: 20px; right: 20px; border: 1px solid #d4af37; z-index: -1; }
        
        .header { background: #000; color: #fff; padding: 60px 40px; text-align: center; border-bottom: 3px solid #d4af37; }
        .logo { width: 90px; margin-bottom: 15px; border-radius: 50%; border: 2px solid #d4af37; padding: 5px; background: #fff; }
        .barber-name { color: #d4af37; font-size: 24px; font-weight: 900; text-transform: uppercase; letter-spacing: 8px; margin: 0; }
        .tagline { color: #a8a29e; font-size: 9px; text-transform: uppercase; letter-spacing: 4px; margin-top: 8px; font-weight: bold; }
        
        .content { padding: 40px 60px; }
        
        .invoice-header-table { width: 100%; border-bottom: 1px solid #e7e5e4; margin-bottom: 40px; padding-bottom: 20px; }
        .invoice-header-table td { padding: 0; border: none; vertical-align: top; }
        
        .section-title { font-size: 10px; font-weight: 900; text-transform: uppercase; color: #d4af37; letter-spacing: 2px; margin-bottom: 15px; display: block; }
        
        .info-box { border-left: 2px solid #d4af37; padding-left: 15px; margin-bottom: 20px; }
        .info-label { color: #78716c; text-transform: uppercase; font-size: 8px; font-weight: bold; margin-bottom: 2px; }
        .info-value { color: #1c1917; font-weight: 900; font-size: 11px; text-transform: uppercase; }

        table.items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.items-table th { background: #000; color: #d4af37; text-transform: uppercase; font-size: 9px; padding: 15px; text-align: left; letter-spacing: 1px; }
        table.items-table td { padding: 15px; border-bottom: 1px solid #f5f5f4; font-size: 10px; }
        .text-right { text-align: right; }
        
        .totals-container { margin-top: 40px; position: relative; }
        .exclusivity-message { width: 60%; float: left; padding: 20px; background: #fafaf9; border-left: 4px solid #000; }
        .exclusivity-text { font-style: italic; color: #444; font-size: 10px; line-height: 1.6; }
        .exclusivity-highlight { color: #d4af37; font-weight: 900; text-transform: uppercase; font-size: 11px; display: block; margin-bottom: 5px; }

        .totals-box { width: 35%; float: right; }
        .total-row { display: table; width: 100%; padding: 10px 0; }
        .total-label { display: table-cell; text-align: left; color: #78716c; text-transform: uppercase; font-size: 9px; font-weight: bold; vertical-align: middle; }
        .total-value { display: table-cell; text-align: right; font-size: 20px; font-weight: 900; color: #000; vertical-align: middle; }
        .grand-total { border-top: 2px solid #d4af37; margin-top: 5px; }
        .grand-total .total-value { color: #d4af37; }

        .payment-summary { margin-top: 60px; clear: both; padding: 20px; border: 1px dashed #d4af37; text-align: center; }
        .payment-summary span { margin: 0 15px; font-size: 9px; font-weight: bold; text-transform: uppercase; color: #78716c; }
        .payment-summary strong { color: #000; font-size: 11px; margin-left: 5px; }
        
        .footer { position: fixed; bottom: 50px; left: 0; right: 0; text-align: center; }
        .footer-line { width: 50px; height: 2px; background: #d4af37; margin: 10px auto; }
        .footer-text { color: #a8a29e; font-size: 8px; text-transform: uppercase; letter-spacing: 3px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="premium-border"></div>
    
    <div class="header">
        <img src="{{ public_path('images/logo.jpg') }}" class="logo">
        <h1 class="barber-name">Barbería Oswal</h1>
        <p class="tagline">The Art of Premium Grooming & Distinction</p>
    </div>

    <div class="content">
        <table class="invoice-header-table">
            <tr>
                <td width="50%">
                    <span class="section-title">Detalles del Cliente</span>
                    <div class="info-box">
                        <div class="info-label">Caballero</div>
                        <div class="info-value">{{ $sale->appointment->client_name ?? 'Cliente Distinguido' }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Profesional</div>
                        <div class="info-value">{{ $sale->professional->name ?? 'Maestro Barbero' }}</div>
                    </div>
                </td>
                <td width="50%" class="text-right">
                    <span class="section-title">Información de Factura</span>
                    <div class="info-box" style="border-left: none; border-right: 2px solid #d4af37; padding-left: 0; padding-right: 15px;">
                        <div class="info-label">Número</div>
                        <div class="info-value">#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="info-box" style="border-left: none; border-right: 2px solid #d4af37; padding-left: 0; padding-right: 15px;">
                        <div class="info-label">Fecha de Servicio</div>
                        <div class="info-value">{{ $sale->created_at->format('d / M / Y') }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <span class="section-title">Resumen de Servicios y Productos</span>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th class="text-right">Unid.</th>
                    <th class="text-right">Precio</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td style="font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px;">
                        {{ $item->product ? $item->product->name : ($item->service ? $item->service->name : 'Servicio Premium') }}
                    </td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->unit_price, 0) }}</td>
                    <td class="text-right" style="font-weight: 900; color: #000;">${{ number_format($item->subtotal, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-container">
            <div class="exclusivity-message">
                <span class="exclusivity-highlight">Mensaje de Exclusividad</span>
                <p class="exclusivity-text">
                    "Gracias por confiar en el arte y la precisión de **Barbería Oswal**. Cada corte es una firma de nuestra pasión por el detalle. Tu presencia realza la exclusividad de nuestro salón. Ha sido un honor trabajar en tu estilo hoy."
                </p>
            </div>

            <div class="totals-box">
                <div class="total-row grand-total">
                    <span class="total-label">Inversión Final</span>
                    <span class="total-value">${{ number_format($sale->total, 0) }}</span>
                </div>
            </div>
        </div>

        <div class="payment-summary">
            <span>Método: <strong>{{ strtoupper($sale->payment_method) }}</strong></span>
            @if($sale->payment_method === 'hybrid')
                <span>Efectivo: <strong>${{ number_format($sale->cash_amount, 0) }}</strong></span>
                <span>Cuenta: <strong>${{ number_format($sale->account_amount, 0) }}</strong></span>
            @endif
        </div>
    </div>

    <div class="footer">
        <div class="footer-line"></div>
        <p class="footer-text">Donde el Estilo se Encuentra con la Distinción</p>
    </div>
</body>
</html>
