<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Cierre de Caja - Hotel Bugambilias</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            border-bottom: 4px solid #711C37;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .hotel-logo {
            font-size: 22px;
            font-weight: bold;
            color: #711C37;
        }
        .hotel-subtitle {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-box {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 12px;
            background: #f9f9f9;
        }
        .info-box h4 {
            font-size: 11px;
            color: #711C37;
            text-transform: uppercase;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
        }
        .info-row {
            font-size: 10px;
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
        }
        .info-row .label { color: #666; font-size: 9px; }
        .info-row .value { font-weight: bold; color: #333; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #711C37;
            color: white;
            font-size: 9px;
            text-transform: uppercase;
            padding: 8px;
            text-align: left;
            border: 1px solid #711C37;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 9px;
            text-align: left;
        }
        tr:nth-child(even) td { background: #f9f9f9; }
        .total-row {
            font-weight: bold;
            background: #f0f0f0 !important;
        }
        .currency { text-align: right; font-family: 'DejaVu Sans Mono', monospace; }
        .negative { color: #d32f2f; }
        .positive { color: #388e3c; }
        .zero { color: #666; }
        .signature-area {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 9px;
        }
        .footer {
            margin-top: 30px;
            border-top: 2px solid #ddd;
            padding-top: 10px;
            font-size: 8px;
            color: #666;
            text-align: center;
        }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

<div class="header">
    <div class="hotel-logo">Hotel Bugambilias</div>
    <div class="hotel-subtitle">Sistema de Gestión Hotelera — Módulo de Tesorería y Caja</div>
    <div class="report-title">Reporte de Cierre de Caja y Arqueo</div>
</div>

<div class="info-grid">
    <div class="info-box">
        <h4>Datos de la Sesión</h4>
        <div class="info-row"><span class="label">Caja:</span> <span class="value">{{ $caja->codigo }} — {{ $caja->nombre }}</span></div>
        <div class="info-row"><span class="label">Ubicación:</span> <span class="value">{{ $caja->ubicacion }}</span></div>
        <div class="info-row"><span class="label">Turno N°:</span> <span class="value">{{ $sesion->codigo }}</span></div>
        <div class="info-row"><span class="label">Cajero Responsable:</span> <span class="value">{{ $sesion->usuario->name }}</span></div>
        <div class="info-row"><span class="label">Fecha Apertura:</span> <span class="value">{{ \Carbon\Carbon::parse($sesion->abierta_at)->format('d/m/Y H:i') }}</span></div>
        <div class="info-row"><span class="label">Estado:</span> <span class="value">{{ ucfirst($sesion->estado) }}</span></div>
    </div>
    <div class="info-box">
        <h4>Datos del Arqueo</h4>
        <div class="info-row"><span class="label">Fecha Cierre:</span> <span class="value">{{ now()->format('d/m/Y H:i') }}</span></div>
        <div class="info-row"><span class="label">Moneda:</span> <span class="value">{{ $arqueo->moneda->codigo }}</span></div>
        <div class="info-row"><span class="label">Arqueo generado por:</span> <span class="value">{{ $arqueo->usuario->name }}</span></div>
        @if($arqueo->aprobado_por)
            <div class="info-row"><span class="label">Aprobado por:</span> <span class="value">{{ $arqueo->aprobadoPor->name }}</span></div>
            <div class="info-row"><span class="label">Fecha aprobación:</span> <span class="value">{{ \Carbon\Carbon::parse($arqueo->aprobado_at)->format('d/m/Y H:i') }}</span></div>
        @endif
        <div class="info-row"><span class="label">Estado Arqueo:</span> <span class="value">{{ ucfirst(str_replace('_', ' ', $arqueo->estado)) }}</span></div>
    </div>
</div>

<table>
    <thead>
    <tr>
        <th style="width: 40%">Concepto</th>
        <th style="width: 20%">Importe</th>
        <th style="width: 20%">Moneda</th>
        <th>Detalle</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>Fondo inicial</td>
        <td class="currency">{{ number_format($arqueo->fondo_inicial, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Fondo entregado al inicio del turno</td>
    </tr>
    <tr>
        <td>Ingresos en efectivo</td>
        <td class="currency {{ $arqueo->ingresos_efectivo > 0 ? 'positive' : 'zero' }}">{{ number_format($arqueo->ingresos_efectivo, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Cobros en efectivo registrados</td>
    </tr>
    <tr>
        <td>Egresos en efectivo</td>
        <td class="currency {{ $arqueo->egresos_efectivo > 0 ? 'negative' : 'zero' }}">{{ number_format($arqueo->egresos_efectivo, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Retiros, egresos manuales y pagos</td>
    </tr>
    <tr>
        <td>Devoluciones en efectivo</td>
        <td class="currency {{ $arqueo->devoluciones_efectivo > 0 ? 'negative' : 'zero' }}">{{ number_format($arqueo->devoluciones_efectivo, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Vuelos entregados por devoluciones</td>
    </tr>
    <tr class="total-row">
        <td><strong>Efectivo esperado</strong></td>
        <td class="currency"><strong>{{ number_format($arqueo->efectivo_esperado, 2) }}</strong></td>
        <td><strong>{{ $arqueo->moneda->codigo }}</strong></td>
        <td>Fondo + Ingresos − Egresos − Devoluciones</td>
    </tr>
    <tr>
        <td><strong>Efectivo contado</strong></td>
        <td class="currency"><strong>{{ number_format($arqueo->efectivo_contado, 2) }}</strong></td>
        <td><strong>{{ $arqueo->moneda->codigo }}</strong></td>
        <td>Conteo físico realizado por el cajero</td>
    </tr>
    <tr class="total-row">
        <td><strong>Diferencia</strong></td>
        <td class="currency {{ $arqueo->diferencia > 0 ? 'positive' : ($arqueo->diferencia < 0 ? 'negative' : 'zero') }}"><strong>{{ number_format($arqueo->diferencia, 2) }}</strong></td>
        <td><strong>{{ $arqueo->moneda->codigo }}</strong></td>
        <td>Contado − Esperado</td>
    </tr>
    <tr>
        <td>Sobrante</td>
        <td class="currency {{ $arqueo->sobrante > 0 ? 'positive' : 'zero' }}">{{ number_format($arqueo->sobrante, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Exceso en el conteo físico</td>
    </tr>
    <tr>
        <td>Faltante</td>
        <td class="currency {{ $arqueo->faltante > 0 ? 'negative' : 'zero' }}">{{ number_format($arqueo->faltante, 2) }}</td>
        <td>{{ $arqueo->moneda->codigo }}</td>
        <td>Déficit en el conteo físico</td>
    </tr>
    </tbody>
</table>

@if($arqueo->diferencia !== 0.0 && $arqueo->motivo_diferencia)
    <div class="info-box" style="background: #fff3f3; border-color: #ffcccc;">
        <h4 style="color: #d32f2f;">Justificación de Diferencia</h4>
        <p style="font-size: 9px; color: #555;">{{ $arqueo->motivo_diferencia }}</p>
    </div>
@endif

@if($arqueo->estado === 'pendiente_revision')
    <div class="info-box" style="background: #fffdf0; border-color: #ffe082;">
        <h4 style="color: #f57c00;">Pendiente de Aprobación</h4>
        <p style="font-size: 9px; color: #555;">Este arqueo tiene una diferencia y requiere aprobación de un supervisor autorizado.</p>
    </div>
@endif

<div class="signature-area">
    <div class="signature-box">
        <div class="signature-line">Cajero Responsable</div>
        <div style="font-size: 9px; color: #666;">{{ $sesion->usuario->name }}</div>
    </div>
    <div class="signature-box">
        <div class="signature-line">Supervisor (si aplica)</div>
        <div style="font-size: 9px; color: #666;">{{ $arqueo->aprobadoPor->name ?? '—' }}</div>
    </div>
</div>

<div class="footer">
    Hotel Bugambilias — Reporte generado automáticamente por el sistema de tesorería.
    Este documento es parte del registro contable y de auditoría del hotel.
</div>

</body>
</html>
