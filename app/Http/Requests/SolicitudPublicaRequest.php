<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SolicitudPublicaRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $cotizacion = $this->routeIs('servicios.cotizaciones.store');

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'string', 'min:8', 'max:25'],
            ...($cotizacion ? [
                'fecha_solicitada' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
                'hora_preferida' => ['nullable', 'date_format:H:i'],
                'personas' => ['required', 'integer', 'min:1', 'max:32767'],
                'mensaje' => ['nullable', 'string', 'max:500'],
            ] : [
                'asunto' => ['required', 'string', 'max:200'],
                'mensaje' => ['required', 'string', 'min:10', 'max:1000'],
            ]),
        ];
    }

    /** @return array{nombre:string,email:string,telefono:string,asunto:string,mensaje:?string,fecha_solicitada?:string,hora_preferida?:?string,personas?:int} */
    public function datos(): array
    {
        return [
            'nombre' => $this->string('nombre')->toString(),
            'email' => $this->string('email')->toString(),
            'telefono' => $this->string('telefono')->toString(),
            'asunto' => $this->string('asunto')->toString(),
            'mensaje' => $this->filled('mensaje') ? $this->string('mensaje')->toString() : null,
            ...($this->routeIs('servicios.cotizaciones.store') ? [
                'fecha_solicitada' => $this->string('fecha_solicitada')->toString(),
                'hora_preferida' => $this->filled('hora_preferida') ? $this->string('hora_preferida')->toString() : null,
                'personas' => $this->integer('personas'),
            ] : []),
        ];
    }
}
