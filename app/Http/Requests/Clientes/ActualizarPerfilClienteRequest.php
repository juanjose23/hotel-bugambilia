<?php

declare(strict_types=1);

namespace App\Http\Requests\Clientes;

use App\BusinessLogic\Personas\PersonaNatural\ValidCedulaNicaragua;
use App\Repository\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ActualizarPerfilClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $user = $this->user();
        $userId = $user instanceof User ? (int) $user->id : 0;
        $persona = $user instanceof User ? $user->persona : null;
        $juridica = $persona !== null && $persona->tipo_persona === 'juridica';
        $identidad = $juridica ? $persona->personaJuridica : $persona?->personaNatural;
        $tabla = $juridica ? 'personas_juridicas' : 'personas_naturales';
        $tipoIdentificacion = $this->input('tipo_identificacion');
        $tipoIdentificacion = is_string($tipoIdentificacion) ? $tipoIdentificacion : null;

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', "unique:users,email,{$userId}"],
            'telefono' => ['nullable', 'string', 'max:30'],
            'identificacion' => [
                Rule::unique($tabla, 'numero_identificacion')->where('tipo_identificacion', $tipoIdentificacion)->ignore($identidad?->id),
                'nullable',
                'string',
                'max:50',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->input('tipo_identificacion') === 'cedula' && filled($value)) {
                        (new ValidCedulaNicaragua)->validate($attribute, $value, $fail);
                    }
                },
            ],
            'tipo_identificacion' => ['nullable', 'required_with:identificacion', 'string', 'in:cedula,pasaporte,ruc,otro'],
        ];
    }
}
