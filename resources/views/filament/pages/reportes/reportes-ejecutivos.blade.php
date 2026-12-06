<x-filament-panels::page>
    <div class="space-y-6">
        {{-- ─── Subheader / Encabezado ─────────────────────────── --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-950 dark:text-white">Centro de Inteligencia Financiera &
                    Ejecutivo</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Consolidado de ingresos, recaudación fiscal,
                    saldos y documentos vigentes por moneda original.</p>
            </div>
        </div>

        <x-reportes.layout
            modulo="financiero"
            color="indigo"
            icon="heroicon-o-chart-pie"
            :reportData="$reportData"
        >
            <x-slot:kpis>
                @forelse($resumenPorMoneda as $resumen)
                    <section class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <h3 class="mb-3 font-semibold">{{ $resumen['codigo'] }} · {{ $resumen['cantidadReservas'] }} reservas vigentes creadas</h3>
                        <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div><dt>Total de reservas creadas</dt><dd class="font-semibold">{{ number_format($resumen['totalIngresosReservas'], 2) }}</dd></div>
                            <div><dt>Pagos aplicados registrados</dt><dd class="font-semibold">{{ number_format($resumen['totalRecaudado'], 2) }}</dd></div>
                            <div><dt>Saldo de obligaciones creadas</dt><dd class="font-semibold">{{ number_format($resumen['totalCuentasPorCobrar'], 2) }}</dd></div>
                            <div><dt>Total de ventas</dt><dd class="font-semibold">{{ number_format($resumen['totalVentas'], 2) }}</dd></div>
                        </dl>
                    </section>
                @empty
                    <p class="text-sm text-gray-500">Sin datos para el resumen o sin permiso para consultarlo.</p>
                @endforelse
                <p class="text-xs text-gray-500">Sin conversión ni suma entre monedas. Pagos aplicados no equivalen a conciliación bancaria. No calcula egresos ni utilidad.</p>
            </x-slot:kpis>

            {{ $this->reportForm }}

            <x-slot:sidebarExtra>
                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-300">
                    <section class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <h3 class="mb-2 font-semibold text-gray-950 dark:text-white">Criterios del período</h3>
                        <p>Reservas y obligaciones por fecha de creación. Pagos aplicados y ventas por fecha de registro. Se incluye el último día completo.</p>
                    </section>
                    <section class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <h3 class="mb-2 font-semibold text-gray-950 dark:text-white">Interpretación de las cifras</h3>
                        <p>Los saldos son actuales y cada moneda se presenta por separado. Los pagos aplicados pueden estar pendientes de conciliación bancaria.</p>
                        <p class="mt-2">Las ventas y los pagos aplicados se muestran como indicadores independientes.</p>
                    </section>
                </div>
            </x-slot:sidebarExtra>
        </x-reportes.layout>
    </div>
</x-filament-panels::page>
