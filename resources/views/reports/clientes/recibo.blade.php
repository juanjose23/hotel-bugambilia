<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Recibo de pago</title><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}h1{font-size:20px}td{padding:8px;border-bottom:1px solid #ddd}</style></head><body>
<h2>{{ $hotel['nombre'] }}</h2><p>{{ $hotel['direccion'] }} · {{ $hotel['telefono'] }}</p>
<h1>Constancia de pago #{{ $pago->id }}</h1>
<p>@if($pago->cuenta->reserva) Reserva {{ $pago->cuenta->reserva->codigo_reserva }} · @endif Cuenta {{ $pago->cuenta->numero_cuenta }}</p>
<table><tr><td>Cliente</td><td>{{ $pago->cuenta->reserva?->nombre_cliente ?? $pago->cuenta->cliente?->persona?->nombre_completo ?? 'Cliente' }}</td></tr>
<tr><td>Fecha</td><td>{{ $pago->created_at->format('d/m/Y H:i') }}</td></tr>
<tr><td>Importe</td><td>{{ $pago->moneda?->codigo }} {{ number_format((float) $pago->monto, 2) }}</td></tr>
<tr><td>Forma de pago</td><td>{{ $pago->forma_pago->getLabel() }}</td></tr>
<tr><td>Estado actual</td><td>{{ $pago->estado->getLabel() }}</td></tr></table>
<p>Esta constancia refleja el estado actual del registro. Solo los pagos aplicados afectan el saldo. La factura fiscal se emite por separado.</p>
</body></html>