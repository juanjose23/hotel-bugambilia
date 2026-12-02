<?php

declare(strict_types=1);

namespace App\Actions\Clientes;

use App\Repository\Models\Cuentas\PagoCuenta;
use App\Support\Barcode\Support\HotelInfo;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

final class GenerarReciboPortal
{
    public function ejecutar(PagoCuenta $pago): Response
    {
        $pago->loadMissing(['cuenta.reserva', 'cuenta.cliente.persona', 'moneda']);

        return Pdf::loadView('reports.clientes.recibo', ['pago' => $pago, 'hotel' => HotelInfo::getInfo()])->download('recibo-'.$pago->id.'.pdf');
    }
}
