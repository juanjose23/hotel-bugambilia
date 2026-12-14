import type { FieldErrors, UseFormReturn } from 'react-hook-form';
import { ContactoCuenta } from '@/modules/shared/components/booking/ContactoCuenta';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useContactoReserva } from '@/modules/shared/hooks/useContactoReserva';
import type { ReservarPromocionValues } from '../../schemas/reservarPromocionSchema';

interface ReservaContactoSectionProps {
    form: UseFormReturn<ReservarPromocionValues>;
    errors: FieldErrors<ReservarPromocionValues>;
}

export function ReservaContactoSection({
    form,
    errors,
}: ReservaContactoSectionProps) {
    const contacto = useContactoReserva();

    const campos = [
        {
            name: 'nombre_cliente',
            label: 'Nombre completo',
            type: 'text',
            autoComplete: 'name',
            condition: !contacto?.nombre,
        },
        {
            name: 'telefono_cliente',
            label: 'Teléfono',
            type: 'tel',
            autoComplete: 'tel',
            condition: true,
        },
        {
            name: 'email_cliente',
            label: 'Correo electrónico',
            type: 'email',
            autoComplete: 'email',
            condition: !contacto?.correo,
        },
    ].filter(({ condition }) => condition);

    return (
        <section
            aria-labelledby="promocion-contacto"
            className="space-y-4 border-t border-border pt-6"
        >
            <div>
                <h2
                    id="promocion-contacto"
                    className="font-serif text-2xl font-semibold text-foreground"
                >
                    Datos de contacto
                </h2>
                <p className="mt-1 text-sm text-muted-foreground">
                    Los usaremos para enviarte la confirmación.
                </p>
            </div>

            {contacto && <ContactoCuenta contacto={contacto} />}

            {campos.map((input) => (
                <Field key={input.name}>
                    <FieldLabel htmlFor={`promocion-${input.name}`}>
                        {input.label}
                    </FieldLabel>
                    <Input
                        id={`promocion-${input.name}`}
                        type={input.type}
                        autoComplete={input.autoComplete}
                        maxLength={
                            input.name === 'telefono_cliente' ? 20 : undefined
                        }
                        className="h-11 rounded-xl"
                        {...form.register(
                            input.name as keyof ReservarPromocionValues,
                        )}
                    />
                    {input.name === 'telefono_cliente' && (
                        <p className="text-xs text-muted-foreground">
                            Se actualizará el teléfono de tu cuenta.
                        </p>
                    )}
                    <FieldError>
                        {
                            errors[input.name as keyof ReservarPromocionValues]
                                ?.message
                        }
                    </FieldError>
                </Field>
            ))}

            <Field>
                <FieldLabel htmlFor="promocion-notas">
                    Observaciones opcionales
                </FieldLabel>
                <Textarea
                    id="promocion-notas"
                    rows={3}
                    placeholder="Alergias, horario especial u otra indicación"
                    className="rounded-xl"
                    {...form.register('notas')}
                />
                <FieldError>{errors.notas?.message}</FieldError>
            </Field>
        </section>
    );
}
