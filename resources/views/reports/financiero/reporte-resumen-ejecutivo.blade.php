@extends('reports.layout.app', ['titulo' => 'Resumen operativo financiero por moneda', 'codigo' => 'HTB-FIN-003'])

@section('content')
    <p>Reservas vigentes, pagos aplicados y ventas registradas entre {{ $fechaInicio }} y {{ $fechaFin }}, inclusive. Saldos actuales de obligaciones creadas en ese período.</p>
    @forelse($resumenPorMoneda as $resumen)
        <h3>{{ $resumen['codigo'] }}</h3>
        <table class="data-table">
            <tbody>
                <tr><td>Total de reservas vigentes creadas</td><td>{{ number_format($resumen['totalIngresosReservas'], 2) }}</td></tr>
                <tr><td>Cantidad de reservas vigentes creadas</td><td>{{ $resumen['cantidadReservas'] }}</td></tr>
                <tr><td>Pagos aplicados registrados</td><td>{{ number_format($resumen['totalRecaudado'], 2) }}</td></tr>
                <tr><td>Saldo pendiente de obligaciones creadas</td><td>{{ number_format($resumen['totalCuentasPorCobrar'], 2) }}</td></tr>
                <tr><td>Total de ventas</td><td>{{ number_format($resumen['totalVentas'], 2) }}</td></tr>
            </tbody>
        </table>
    @empty
        <p>No hay movimientos en el período.</p>
    @endforelse
    <p>Los importes se presentan por moneda original. Los pagos aplicados incluyen canales pendientes de conciliación bancaria. Este resumen no calcula egresos, costos ni utilidad; no es un estado de resultados.</p>
@endsection
