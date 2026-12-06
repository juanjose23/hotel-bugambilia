@extends('reports.layout.app', [
    'titulo' => $titulo ?? 'Reporte de Cuentas por Cobrar',
    'codigo' => $codigo ?? 'HTB-FIN-001',
    'fechaInicio' => $fechaInicio ?? null,
    'fechaFin' => $fechaFin ?? null,
])

@section('extra-css')
    .section-header { margin-top: 14px; margin-bottom: 6px; color: #711C37; font-size: 9.5pt; font-weight: bold; }
    .amount { text-align: right; white-space: nowrap; }
    .positive { color: #047857; font-weight: bold; }
    .danger { color: #b91c1c; font-weight: bold; }
    .total-box {
        margin-top: 12px;
        padding: 9px 10px;
        border: 1px solid #c5d0df;
        background: #f3f6fa;
        text-align: right;
        font-size: 9pt;
    }
    .total-box strong { color: #711C37; }
    .empty-row { text-align: center; color: #64748b; padding: 10px; font-size: 8pt; }
@endsection

@section('content')
    <p>Saldos actuales de obligaciones creadas entre las fechas seleccionadas. Las cuentas sustituyen el saldo espejo de su reserva. Los importes se mantienen en su moneda original.</p>
    <div class="section-header">1. Reservas sin cuenta vinculada con saldo pendiente</div>
    @include('reports.layout.partials.paginated-table', [
        'paginas' => $paginasReservas,
        'datosHotel' => $datosHotel,
        'fechaInicio' => $fechaInicio ?? null,
        'fechaFin' => $fechaFin ?? null,
        'tableView' => 'reports.financiero.tables.reporte-cuentas-cobrar-reservas',
    ])

    <div class="page-break"></div>

    <div class="section-header">2. Cuentas con saldo pendiente</div>
    @include('reports.layout.partials.paginated-table', [
        'paginas' => $paginasCuentas,
        'datosHotel' => $datosHotel,
        'fechaInicio' => $fechaInicio ?? null,
        'fechaFin' => $fechaFin ?? null,
        'tableView' => 'reports.financiero.tables.reporte-cuentas-cobrar-cuentas',
    ])

    <div class="total-box">
        @forelse($totalesPorMoneda as $total)
            <p>Saldo {{ $total['codigo'] }}: <strong>{{ number_format($total['total'], 2) }}</strong> · {{ $total['registros'] }} obligaciones</p>
        @empty
            <p>Sin saldos pendientes en el período.</p>
        @endforelse
    </div>
@endsection
