import { z } from 'zod';

export const promocionFiltrosSchema = z.object({
    categoria: z.string(),
    buscar: z.string().max(80, 'Usa una búsqueda de hasta 80 caracteres'),
});

export type PromocionFiltrosValues = z.infer<typeof promocionFiltrosSchema>;
