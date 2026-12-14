import { Loader2, Send } from 'lucide-react';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useContactoForm } from '../hooks/useContactoForm';

export function FormularioContacto({
    asuntoInicial = '',
    mensajeInicial = '',
}: {
    asuntoInicial?: string;
    mensajeInicial?: string;
}) {
    const { form, isSubmitting, exito, mensajeExito, submit, resetExito } =
        useContactoForm(asuntoInicial, mensajeInicial);

    if (exito && mensajeExito) {
        return (
            <section
                id="formulario-contacto"
                aria-label="Mensaje enviado"
                className="border-t border-border/50 py-12 md:py-16"
            >
                <div className="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                    <div className="rounded-2xl border border-border bg-card p-8 text-center sm:p-12">
                        <div className="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                            <Send className="size-8" aria-hidden="true" />
                        </div>
                        <h2 className="font-serif text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">
                            Mensaje enviado
                        </h2>
                        <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                            {mensajeExito}
                        </p>
                        <Button
                            type="button"
                            onClick={resetExito}
                            className="mt-6 min-h-11 rounded-xl"
                        >
                            Enviar otro mensaje
                        </Button>
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section
            id="formulario-contacto"
            aria-label="Formulario de contacto"
            className="border-t border-border/50 py-12 md:py-16"
        >
            <div className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <form
                    onSubmit={submit}
                    noValidate
                    className="space-y-6 border border-border bg-card p-5 sm:p-8"
                >
                    <div className="space-y-2">
                        <h2 className="font-serif text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">
                            Envíanos un mensaje
                        </h2>
                        <p className="text-sm leading-relaxed text-muted-foreground">
                            Cuéntanos en qué podemos ayudarte y te responderemos
                            a la brevedad.
                        </p>
                    </div>

                    <div className="grid gap-4 md:grid-cols-2">
                        <Field>
                            <FieldLabel htmlFor="contacto-nombre">
                                Nombre completo
                            </FieldLabel>
                            <Input
                                id="contacto-nombre"
                                type="text"
                                autoComplete="name"
                                placeholder="María González"
                                className="h-11 rounded-xl"
                                {...form.register('nombre')}
                            />
                            <FieldError>
                                {form.formState.errors.nombre?.message}
                            </FieldError>
                        </Field>

                        <Field>
                            <FieldLabel htmlFor="contacto-email">
                                Correo electrónico
                            </FieldLabel>
                            <Input
                                id="contacto-email"
                                type="email"
                                autoComplete="email"
                                placeholder="maria@email.com"
                                className="h-11 rounded-xl"
                                {...form.register('email')}
                            />
                            <FieldError>
                                {form.formState.errors.email?.message}
                            </FieldError>
                        </Field>
                    </div>

                    <Field>
                        <FieldLabel htmlFor="contacto-telefono">
                            Teléfono
                        </FieldLabel>
                        <Input
                            id="contacto-telefono"
                            type="tel"
                            autoComplete="tel"
                            placeholder="+505 8848 4232"
                            className="h-11 rounded-xl"
                            {...form.register('telefono')}
                        />
                        <FieldError>
                            {form.formState.errors.telefono?.message}
                        </FieldError>
                    </Field>

                    <Field>
                        <FieldLabel htmlFor="contacto-asunto">
                            Asunto
                        </FieldLabel>
                        <Input
                            id="contacto-asunto"
                            type="text"
                            autoComplete="off"
                            placeholder="Reserva de habitación"
                            className="h-11 rounded-xl"
                            {...form.register('asunto')}
                        />
                        <FieldError>
                            {form.formState.errors.asunto?.message}
                        </FieldError>
                    </Field>

                    <Field>
                        <FieldLabel htmlFor="contacto-mensaje">
                            Mensaje
                        </FieldLabel>
                        <Textarea
                            id="contacto-mensaje"
                            rows={5}
                            placeholder="Cuéntanos sobre tu consulta, fechas de interés o cualquier duda."
                            className="rounded-xl"
                            {...form.register('mensaje')}
                        />
                        <FieldError>
                            {form.formState.errors.mensaje?.message}
                        </FieldError>
                    </Field>

                    <div className="flex items-center justify-between border-t border-border/60 pt-4">
                        <p className="text-xs text-muted-foreground">
                            Tus datos están protegidos y solo los usaremos para
                            responderte.
                        </p>
                        <FieldError
                            errors={[form.formState.errors.root?.['envio']]}
                        />
                        <Button
                            type="submit"
                            size="lg"
                            disabled={isSubmitting}
                            className="min-h-12 rounded-xl bg-bugambilia-600 font-black text-white shadow-xl transition-all hover:bg-bugambilia-700 active:scale-[0.98]"
                        >
                            {isSubmitting && (
                                <Loader2 className="mr-2 size-4 animate-spin" />
                            )}
                            <span>
                                {isSubmitting
                                    ? 'Enviando mensaje…'
                                    : 'Enviar mensaje'}
                            </span>
                        </Button>
                    </div>
                </form>
            </div>
        </section>
    );
}

export default FormularioContacto;
