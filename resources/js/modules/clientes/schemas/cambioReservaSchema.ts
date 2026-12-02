import { z } from 'zod';
export const cambioReservaSchema = z
    .object({
        fecha_check_in: z.string().min(1, 'Indica la entrada'),
        fecha_check_out: z.string().min(1, 'Indica la salida'),
        habitacion_id: z.number().int().positive(),
        adultos: z.number().int().min(1).max(30),
        ninos: z.number().int().min(0).max(30),
        notas: z.string().max(500),
        clave: z.string(),
    })
    .refine((d) => d.fecha_check_out > d.fecha_check_in, {
        path: ['fecha_check_out'],
        message: 'La salida debe ser posterior a la entrada',
    });
export type CambioReservaData = z.infer<typeof cambioReservaSchema>;
