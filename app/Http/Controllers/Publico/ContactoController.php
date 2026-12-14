<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Support\Barcode\Support\HotelInfo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ContactoController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('contacto/Contacto', [
            'hotelInfo' => HotelInfo::getInfo(),
            'asuntoInicial' => mb_substr($request->string('asunto')->toString(), 0, 200),
            'mensajeInicial' => mb_substr($request->string('mensaje')->toString(), 0, 1000),
        ]);
    }
}
