import { z } from 'zod';

const datosEventoSchema = z.object({
    nombre: z
        .string()
        .min(2, 'El nombre debe tener al menos 2 caracteres.')
        .max(100, 'El nombre no puede exceder 100 caracteres.'),
    email: z
        .string()
        .email('Por favor ingresa un correo electrónico válido.')
        .max(120, 'El correo no puede exceder 120 caracteres.'),
    telefono: z
        .string()
        .min(8, 'Ingresa un número telefónico válido de al menos 8 dígitos.')
        .max(20, 'El teléfono es demasiado largo.'),
    tipo_evento: z
        .string()
        .min(
            1,
            'Por favor especifica el tipo de evento (corporativo, boda, cumpleaños, etc.).',
        ),
    fecha: z.string().min(1, 'Por favor selecciona la fecha programada.'),
    hora_inicio: z.string().min(1, 'Por favor selecciona la hora de inicio.'),
    hora_fin: z
        .string()
        .min(1, 'Por favor selecciona la hora estimada de finalización.'),
    asistentes: z
        .string()
        .regex(
            /^[1-9]\d*$/,
            'Indica un número entero de asistentes mayor que cero.',
        ),
    ninos: z
        .string()
        .regex(/^([0-9]|1[0-9]|20)$/)
        .optional(),
    requiere_catering: z.boolean(),
    notas: z
        .string()
        .max(500, 'Las notas no pueden exceder 500 caracteres.')
        .optional(),
});

export function crearEspacioReservaSchema(
    fechaMinima: string,
    capacidad?: number,
) {
    return datosEventoSchema.superRefine((data, ctx) => {
        if (data.fecha && data.fecha < fechaMinima) {
            ctx.addIssue({
                code: 'custom',
                path: ['fecha'],
                message: 'Selecciona una fecha a partir de hoy.',
            });
        }

        if (
            data.hora_inicio &&
            data.hora_fin &&
            data.hora_fin <= data.hora_inicio
        ) {
            ctx.addIssue({
                code: 'custom',
                path: ['hora_fin'],
                message: 'La hora de fin debe ser posterior a la de inicio.',
            });
        }

        if (
            capacidad &&
            Number(data.asistentes) + Number(data.ninos ?? 0) > capacidad
        ) {
            ctx.addIssue({
                code: 'custom',
                path: ['asistentes'],
                message: `El espacio admite hasta ${capacidad} asistentes.`,
            });
        }
    });
}

export type EspacioReservaFormData = z.infer<typeof datosEventoSchema>;
