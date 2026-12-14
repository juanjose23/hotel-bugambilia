<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EjemploInertiaController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('home/Home');
    }

    public function error(Request $request, int $status = 500): Response
    {
        return Inertia::render('Error', [
            'status' => $status,
            'message' => 'Ejemplo de error con Inertia v3',
        ]);
    }
}
