import type { ComponentProps, ReactNode } from 'react';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';

interface CampoCuentaProps extends ComponentProps<typeof Input> {
    id: string;
    etiqueta: string;
    error?: string;
    accion?: ReactNode;
    ayuda?: string;
}

export function CampoCuenta({
    id,
    etiqueta,
    error,
    accion,
    ayuda,
    className,
    ...input
}: CampoCuentaProps) {
    const descripcion = [ayuda && id + '-ayuda', error && id + '-error']
        .filter(Boolean)
        .join(' ');

    return (
        <Field className="min-w-0 gap-2" data-invalid={!!error}>
            <FieldLabel htmlFor={id}>{etiqueta}</FieldLabel>
            <div className="relative">
                <Input
                    {...input}
                    id={id}
                    className={className}
                    aria-invalid={!!error}
                    aria-describedby={descripcion || undefined}
                />
                {accion}
            </div>
            {ayuda && (
                <p id={id + '-ayuda'} className="text-sm text-muted-foreground">
                    {ayuda}
                </p>
            )}
            <FieldError id={id + '-error'}>{error}</FieldError>
        </Field>
    );
}
