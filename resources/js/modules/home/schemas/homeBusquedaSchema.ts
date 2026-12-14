import { z } from 'zod';

const homeBusquedaObject = z.object({
    categoria: z.string().optional(),
    check_in: z.string().optional(),
    check_out: z.string().optional(),
    adultos: z.string().regex(/^(?:[1-9]|1\d|20)$/),
    ninos: z.string().regex(/^(?:\d|1\d|20)$/),
    precio_min: z.string().optional(),
    precio_max: z.string().optional(),
    amenidad: z.string().optional(),
    orden: z.enum(['recomendado', 'precio-asc', 'precio-desc']).optional(),
});

export const homeBusquedaSchema = homeBusquedaObject
    .refine(
        (data) =>
            !data.precio_min ||
            !data.precio_max ||
            Number(data.precio_min) <= Number(data.precio_max),
        {
            message: 'El máximo debe ser igual o mayor al mínimo.',
            path: ['precio_max'],
        },
    )
    .refine((data) => !data.check_out || !!data.check_in, {
        message: 'Indica la fecha de llegada.',
        path: ['check_in'],
    })
    .refine(
        (data) =>
            !data.check_in || !data.check_out || data.check_out > data.check_in,
        {
            message: 'La salida debe ser posterior a la llegada.',
            path: ['check_out'],
        },
    )
    .refine((data) => !data.check_in || !!data.check_out, {
        message: 'Indica la fecha de salida.',
        path: ['check_out'],
    });

export type HomeBusquedaFormValues = z.infer<typeof homeBusquedaObject>;
