import { Link } from '@inertiajs/react';
import { UserRoundCheck } from 'lucide-react';
import type { useContactoReserva } from '@/modules/shared/hooks/useContactoReserva';

export function ContactoCuenta({
    contacto,
}: {
    contacto: NonNullable<ReturnType<typeof useContactoReserva>>;
}) {
    return (
        <section
            aria-label="Cuenta del huésped"
            className="flex flex-wrap items-start gap-3 rounded-2xl border border-border bg-muted/50 p-4"
        >
            <UserRoundCheck
                className="mt-0.5 size-5 shrink-0 text-primary"
                aria-hidden="true"
            />
            <div className="min-w-0 flex-1">
                <p className="text-sm font-semibold">
                    Reservas con tu cuenta de Bugambilias
                </p>
                <p className="mt-1 text-sm break-words text-muted-foreground">
                    {contacto.nombre} · {contacto.correo}
                </p>
            </div>
            <Link
                href="/portal/perfil"
                className="inline-flex min-h-11 items-center text-sm font-medium text-primary underline underline-offset-4"
            >
                Ver perfil
            </Link>
        </section>
    );
}
