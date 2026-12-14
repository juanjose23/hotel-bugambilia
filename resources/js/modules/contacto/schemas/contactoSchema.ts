import { z } from 'zod';

export const contactoSchema = z.object({
    nombre: z
        .string()
        .trim()
        .min(2, 'El nombre debe tener al menos 2 caracteres')
        .max(100, 'El nombre es demasiado largo'),
    email: z
        .string()
        .trim()
        .email('Escribe un correo electrónico válido')
        .max(150, 'El correo es demasiado largo'),
    telefono: z
        .string()
        .trim()
        .min(8, 'El teléfono debe tener al menos 8 dígitos')
        .max(25, 'El teléfono es demasiado largo'),
    asunto: z
        .string()
        .trim()
        .min(3, 'El asunto es requerido')
        .max(200, 'El asunto es demasiado largo'),
    mensaje: z
        .string()
        .trim()
        .min(10, 'El mensaje debe tener al menos 10 caracteres')
        .max(1000, 'El mensaje es demasiado largo'),
});

export type ContactoFormValues = z.infer<typeof contactoSchema>;
